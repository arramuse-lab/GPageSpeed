<?php
/**
 * On-demand Google PageSpeed Insights v5 tester tab template.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gps_opts
 */

defined( 'ABSPATH' ) || exit;

$gps_history = \GPageSpeed\Pagespeed::get_history();
$gps_latest  = $gps_history[0] ?? null;
?>

<section class="gps-section">
	<div class="gps-section-header">
		<h2><?php esc_html_e( 'Google PageSpeed Insights', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Run live Core Web Vitals checks on demand. GPageSpeed never calls external APIs in the background.', 'gpagespeed' ); ?></p>
	</div>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Run Live Analysis', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-psi-controls">
			<div class="gps-field gps-field--grow">
				<label for="gps-psi-url"><?php esc_html_e( 'Public Page URL', 'gpagespeed' ); ?></label>
				<input type="url" id="gps-psi-url" class="gps-input" value="<?php echo esc_url( home_url( '/' ) ); ?>" placeholder="https://example.com/">
			</div>

			<div class="gps-field">
				<label for="gps-psi-strategy"><?php esc_html_e( 'Device', 'gpagespeed' ); ?></label>
				<select id="gps-psi-strategy" class="gps-select">
					<option value="mobile"><?php esc_html_e( 'Mobile', 'gpagespeed' ); ?></option>
					<option value="desktop"><?php esc_html_e( 'Desktop', 'gpagespeed' ); ?></option>
				</select>
			</div>

			<div class="gps-field gps-field--btn">
				<button type="button" class="gps-btn gps-btn-primary" id="gps-run-psi">
					<?php esc_html_e( 'Analyze Page', 'gpagespeed' ); ?>
				</button>
			</div>
		</div>

		<div id="gps-psi-results" class="gps-psi-results<?php echo is_array( $gps_latest ) ? '' : ' is-empty'; ?>">
			<?php if ( is_array( $gps_latest ) ) : ?>
				<?php
				$gps_score = (int) ( $gps_latest['score'] ?? 0 );
				$gps_band  = $gps_score >= 90 ? 'good' : ( $gps_score >= 50 ? 'warn' : 'poor' );
				$gps_m     = is_array( $gps_latest['metrics'] ?? null ) ? $gps_latest['metrics'] : array();
				$gps_opps  = is_array( $gps_latest['opportunities'] ?? null ) ? $gps_latest['opportunities'] : array();
				?>
				<div class="gps-psi-summary">
					<div class="gps-score-circle gps-score-circle--<?php echo esc_attr( $gps_band ); ?>">
						<strong><?php echo esc_html( (string) $gps_score ); ?></strong>
						<span><?php echo esc_html( strtoupper( (string) ( $gps_latest['strategy'] ?? 'mobile' ) ) ); ?></span>
					</div>
					<div class="gps-psi-meta">
						<p class="gps-psi-url-display"><?php echo esc_html( (string) ( $gps_latest['url'] ?? '' ) ); ?></p>
						<p class="gps-muted">
							<?php
							/* translators: %s: test timestamp */
							printf( esc_html__( 'Tested on %s', 'gpagespeed' ), esc_html( (string) ( $gps_latest['tested_at'] ?? '' ) ) );
							?>
						</p>
					</div>
				</div>

				<div class="gps-cwv-grid">
					<?php
					$gps_cwv_labels = array(
						'lcp'  => 'LCP',
						'fcp'  => 'FCP',
						'cls'  => 'CLS',
						'tbt'  => 'TBT',
						'si'   => 'Speed Index',
						'ttfb' => 'TTFB',
					);
					foreach ( $gps_cwv_labels as $gps_k => $gps_label ) :
						$gps_metric = is_array( $gps_m[ $gps_k ] ?? null ) ? $gps_m[ $gps_k ] : array( 'display' => '-', 'status' => 'neutral' );
						?>
						<div class="gps-cwv-tile gps-cwv-tile--<?php echo esc_attr( (string) $gps_metric['status'] ); ?>">
							<span class="gps-cwv-label"><?php echo esc_html( $gps_label ); ?></span>
							<strong class="gps-cwv-val"><?php echo esc_html( (string) $gps_metric['display'] ); ?></strong>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( ! empty( $gps_opps ) ) : ?>
					<div class="gps-opps">
						<h4><?php esc_html_e( 'Top Optimization Opportunities', 'gpagespeed' ); ?></h4>
						<ul class="gps-opps-list">
							<?php foreach ( $gps_opps as $gps_opp ) : ?>
								<li>
									<span><?php echo esc_html( (string) ( $gps_opp['title'] ?? '' ) ); ?></span>
									<span class="gps-muted"><?php echo esc_html( (string) ( $gps_opp['display'] ?? '' ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<p class="gps-muted"><?php esc_html_e( 'No tests recorded yet. Enter a public URL above and click Analyze Page.', 'gpagespeed' ); ?></p>
			<?php endif; ?>
		</div>
	</article>

	<form method="post" action="options.php" class="gps-form">
		<?php settings_fields( 'gpagespeed_settings_group' ); ?>
		<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="pagespeed">

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Optional Google PageSpeed API Key', 'gpagespeed' ); ?></h3>
			</div>
			<p class="gps-muted gps-mb-12"><?php esc_html_e( 'Google allows limited anonymous PageSpeed API queries. Add your own free Google Cloud PageSpeed Insights API key to avoid shared-IP quota limits.', 'gpagespeed' ); ?></p>

			<div class="gps-psi-controls">
				<div class="gps-field gps-field--grow">
					<label for="gps_pagespeed_api_key"><?php esc_html_e( 'API Key', 'gpagespeed' ); ?></label>
					<input type="password" id="gps_pagespeed_api_key" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[pagespeed_api_key]" value="<?php echo esc_attr( (string) $gps_opts['pagespeed_api_key'] ); ?>" class="gps-input" autocomplete="off" placeholder="AIza...">
				</div>
				<div class="gps-field gps-field--btn">
					<button type="submit" class="gps-btn gps-btn-secondary">
						<?php esc_html_e( 'Save API Key', 'gpagespeed' ); ?>
					</button>
				</div>
			</div>
		</article>
	</form>

	<?php if ( ! empty( $gps_history ) ) : ?>
		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Recent Test History', 'gpagespeed' ); ?></h3>
			</div>
			<div class="gps-table-wrap">
				<table class="gps-table" id="gps-psi-history-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Date', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'URL', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Device', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Score', 'gpagespeed' ); ?></th>
							<th>LCP</th>
							<th>CLS</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $gps_history as $gps_row ) : ?>
							<?php
							$gps_row_score = (int) ( $gps_row['score'] ?? 0 );
							$gps_row_cls   = $gps_row_score >= 90 ? 'ok' : ( $gps_row_score >= 50 ? 'warn' : 'bad' );
							?>
							<tr>
								<td><?php echo esc_html( (string) ( $gps_row['tested_at'] ?? '' ) ); ?></td>
								<td class="gps-cell-url"><?php echo esc_html( (string) ( $gps_row['url'] ?? '' ) ); ?></td>
								<td><?php echo esc_html( ucfirst( (string) ( $gps_row['strategy'] ?? 'mobile' ) ) ); ?></td>
								<td><span class="gps-badge gps-badge--<?php echo esc_attr( $gps_row_cls ); ?>"><?php echo esc_html( (string) $gps_row_score ); ?></span></td>
								<td><?php echo esc_html( (string) ( $gps_row['metrics']['lcp']['display'] ?? '-' ) ); ?></td>
								<td><?php echo esc_html( (string) ( $gps_row['metrics']['cls']['display'] ?? '-' ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</article>
	<?php endif; ?>
</section>
