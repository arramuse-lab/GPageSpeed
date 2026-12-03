<?php
/**
 * Lightweight WP-CLI commands for GPageSpeed.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Registers `wp gpagespeed` CLI utilities when WP-CLI is present.
 */
class Cli {

	/**
	 * Register WP-CLI subcommands.
	 */
	public static function register(): void {
		if ( ! defined( 'WP_CLI' ) || ! WP_CLI || ! class_exists( '\WP_CLI' ) ) {
			return;
		}

		\WP_CLI::add_command( 'gpagespeed status', array( __CLASS__, 'status' ) );
		\WP_CLI::add_command( 'gpagespeed clear-assets', array( __CLASS__, 'clear_assets' ) );
		\WP_CLI::add_command( 'gpagespeed db-cleanup', array( __CLASS__, 'db_cleanup' ) );
		\WP_CLI::add_command( 'gpagespeed export', array( __CLASS__, 'export' ) );
		\WP_CLI::add_command( 'gpagespeed import', array( __CLASS__, 'import' ) );
	}

	/**
	 * Show active GPageSpeed optimization counts and generated asset disk usage.
	 *
	 * ## EXAMPLES
	 *     wp gpagespeed status
	 */
	public static function status(): void {
		$summary = Options::get_summary_counts();
		$assets  = Assets_Store::stats();

		\WP_CLI::line( 'GPageSpeed v' . GPAGESPEED_VERSION );
		\WP_CLI::line( sprintf( 'Environment optimizations: %d/%d', $summary['environment']['active'], $summary['environment']['total'] ) );
		\WP_CLI::line( sprintf( 'Frontend optimizations:    %d/%d', $summary['frontend']['active'], $summary['frontend']['total'] ) );
		\WP_CLI::line( sprintf( 'Media optimizations:       %d/%d', $summary['media']['active'], $summary['media']['total'] ) );
		\WP_CLI::line( sprintf( 'Generated assets:          %d files (%s)', $assets['files'], $assets['formatted'] ) );
	}

	/**
	 * Delete generated minified and combined CSS/JS asset files.
	 *
	 * ## EXAMPLES
	 *     wp gpagespeed clear-assets
	 */
	public static function clear_assets(): void {
		$deleted = Assets_Store::purge_all( false );
		\WP_CLI::success( sprintf( 'Removed %d generated asset file(s).', $deleted ) );
	}

	/**
	 * Execute configured database maintenance tasks immediately.
	 *
	 * ## EXAMPLES
	 *     wp gpagespeed db-cleanup
	 */
	public static function db_cleanup(): void {
		$db      = new Database();
		$results = $db->run_scheduled();

		if ( empty( $results ) ) {
			\WP_CLI::warning( 'No database cleanup tasks are currently enabled in GPageSpeed settings.' );
			return;
		}

		foreach ( $results as $task => $count ) {
			\WP_CLI::line( sprintf( '  - %s: %d', $task, $count ) );
		}
		\WP_CLI::success( 'Database maintenance completed.' );
	}

	/**
	 * Export GPageSpeed settings as JSON to stdout.
	 *
	 * ## EXAMPLES
	 *     wp gpagespeed export > gpagespeed-settings.json
	 */
	public static function export(): void {
		\WP_CLI::line( Options::export_json( false ) );
	}

	/**
	 * Import GPageSpeed settings from a JSON file path.
	 *
	 * ## OPTIONS
	 * <file>
	 * : Path to JSON file exported by GPageSpeed.
	 *
	 * ## EXAMPLES
	 *     wp gpagespeed import gpagespeed-settings.json
	 *
	 * @param array<int, string> $args Positional CLI arguments.
	 */
	public static function import( array $args ): void {
		$file = $args[0] ?? '';
		if ( '' === $file || ! is_readable( $file ) ) {
			\WP_CLI::error( 'Settings file not found or not readable.' );
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$json = (string) file_get_contents( $file );
		if ( ! Options::import_json( $json ) ) {
			\WP_CLI::error( 'Invalid GPageSpeed JSON file.' );
		}

		\WP_CLI::success( 'GPageSpeed settings imported successfully.' );
	}
}
