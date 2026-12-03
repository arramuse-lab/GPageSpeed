<?php
/**
 * PageSpeed Insights & GTmetrix Full Performance Suite tab template.
 *
 * Covers GTmetrix Grade (Performance + Structure), Lab Core Web Vitals, Real User CrUX
 * Field Data (INP/LCP/CLS), Page Weight & Waterfall Summary, 16-Point GTmetrix
 * Recommendations Matrix, Global Locations & Throttling, Scheduled Monitoring,
 * Historical SVG Trend Graph, Regression Alerts, Weekly Digest, and CSV Export.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gpagespeed_opts
 */

defined( 'ABSPATH' ) || exit;

$gpagespeed_history     = \GPageSpeed\Pagespeed::get_history();
$gpagespeed_latest      = $gpagespeed_history[0] ?? null;
$gpagespeed_overview    = \GPageSpeed\Pagespeed::get_page_overview( $gpagespeed_history );
$gpagespeed_trend_svg   = \GPageSpeed\Pagespeed::render_trend_svg( $gpagespeed_history );
$gpagespeed_checklist   = \GPageSpeed\Pagespeed::get_recommendations_checklist();
$gpagespeed_alerts      = \GPageSpeed\Pagespeed::get_alert_log();
$gpagespeed_locations   = \GPageSpeed\Pagespeed::get_gtmetrix_locations();
$gpagespeed_connections = \GPageSpeed\Pagespeed::get_gtmetrix_connections();
$gpagespeed_passed_cnt  = count( array_filter( $gpagespeed_checklist, static function ( $c ) { return ! empty( $c['passed'] ); } ) );
$gpagespeed_has_gt_key  = '' !== trim( (string) $gpagespeed_opts['gtmetrix_api_key'] );
?>

