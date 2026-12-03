<?php
/**
 * On-demand Google PageSpeed Insights v5 analyzer and Core Web Vitals history.
 *
 * Only runs when explicitly triggered by an administrator from the PageSpeed Test tab.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Queries Google PageSpeed Insights v5 and parses Core Web Vitals metrics.
 */
class Pagespeed {

	/**
	 * Google PageSpeed Insights API v5 endpoint.
	 */
	const API_ENDPOINT = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed';

	/**
	 * Maximum stored history items.
	 */
	const MAX_HISTORY = 10;

	/**
	 * Run an on-demand PageSpeed Insights analysis.
	 *
	 * @param string $url      Target URL to test (defaults to home_url()).
	 * @param string $strategy 'mobile' or 'desktop'.
	 * @return array<string, mixed>|\WP_Error
	 */
	public static function run_test( string $url = '', string $strategy = 'mobile' ) {
		$target   = '' !== trim( $url ) ? esc_url_raw( trim( $url ) ) : home_url( '/' );
		$strategy = 'desktop' === strtolower( $strategy ) ? 'desktop' : 'mobile';

		if ( empty( $target ) || ! wp_http_validate_url( $target ) ) {
			return new \WP_Error( 'invalid_url', __( 'Please enter a valid public URL to analyze.', 'gpagespeed' ) );
		}

		$query_args = array(
			'url'      => $target,
			'strategy' => $strategy,
			'category' => 'performance',
		);

		$api_key = (string) Options::get( 'pagespeed_api_key', '' );
		if ( '' !== $api_key ) {
			$query_args['key'] = $api_key;
		}

		$request_url = add_query_arg( $query_args, self::API_ENDPOINT );

		$response = wp_remote_get(
			$request_url,
			array(
				'timeout' => 45,
				'headers' => array(
					'Accept' => 'application/json',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );

		if ( 200 !== $code || ! is_array( $body ) || empty( $body['lighthouseResult'] ) ) {
			$api_message = isset( $body['error']['message'] )
				? sanitize_text_field( (string) $body['error']['message'] )
				: __( 'Unable to reach Google PageSpeed Insights API. Consider adding an API key if rate-limited.', 'gpagespeed' );

			return new \WP_Error( 'pagespeed_api_error', $api_message );
		}

		$lh     = $body['lighthouseResult'];
		$audits = is_array( $lh['audits'] ?? null ) ? $lh['audits'] : array();
		$score  = isset( $lh['categories']['performance']['score'] )
			? (int) round( (float) $lh['categories']['performance']['score'] * 100 )
			: 0;

		// Extract top failed opportunities for actionable guidance.
		$opportunities = array();
		foreach ( $audits as $id => $audit ) {
			if ( ! is_array( $audit ) ) {
				continue;
			}
			$details_type = $audit['details']['type'] ?? '';
			$audit_score  = $audit['score'] ?? null;
			if ( 'opportunity' === $details_type && is_numeric( $audit_score ) && (float) $audit_score < 0.9 ) {
				$opportunities[] = array(
					'id'      => sanitize_key( (string) $id ),
					'title'   => sanitize_text_field( (string) ( $audit['title'] ?? '' ) ),
					'display' => sanitize_text_field( (string) ( $audit['displayValue'] ?? '' ) ),
					'savings' => (int) ( $audit['details']['overallSavingsMs'] ?? 0 ),
				);
			}
		}

		usort(
			$opportunities,
			static function ( array $a, array $b ): int {
				return $b['savings'] <=> $a['savings'];
			}
		);

		$result = array(
			'url'           => $target,
			'strategy'      => $strategy,
			'tested_at'     => current_time( 'mysql' ),
			'score'         => $score,
			'metrics'       => array(
				'lcp'  => self::extract_metric( $audits, 'largest-contentful-paint' ),
				'fcp'  => self::extract_metric( $audits, 'first-contentful-paint' ),
				'cls'  => self::extract_metric( $audits, 'cumulative-layout-shift' ),
				'tbt'  => self::extract_metric( $audits, 'total-blocking-time' ),
				'si'   => self::extract_metric( $audits, 'speed-index' ),
				'ttfb' => self::extract_metric( $audits, 'server-response-time' ),
			),
			'opportunities' => array_slice( $opportunities, 0, 6 ),
		);

		self::append_history( $result );

		return $result;
	}

	/**
	 * Extract formatted display value and score bucket for a single Lighthouse audit.
	 *
	 * @param array<string, mixed> $audits All Lighthouse audits.
	 * @param string               $key    Audit identifier.
	 * @return array{display:string,score:float,status:string}
	 */
	private static function extract_metric( array $audits, string $key ): array {
		$audit   = is_array( $audits[ $key ] ?? null ) ? $audits[ $key ] : array();
		$display = sanitize_text_field( (string) ( $audit['displayValue'] ?? '-' ) );
		$score   = isset( $audit['score'] ) && is_numeric( $audit['score'] ) ? (float) $audit['score'] : 0.0;

		if ( $score >= 0.9 ) {
			$status = 'good';
		} elseif ( $score >= 0.5 ) {
			$status = 'needs-improvement';
		} else {
			$status = 'poor';
		}

		return array(
			'display' => $display,
			'score'   => $score,
			'status'  => $status,
		);
	}

	/**
	 * Retrieve saved PageSpeed test history (newest first).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_history(): array {
		$history = get_option( GPAGESPEED_HISTORY_KEY, array() );
		return is_array( $history ) ? $history : array();
	}

	/**
	 * Prepend a test result and trim history to MAX_HISTORY.
	 *
	 * @param array<string, mixed> $entry Parsed result entry.
	 */
	private static function append_history( array $entry ): void {
		$history = self::get_history();
		array_unshift( $history, $entry );
		$history = array_slice( $history, 0, self::MAX_HISTORY );
		update_option( GPAGESPEED_HISTORY_KEY, $history, false );
	}
}