<div class="gps-section">
	<div class="gps-section-header">
		<h2><?php esc_html_e( 'PageSpeed Insights & GTmetrix Analyzer', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Measure GTmetrix Grade, Performance & Structure Scores, Lab Core Web Vitals, Real User CrUX Field Data (including INP), Waterfall Payload, Historical Trends, and Automated Alerts.', 'gpagespeed' ); ?></p>
	</div>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Run Live Performance Analysis', 'gpagespeed' ); ?></h3>
			<span class="gps-badge <?php echo $gpagespeed_has_gt_key ? 'gps-badge--ok' : 'gps-badge--neutral'; ?>">
				<?php echo $gpagespeed_has_gt_key ? esc_html__( 'PSI v5 + GTmetrix API v2.0 Ready', 'gpagespeed' ) : esc_html__( 'Google PSI v5 (Lighthouse + CrUX) Active', 'gpagespeed' ); ?>
			</span>
		</div>

		<div class="gps-psi-controls">
			<div class="gps-field gps-field--grow">
				<label for="gps-psi-url"><?php esc_html_e( 'Public Page URL', 'gpagespeed' ); ?></label>
				<input type="url" id="gps-psi-url" class="gps-input" value="<?php echo esc_url( home_url( '/' ) ); ?>" placeholder="https://example.com/">
			</div>
			<div class="gps-field">
				<label for="gps-psi-engine"><?php esc_html_e( 'Engine', 'gpagespeed' ); ?></label>
				<select id="gps-psi-engine" class="gps-select">
					<option value="psi"><?php esc_html_e( 'PageSpeed Insights (Lighthouse + CrUX)', 'gpagespeed' ); ?></option>
					<option value="gtmetrix"><?php esc_html_e( 'GTmetrix API v2.0 (Global Locations)', 'gpagespeed' ); ?></option>
				</select>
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

		<div id="gps-psi-results" class="gps-psi-results<?php echo is_array( $gpagespeed_latest ) ? '' : ' is-empty'; ?>">
			<?php if ( is_array( $gpagespeed_latest ) ) : ?>
				<?php
				$gpagespeed_score  = (int) ( $gpagespeed_latest['score'] ?? 0 );
				$gpagespeed_struct = (int) ( $gpagespeed_latest['structure_score'] ?? $gpagespeed_score );
				$gpagespeed_grade  = (string) ( $gpagespeed_latest['grade'] ?? \GPageSpeed\Pagespeed::score_to_grade( (int) round( $gpagespeed_score * 0.7 + $gpagespeed_struct * 0.3 ) ) );
				$gpagespeed_band   = $gpagespeed_score >= 90 ? 'good' : ( $gpagespeed_score >= 50 ? 'warn' : 'poor' );
				$gpagespeed_s_band = $gpagespeed_struct >= 90 ? 'good' : ( $gpagespeed_struct >= 50 ? 'warn' : 'poor' );
				$gpagespeed_g_band = in_array( $gpagespeed_grade, array( 'A', 'B' ), true ) ? 'good' : ( in_array( $gpagespeed_grade, array( 'C', 'D' ), true ) ? 'warn' : 'poor' );
				$gpagespeed_m      = is_array( $gpagespeed_latest['metrics'] ?? null ) ? $gpagespeed_latest['metrics'] : array();
				$gpagespeed_crux   = is_array( $gpagespeed_latest['crux']['metrics'] ?? null ) ? $gpagespeed_latest['crux']['metrics'] : array();
				$gpagespeed_res    = is_array( $gpagespeed_latest['resources'] ?? null ) ? $gpagespeed_latest['resources'] : array();
				$gpagespeed_opps   = is_array( $gpagespeed_latest['opportunities'] ?? null ) ? $gpagespeed_latest['opportunities'] : array();
				?>
				<div class="gps-psi-summary">
					<div class="gps-grade-tile gps-grade-tile--<?php echo esc_attr( $gpagespeed_g_band ); ?>">
						<span><?php esc_html_e( 'GRADE', 'gpagespeed' ); ?></span>
						<strong><?php echo esc_html( $gpagespeed_grade ); ?></strong>
					</div>
					<div class="gps-score-circle gps-score-circle--<?php echo esc_attr( $gpagespeed_band ); ?>">
						<strong><?php echo esc_html( (string) $gpagespeed_score ); ?></strong>
						<span><?php esc_html_e( 'PERF', 'gpagespeed' ); ?></span>
					</div>
					<div class="gps-score-circle gps-score-circle--<?php echo esc_attr( $gpagespeed_s_band ); ?>">
						<strong><?php echo esc_html( (string) $gpagespeed_struct ); ?></strong>
						<span><?php esc_html_e( 'STRUCT', 'gpagespeed' ); ?></span>
					</div>
					<div class="gps-psi-meta">
						<p class="gps-psi-url-display"><?php echo esc_html( (string) ( $gpagespeed_latest['url'] ?? '' ) ); ?></p>
						<p class="gps-muted">
							<?php
							echo esc_html(
								sprintf(
									'%s | %s | %s | %s',
									strtoupper( (string) ( $gpagespeed_latest['engine'] ?? 'psi' ) ),
									strtoupper( (string) ( $gpagespeed_latest['strategy'] ?? 'mobile' ) ),
									(string) ( $gpagespeed_latest['location'] ?? 'Lighthouse Lab' ),
									(string) ( $gpagespeed_latest['tested_at'] ?? '' )
								)
							);
							?>
						</p>
						<?php if ( ! empty( $gpagespeed_latest['report_url'] ) ) : ?>
							<p class="gps-mt-4">
								<a class="gps-text-link" href="<?php echo esc_url( (string) $gpagespeed_latest['report_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php esc_html_e( 'Open Full External Report', 'gpagespeed' ); ?> &nearr;
								</a>
							</p>
						<?php endif; ?>
					</div>
				</div>

				<div class="gps-cwv-grid">
					<?php
					$gpagespeed_cwv_labels = array(
						'lcp'  => 'LCP',
						'fcp'  => 'FCP',
						'cls'  => 'CLS',
						'tbt'  => 'TBT',
						'si'   => 'Speed Index',
						'ttfb' => 'TTFB',
					);
					foreach ( $gpagespeed_cwv_labels as $gpagespeed_k => $gpagespeed_label ) :
						$gpagespeed_metric = is_array( $gpagespeed_m[ $gpagespeed_k ] ?? null ) ? $gpagespeed_m[ $gpagespeed_k ] : array( 'display' => '-', 'status' => 'neutral' );
						?>
						<div class="gps-cwv-tile gps-cwv-tile--<?php echo esc_attr( (string) $gpagespeed_metric['status'] ); ?>">
							<span class="gps-cwv-label"><?php echo esc_html( $gpagespeed_label ); ?></span>
							<strong class="gps-cwv-val"><?php echo esc_html( (string) $gpagespeed_metric['display'] ); ?></strong>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( ! empty( $gpagespeed_crux ) ) : ?>
					<div class="gps-subpanel">
						<div class="gps-subpanel-head">
							<h4><?php esc_html_e( 'Real User Experience (Chrome UX Report / CrUX Field Data)', 'gpagespeed' ); ?></h4>
							<?php if ( ! empty( $gpagespeed_latest['crux']['overall'] ) ) : ?>
								<span class="gps-badge gps-badge--ok"><?php echo esc_html( (string) $gpagespeed_latest['crux']['overall'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="gps-cwv-grid gps-cwv-grid--5">
							<?php foreach ( $gpagespeed_crux as $gpagespeed_cm ) : ?>
								<div class="gps-cwv-tile gps-cwv-tile--<?php echo esc_attr( (string) ( $gpagespeed_cm['status'] ?? 'neutral' ) ); ?>">
									<span class="gps-cwv-label"><?php echo esc_html( (string) ( $gpagespeed_cm['label'] ?? '' ) ); ?></span>
									<strong class="gps-cwv-val"><?php echo esc_html( (string) ( $gpagespeed_cm['display'] ?? '-' ) ); ?></strong>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $gpagespeed_res['total_bytes'] ) || ! empty( $gpagespeed_res['total_requests'] ) ) : ?>
					<div class="gps-subpanel">
						<h4><?php esc_html_e( 'Page Weight & Request Waterfall Summary', 'gpagespeed' ); ?></h4>
						<div class="gps-grid-3 gps-mb-12">
							<div class="gps-cwv-tile">
								<span class="gps-cwv-label"><?php esc_html_e( 'Total Page Size', 'gpagespeed' ); ?></span>
								<strong class="gps-cwv-val"><?php echo esc_html( (string) ( $gpagespeed_res['total_formatted'] ?? '-' ) ); ?></strong>
							</div>
							<div class="gps-cwv-tile">
								<span class="gps-cwv-label"><?php esc_html_e( 'Total HTTP Requests', 'gpagespeed' ); ?></span>
								<strong class="gps-cwv-val"><?php echo esc_html( (string) (int) ( $gpagespeed_res['total_requests'] ?? 0 ) ); ?></strong>
							</div>
							<div class="gps-cwv-tile">
								<span class="gps-cwv-label"><?php esc_html_e( 'DOM Elements', 'gpagespeed' ); ?></span>
								<strong class="gps-cwv-val"><?php echo esc_html( number_format_i18n( (int) ( $gpagespeed_res['dom_nodes'] ?? 0 ) ) ); ?></strong>
							</div>
						</div>
						<?php if ( ! empty( $gpagespeed_res['breakdown'] ) && is_array( $gpagespeed_res['breakdown'] ) ) : ?>
							<div class="gps-table-wrap">
								<table class="gps-table">
									<thead>
										<tr>
											<th><?php esc_html_e( 'Resource Type', 'gpagespeed' ); ?></th>
											<th><?php esc_html_e( 'Requests', 'gpagespeed' ); ?></th>
											<th><?php esc_html_e( 'Transfer Size', 'gpagespeed' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $gpagespeed_res['breakdown'] as $gpagespeed_rb ) : ?>
											<tr>
												<td><?php echo esc_html( (string) ( $gpagespeed_rb['type'] ?? '' ) ); ?></td>
												<td><?php echo esc_html( (string) (int) ( $gpagespeed_rb['requests'] ?? 0 ) ); ?></td>
												<td><?php echo esc_html( (string) ( $gpagespeed_rb['size'] ?? '-' ) ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $gpagespeed_opps ) ) : ?>
					<div class="gps-opps">
						<h4><?php esc_html_e( 'Top Optimization Opportunities (Ranked by Impact)', 'gpagespeed' ); ?></h4>
						<ul class="gps-opps-list">
							<?php foreach ( $gpagespeed_opps as $gpagespeed_opp ) : ?>
								<li>
									<span><?php echo esc_html( (string) ( $gpagespeed_opp['title'] ?? '' ) ); ?></span>
									<span class="gps-muted"><?php echo esc_html( (string) ( $gpagespeed_opp['display'] ?? '' ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<p class="gps-muted"><?php esc_html_e( 'No tests recorded yet. Enter a public URL above, choose PageSpeed Insights or GTmetrix, and click Analyze Page.', 'gpagespeed' ); ?></p>
			<?php endif; ?>
		</div>
	</article>

	<?php if ( ! empty( $gpagespeed_overview ) ) : ?>
		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Page Overview & Historical Performance Trend', 'gpagespeed' ); ?></h3>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0;">
					<?php wp_nonce_field( 'gpagespeed_export_csv_action', 'gpagespeed_export_csv_nonce' ); ?>
					<input type="hidden" name="action" value="gpagespeed_export_csv">
					<button type="submit" class="gps-btn gps-btn-secondary">
						<?php esc_html_e( 'Export History CSV', 'gpagespeed' ); ?>
					</button>
				</form>
			</div>

			<div class="gps-grid-3 gps-mb-16">
				<div class="gps-cwv-tile gps-cwv-tile--good">
					<span class="gps-cwv-label"><?php esc_html_e( 'Typical (Median)', 'gpagespeed' ); ?></span>
					<strong class="gps-cwv-val">
						<?php echo esc_html( $gpagespeed_overview['typical_grade'] . ' (' . $gpagespeed_overview['typical_score'] . '/100)' ); ?>
					</strong>
				</div>
				<div class="gps-cwv-tile gps-cwv-tile--good">
					<span class="gps-cwv-label"><?php esc_html_e( 'Best Score', 'gpagespeed' ); ?></span>
					<strong class="gps-cwv-val">
						<?php echo esc_html( $gpagespeed_overview['best_grade'] . ' (' . $gpagespeed_overview['best_score'] . '/100)' ); ?>
					</strong>
				</div>
				<div class="gps-cwv-tile">
					<span class="gps-cwv-label"><?php esc_html_e( 'Worst Score', 'gpagespeed' ); ?></span>
					<strong class="gps-cwv-val">
						<?php echo esc_html( $gpagespeed_overview['worst_grade'] . ' (' . $gpagespeed_overview['worst_score'] . '/100)' ); ?>
					</strong>
				</div>
			</div>

			<div id="gps-trend-chart-wrap" class="gps-trend-wrap">
				<?php if ( '' !== $gpagespeed_trend_svg ) : ?>
					<div class="gps-trend-legend">
						<span class="gps-legend-item"><i class="gps-dot gps-dot--blue"></i> <?php esc_html_e( 'Performance Score', 'gpagespeed' ); ?></span>
						<span class="gps-legend-item"><i class="gps-dot gps-dot--emerald"></i> <?php esc_html_e( 'Structure Score', 'gpagespeed' ); ?></span>
					</div>
					<?php
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG generated internally with escaped values.
					echo $gpagespeed_trend_svg;
					?>
				<?php else : ?>
					<p class="gps-muted"><?php esc_html_e( 'Run at least 2 performance tests to visualize your Performance and Structure historical trend graph.', 'gpagespeed' ); ?></p>
				<?php endif; ?>
			</div>
		</article>
	<?php endif; ?>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'GTmetrix & Lighthouse Recommendations Checklist', 'gpagespeed' ); ?></h3>
			<span class="gps-badge <?php echo $gpagespeed_passed_cnt >= 12 ? 'gps-badge--ok' : 'gps-badge--warn'; ?>">
				<?php echo esc_html( $gpagespeed_passed_cnt . ' / ' . count( $gpagespeed_checklist ) . ' ' . __( 'Active', 'gpagespeed' ) ); ?>
			</span>
		</div>
		<p class="gps-muted gps-mb-12"><?php esc_html_e( 'Live readiness checklist mapped directly to GTmetrix Lighthouse, Core Web Vitals, PageSpeed, and YSlow optimization audits.', 'gpagespeed' ); ?></p>

		<div class="gps-table-wrap">
			<table class="gps-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'GTmetrix Audit Recommendation', 'gpagespeed' ); ?></th>
						<th><?php esc_html_e( 'Category', 'gpagespeed' ); ?></th>
						<th><?php esc_html_e( 'Impact', 'gpagespeed' ); ?></th>
						<th><?php esc_html_e( 'Status', 'gpagespeed' ); ?></th>
						<th><?php esc_html_e( 'Action', 'gpagespeed' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $gpagespeed_checklist as $gpagespeed_chk ) : ?>
						<tr>
							<td><?php echo esc_html( (string) $gpagespeed_chk['audit'] ); ?></td>
							<td><span class="gps-code-tag"><?php echo esc_html( (string) $gpagespeed_chk['category'] ); ?></span></td>
							<td>
								<span class="gps-badge <?php echo 'High' === $gpagespeed_chk['impact'] ? 'gps-badge--warn' : 'gps-badge--neutral'; ?>">
									<?php echo esc_html( (string) $gpagespeed_chk['impact'] ); ?>
								</span>
							</td>
							<td>
								<span class="gps-badge <?php echo ! empty( $gpagespeed_chk['passed'] ) ? 'gps-badge--ok' : 'gps-badge--bad'; ?>">
									<?php echo ! empty( $gpagespeed_chk['passed'] ) ? esc_html__( 'Optimized', 'gpagespeed' ) : esc_html__( 'Recommended', 'gpagespeed' ); ?>
								</span>
							</td>
							<td>
								<a class="gps-text-link" href="<?php echo esc_url( admin_url( 'admin.php?page=gpagespeed&tab=' . $gpagespeed_chk['tab'] ) ); ?>">
									<?php esc_html_e( 'Configure', 'gpagespeed' ); ?> &rarr;
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</article>

	<form method="post" action="options.php" class="gps-form">
		<?php settings_fields( 'gpagespeed_settings_group' ); ?>
		<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="pagespeed">

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'API Credentials & GTmetrix Test Options (Locations, Throttling & Ad Blocking)', 'gpagespeed' ); ?></h3>
			</div>
			<p class="gps-muted gps-mb-12"><?php esc_html_e( 'Google PageSpeed Insights works free out of the box (add a Google API key to raise quotas). Add your optional GTmetrix API v2.0 key to test from global server locations with custom throttling and ad blocking.', 'gpagespeed' ); ?></p>

			<div class="gps-grid-2 gps-mb-12">
				<div class="gps-field">
					<label for="gps_pagespeed_api_key"><?php esc_html_e( 'Google PageSpeed Insights API Key (Optional)', 'gpagespeed' ); ?></label>
					<input type="password" id="gps_pagespeed_api_key" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[pagespeed_api_key]" value="<?php echo esc_attr( (string) $gpagespeed_opts['pagespeed_api_key'] ); ?>" class="gps-input" autocomplete="off" placeholder="AIza...">
				</div>
				<div class="gps-field">
					<label for="gps_gtmetrix_api_key"><?php esc_html_e( 'GTmetrix REST API v2.0 Key (Optional)', 'gpagespeed' ); ?></label>
					<input type="password" id="gps_gtmetrix_api_key" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gtmetrix_api_key]" value="<?php echo esc_attr( (string) $gpagespeed_opts['gtmetrix_api_key'] ); ?>" class="gps-input" autocomplete="off" placeholder="Your GTmetrix API key">
				</div>
			</div>

			<div class="gps-grid-2 gps-mb-12">
				<div class="gps-field">
					<label for="gps_gtmetrix_location"><?php esc_html_e( 'GTmetrix Global Test Location', 'gpagespeed' ); ?></label>
					<select id="gps_gtmetrix_location" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gtmetrix_location]" class="gps-select">
						<?php foreach ( $gpagespeed_locations as $gpagespeed_loc_id => $gpagespeed_loc_lbl ) : ?>
							<option value="<?php echo esc_attr( $gpagespeed_loc_id ); ?>" <?php selected( (string) $gpagespeed_opts['gtmetrix_location'], (string) $gpagespeed_loc_id ); ?>>
								<?php echo esc_html( $gpagespeed_loc_lbl ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="gps-field">
					<label for="gps_gtmetrix_connection"><?php esc_html_e( 'GTmetrix Connection Speed Throttling', 'gpagespeed' ); ?></label>
					<select id="gps_gtmetrix_connection" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gtmetrix_connection]" class="gps-select">
						<?php foreach ( $gpagespeed_connections as $gpagespeed_conn_id => $gpagespeed_conn_lbl ) : ?>
							<option value="<?php echo esc_attr( $gpagespeed_conn_id ); ?>" <?php selected( (string) $gpagespeed_opts['gtmetrix_connection'], (string) $gpagespeed_conn_id ); ?>>
								<?php echo esc_html( $gpagespeed_conn_lbl ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="gps-toggle-row">
				<div class="gps-toggle-info">
					<label for="gps_gtmetrix_adblock"><?php esc_html_e( 'Enable Ad Blocking During GTmetrix Tests', 'gpagespeed' ); ?></label>
					<p><?php esc_html_e( 'Blocks popular ad networks and trackers during GTmetrix test runs to isolate ad performance overhead.', 'gpagespeed' ); ?></p>
				</div>
				<label class="gps-switch">
					<input type="checkbox" id="gps_gtmetrix_adblock" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gtmetrix_adblock]" value="1" <?php checked( ! empty( $gpagespeed_opts['gtmetrix_adblock'] ) ); ?>>
					<span class="gps-switch-track"></span>
				</label>
			</div>
		</article>

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Scheduled Monitoring, Regression Alerts & Weekly Digest', 'gpagespeed' ); ?></h3>
			</div>

			<div class="gps-toggle-row">
				<div class="gps-toggle-info">
					<label for="gps_monitor_enabled"><?php esc_html_e( 'Enable Scheduled Performance Monitoring (WP-Cron)', 'gpagespeed' ); ?></label>
					<p><?php esc_html_e( 'Automatically tests your monitored URLs on schedule to build historical graphs and detect speed regressions early.', 'gpagespeed' ); ?></p>
				</div>
				<label class="gps-switch">
					<input type="checkbox" id="gps_monitor_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[monitor_enabled]" value="1" <?php checked( ! empty( $gpagespeed_opts['monitor_enabled'] ) ); ?>>
					<span class="gps-switch-track"></span>
				</label>
			</div>

			<div class="gps-grid-2 gps-mt-12 gps-mb-12">
				<div class="gps-field">
					<label for="gps_monitor_frequency"><?php esc_html_e( 'Monitoring Frequency', 'gpagespeed' ); ?></label>
					<select id="gps_monitor_frequency" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[monitor_frequency]" class="gps-select">
						<option value="daily" <?php selected( (string) $gpagespeed_opts['monitor_frequency'], 'daily' ); ?>><?php esc_html_e( 'Daily', 'gpagespeed' ); ?></option>
						<option value="weekly" <?php selected( (string) $gpagespeed_opts['monitor_frequency'], 'weekly' ); ?>><?php esc_html_e( 'Weekly (Recommended)', 'gpagespeed' ); ?></option>
						<option value="monthly" <?php selected( (string) $gpagespeed_opts['monitor_frequency'], 'monthly' ); ?>><?php esc_html_e( 'Monthly', 'gpagespeed' ); ?></option>
					</select>
				</div>
				<div class="gps-field">
					<label for="gps_monitor_urls"><?php esc_html_e( 'Monitored URLs (up to 5, defaults to Homepage)', 'gpagespeed' ); ?></label>
					<textarea id="gps_monitor_urls" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[monitor_urls]" rows="2" class="gps-textarea" placeholder="<?php echo esc_attr( home_url( '/' ) ); ?>"><?php echo esc_textarea( implode( "\n", (array) $gpagespeed_opts['monitor_urls'] ) ); ?></textarea>
				</div>
			</div>

			<div class="gps-toggle-row">
				<div class="gps-toggle-info">
					<label for="gps_alert_enabled"><?php esc_html_e( 'Enable Performance Regression Email Alerts', 'gpagespeed' ); ?></label>
					<p><?php esc_html_e( 'Emails you immediately when a test drops below your score or LCP threshold (includes 6-hour repeat suppression).', 'gpagespeed' ); ?></p>
				</div>
				<label class="gps-switch">
					<input type="checkbox" id="gps_alert_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[alert_enabled]" value="1" <?php checked( ! empty( $gpagespeed_opts['alert_enabled'] ) ); ?>>
					<span class="gps-switch-track"></span>
				</label>
			</div>

			<div class="gps-grid-3 gps-mt-12 gps-mb-12">
				<div class="gps-field">
					<label for="gps_alert_email"><?php esc_html_e( 'Alert & Digest Recipient Email', 'gpagespeed' ); ?></label>
					<input type="email" id="gps_alert_email" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[alert_email]" value="<?php echo esc_attr( (string) $gpagespeed_opts['alert_email'] ); ?>" class="gps-input" placeholder="<?php echo esc_attr( (string) get_option( 'admin_email', '' ) ); ?>">
				</div>
				<div class="gps-field">
					<label for="gps_alert_score_threshold"><?php esc_html_e( 'Alert if Score Drops Below (10-99)', 'gpagespeed' ); ?></label>
					<input type="number" id="gps_alert_score_threshold" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[alert_score_threshold]" value="<?php echo esc_attr( (string) (int) $gpagespeed_opts['alert_score_threshold'] ); ?>" min="10" max="99" class="gps-input">
				</div>
				<div class="gps-field">
					<label for="gps_alert_lcp_threshold"><?php esc_html_e( 'Alert if LCP Exceeds (ms, e.g. 2500)', 'gpagespeed' ); ?></label>
					<input type="number" id="gps_alert_lcp_threshold" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[alert_lcp_threshold]" value="<?php echo esc_attr( (string) (int) $gpagespeed_opts['alert_lcp_threshold'] ); ?>" min="500" max="10000" step="100" class="gps-input">
				</div>
			</div>

			<div class="gps-toggle-row">
				<div class="gps-toggle-info">
					<label for="gps_weekly_digest_enabled"><?php esc_html_e( 'Send Weekly Performance Digest Email', 'gpagespeed' ); ?></label>
					<p><?php esc_html_e( 'Delivers a weekly summary of grades, Performance/Structure trends, and Core Web Vitals directly to your inbox.', 'gpagespeed' ); ?></p>
				</div>
				<label class="gps-switch">
					<input type="checkbox" id="gps_weekly_digest_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[weekly_digest_enabled]" value="1" <?php checked( ! empty( $gpagespeed_opts['weekly_digest_enabled'] ) ); ?>>
					<span class="gps-switch-track"></span>
				</label>
			</div>
		</article>

		<div class="gps-form-footer">
			<button type="submit" class="gps-btn gps-btn-primary">
				<?php esc_html_e( 'Save Analyzer, Monitoring & Alert Settings', 'gpagespeed' ); ?>
			</button>
		</div>
	</form>

	<?php if ( ! empty( $gpagespeed_history ) ) : ?>
		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Recent Test History', 'gpagespeed' ); ?></h3>
				<span class="gps-badge gps-badge--neutral"><?php echo esc_html( count( $gpagespeed_history ) . ' ' . __( 'runs', 'gpagespeed' ) ); ?></span>
			</div>
			<div class="gps-table-wrap">
				<table class="gps-table" id="gps-psi-history-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Date', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'URL', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Engine / Device', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Grade', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Perf', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Struct', 'gpagespeed' ); ?></th>
							<th>LCP</th>
							<th>CLS</th>
							<th><?php esc_html_e( 'Size / Reqs', 'gpagespeed' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $gpagespeed_history as $gpagespeed_row ) : ?>
							<?php
							$gpagespeed_row_score  = (int) ( $gpagespeed_row['score'] ?? 0 );
							$gpagespeed_row_struct = (int) ( $gpagespeed_row['structure_score'] ?? $gpagespeed_row_score );
							$gpagespeed_row_grade  = (string) ( $gpagespeed_row['grade'] ?? \GPageSpeed\Pagespeed::score_to_grade( (int) round( $gpagespeed_row_score * 0.7 + $gpagespeed_row_struct * 0.3 ) ) );
							$gpagespeed_row_cls    = $gpagespeed_row_score >= 90 ? 'ok' : ( $gpagespeed_row_score >= 50 ? 'warn' : 'bad' );
							$gpagespeed_row_size   = (string) ( $gpagespeed_row['resources']['total_formatted'] ?? '-' );
							$gpagespeed_row_reqs   = isset( $gpagespeed_row['resources']['total_requests'] ) && (int) $gpagespeed_row['resources']['total_requests'] > 0
								? (string) (int) $gpagespeed_row['resources']['total_requests'] . ' req'
								: '';
							?>
							<tr>
								<td><?php echo esc_html( (string) ( $gpagespeed_row['tested_at'] ?? '' ) ); ?></td>
								<td class="gps-cell-url"><?php echo esc_html( (string) ( $gpagespeed_row['url'] ?? '' ) ); ?></td>
								<td><?php echo esc_html( strtoupper( (string) ( $gpagespeed_row['engine'] ?? 'psi' ) ) . ' / ' . ucfirst( (string) ( $gpagespeed_row['strategy'] ?? 'mobile' ) ) ); ?></td>
								<td><span class="gps-badge gps-badge--<?php echo esc_attr( $gpagespeed_row_cls ); ?>"><?php echo esc_html( $gpagespeed_row_grade ); ?></span></td>
								<td><?php echo esc_html( (string) $gpagespeed_row_score ); ?></td>
								<td><?php echo esc_html( (string) $gpagespeed_row_struct ); ?></td>
								<td><?php echo esc_html( (string) ( $gpagespeed_row['metrics']['lcp']['display'] ?? '-' ) ); ?></td>
								<td><?php echo esc_html( (string) ( $gpagespeed_row['metrics']['cls']['display'] ?? '-' ) ); ?></td>
								<td><?php echo esc_html( trim( $gpagespeed_row_size . ( '' !== $gpagespeed_row_reqs ? ' (' . $gpagespeed_row_reqs . ')' : '' ) ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</article>
	<?php endif; ?>

	<?php if ( ! empty( $gpagespeed_alerts ) ) : ?>
		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Regression Alert Log', 'gpagespeed' ); ?></h3>
			</div>
			<div class="gps-table-wrap">
				<table class="gps-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Time', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'URL', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Grade / Score', 'gpagespeed' ); ?></th>
							<th><?php esc_html_e( 'Trigger Reason', 'gpagespeed' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( array_slice( $gpagespeed_alerts, 0, 10 ) as $gpagespeed_al ) : ?>
							<tr>
								<td><?php echo esc_html( (string) ( $gpagespeed_al['time'] ?? '' ) ); ?></td>
								<td class="gps-cell-url"><?php echo esc_html( (string) ( $gpagespeed_al['url'] ?? '' ) ); ?></td>
								<td><span class="gps-badge gps-badge--bad"><?php echo esc_html( (string) ( $gpagespeed_al['grade'] ?? 'F' ) . ' (' . (int) ( $gpagespeed_al['score'] ?? 0 ) . ')' ); ?></span></td>
								<td><?php echo esc_html( (string) ( $gpagespeed_al['reason'] ?? '' ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</article>
	<?php endif; ?>
</div>
