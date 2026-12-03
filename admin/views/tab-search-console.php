<?php
/**
 * Connect Your Site to Google Search Console & Webmaster Tools tab template.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gpagespeed_opts
 */

defined( 'ABSPATH' ) || exit;

$gpagespeed_gsc_verified  = ! empty( $gpagespeed_opts['gsc_verification_code'] );
$gpagespeed_gsc_connected = \GPageSpeed\Search_Console::is_oauth_connected();
$gpagespeed_redirect_uri  = \GPageSpeed\Search_Console::get_redirect_uri();
$gpagespeed_property_url  = \GPageSpeed\Search_Console::get_property_url();
$gpagespeed_sitemap_url   = \GPageSpeed\Sitemap::get_index_url();
$gpagespeed_gsc_stats     = get_option( \GPageSpeed\Search_Console::STATS_OPTION, array() );
$gpagespeed_gsc_console   = 'https://search.google.com/search-console?resource_id=' . rawurlencode( $gpagespeed_property_url );
$gpagespeed_gsc_sitemaps  = 'https://search.google.com/search-console/sitemaps?resource_id=' . rawurlencode( $gpagespeed_property_url );
?>

<section class="gps-section">
	<div class="gps-section-header">
		<h2><?php esc_html_e( 'Connect Your Site to Google Search Console', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Verify site ownership via HTML meta tag in seconds, submit your XML sitemap, and optionally connect Google Search Console directly via OAuth 2.0 (zero third-party proxy servers).', 'gpagespeed' ); ?></p>
	</div>

	<form method="post" action="options.php" class="gps-form">
		<?php settings_fields( 'gpagespeed_settings_group' ); ?>
		<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="search-console">

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( '1. Google Search Console HTML Verification (Quick Connect)', 'gpagespeed' ); ?></h3>
				<?php if ( $gpagespeed_gsc_verified ) : ?>
					<span class="gps-badge gps-badge--ok"><?php esc_html_e( 'Verification Tag Active', 'gpagespeed' ); ?></span>
				<?php else : ?>
					<span class="gps-badge gps-badge--neutral"><?php esc_html_e( 'Not Verified Yet', 'gpagespeed' ); ?></span>
				<?php endif; ?>
			</div>

			<p class="gps-muted gps-mb-12">
				<?php esc_html_e( 'In Google Search Console, choose URL Prefix → HTML Tag and paste either the full <meta> tag or just the verification code below. GPageSpeed automatically extracts the clean code and outputs it in your homepage <head>.', 'gpagespeed' ); ?>
			</p>

			<div class="gps-field gps-mb-16">
				<label for="gps_gsc_verification_code"><?php esc_html_e( 'Google Verification Code (google-site-verification)', 'gpagespeed' ); ?></label>
				<input
					type="text"
					id="gps_gsc_verification_code"
					name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gsc_verification_code]"
					value="<?php echo esc_attr( (string) $gpagespeed_opts['gsc_verification_code'] ); ?>"
					class="gps-input gps-code"
					placeholder='Paste code or <meta name="google-site-verification" content="..." />'
				>
			</div>

			<div class="gps-hero-links">
				<a href="<?php echo esc_url( $gpagespeed_gsc_console ); ?>" target="_blank" rel="noopener noreferrer" class="gps-btn gps-btn-secondary">
					<?php esc_html_e( 'Open Google Search Console', 'gpagespeed' ); ?> &nearr;
				</a>
				<a href="<?php echo esc_url( $gpagespeed_gsc_sitemaps ); ?>" target="_blank" rel="noopener noreferrer" class="gps-btn gps-btn-secondary">
					<?php esc_html_e( 'Submit Sitemap in GSC', 'gpagespeed' ); ?> &nearr;
				</a>
			</div>
		</article>

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( '2. Additional Webmaster Verification Tags (Optional)', 'gpagespeed' ); ?></h3>
			</div>
			<div class="gps-grid-2">
				<div class="gps-field">
					<label for="gps_bing_verification_code"><?php esc_html_e( 'Bing Webmaster Tools (msvalidate.01)', 'gpagespeed' ); ?></label>
					<input type="text" id="gps_bing_verification_code" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[bing_verification_code]" value="<?php echo esc_attr( (string) $gpagespeed_opts['bing_verification_code'] ); ?>" class="gps-input gps-code">
				</div>
				<div class="gps-field">
					<label for="gps_yandex_verification_code"><?php esc_html_e( 'Yandex Webmaster (yandex-verification)', 'gpagespeed' ); ?></label>
					<input type="text" id="gps_yandex_verification_code" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[yandex_verification_code]" value="<?php echo esc_attr( (string) $gpagespeed_opts['yandex_verification_code'] ); ?>" class="gps-input gps-code">
				</div>
				<div class="gps-field">
					<label for="gps_pinterest_verification_code"><?php esc_html_e( 'Pinterest Verification (p:domain_verify)', 'gpagespeed' ); ?></label>
					<input type="text" id="gps_pinterest_verification_code" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[pinterest_verification_code]" value="<?php echo esc_attr( (string) $gpagespeed_opts['pinterest_verification_code'] ); ?>" class="gps-input gps-code">
				</div>
				<div class="gps-field">
					<label for="gps_baidu_verification_code"><?php esc_html_e( 'Baidu Webmaster (baidu-site-verification)', 'gpagespeed' ); ?></label>
					<input type="text" id="gps_baidu_verification_code" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[baidu_verification_code]" value="<?php echo esc_attr( (string) $gpagespeed_opts['baidu_verification_code'] ); ?>" class="gps-input gps-code">
				</div>
			</div>
		</article>

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( '3. Direct Google Search Console OAuth 2.0 API (Optional)', 'gpagespeed' ); ?></h3>
				<?php if ( $gpagespeed_gsc_connected ) : ?>
					<span class="gps-badge gps-badge--ok"><?php esc_html_e( 'OAuth Connected', 'gpagespeed' ); ?></span>
				<?php else : ?>
					<span class="gps-badge gps-badge--neutral"><?php esc_html_e( 'Disconnected', 'gpagespeed' ); ?></span>
				<?php endif; ?>
			</div>

			<p class="gps-muted gps-mb-12">
				<?php esc_html_e( 'Connect directly using your own Google Cloud OAuth 2.0 Web Application credentials (enable Google Search Console API). Enables 1-click XML Sitemap submission and on-demand 28-day Clicks/Impressions analytics right inside WordPress.', 'gpagespeed' ); ?>
			</p>

			<div class="gps-field gps-mb-12">
				<label for="gps_gsc_redirect_uri"><?php esc_html_e( 'Authorized Redirect URI (add this to your Google Cloud OAuth Client)', 'gpagespeed' ); ?></label>
				<div class="gps-copy-row">
					<input type="text" id="gps_gsc_redirect_uri" readonly value="<?php echo esc_attr( $gpagespeed_redirect_uri ); ?>" class="gps-input gps-code">
					<button type="button" class="gps-btn gps-btn-secondary gps-copy-btn" data-copy-target="gps_gsc_redirect_uri">
						<?php esc_html_e( 'Copy', 'gpagespeed' ); ?>
					</button>
				</div>
			</div>

			<div class="gps-grid-3">
				<div class="gps-field">
					<label for="gps_gsc_client_id"><?php esc_html_e( 'Google OAuth Client ID', 'gpagespeed' ); ?></label>
					<input type="text" id="gps_gsc_client_id" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gsc_client_id]" value="<?php echo esc_attr( (string) $gpagespeed_opts['gsc_client_id'] ); ?>" class="gps-input gps-code" autocomplete="off">
				</div>
				<div class="gps-field">
					<label for="gps_gsc_client_secret"><?php esc_html_e( 'Google OAuth Client Secret', 'gpagespeed' ); ?></label>
					<input type="password" id="gps_gsc_client_secret" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gsc_client_secret]" value="<?php echo esc_attr( (string) $gpagespeed_opts['gsc_client_secret'] ); ?>" class="gps-input gps-code" autocomplete="off">
				</div>
				<div class="gps-field">
					<label for="gps_gsc_property_url"><?php esc_html_e( 'GSC Property URL (or sc-domain:example.com)', 'gpagespeed' ); ?></label>
					<input type="text" id="gps_gsc_property_url" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gsc_property_url]" value="<?php echo esc_attr( (string) $gpagespeed_opts['gsc_property_url'] ); ?>" class="gps-input gps-code" placeholder="<?php echo esc_attr( trailingslashit( home_url( '/' ) ) ); ?>">
				</div>
			</div>
		</article>

		<div class="gps-form-footer gps-mb-16">
			<button type="submit" class="gps-btn gps-btn-primary">
				<?php esc_html_e( 'Save Search Console Settings', 'gpagespeed' ); ?>
			</button>
		</div>
	</form>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Google Search Console Connection & Live Actions', 'gpagespeed' ); ?></h3>
		</div>

		<div class="gps-hero-links">
			<?php if ( ! $gpagespeed_gsc_connected ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="gpagespeed_gsc_connect">
					<?php wp_nonce_field( 'gpagespeed_gsc_connect_action', 'gpagespeed_gsc_connect_nonce' ); ?>
					<button type="submit" class="gps-btn gps-btn-primary">
						<?php esc_html_e( 'Connect to Google Search Console', 'gpagespeed' ); ?>
					</button>
				</form>
			<?php else : ?>
				<button type="button" class="gps-btn gps-btn-primary" id="gps-gsc-submit-sitemap">
					<?php esc_html_e( 'Submit Sitemap Now', 'gpagespeed' ); ?>
				</button>
				<button type="button" class="gps-btn gps-btn-secondary" id="gps-gsc-fetch-stats">
					<?php esc_html_e( 'Refresh 28-Day Search Performance', 'gpagespeed' ); ?>
				</button>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="gpagespeed_gsc_disconnect">
					<?php wp_nonce_field( 'gpagespeed_gsc_disconnect_action', 'gpagespeed_gsc_disconnect_nonce' ); ?>
					<button type="submit" class="gps-btn gps-btn-danger">
						<?php esc_html_e( 'Disconnect', 'gpagespeed' ); ?>
					</button>
				</form>
			<?php endif; ?>
		</div>

		<div id="gps-gsc-stats-panel" class="gps-mt-16">
			<?php if ( is_array( $gpagespeed_gsc_stats ) && ! empty( $gpagespeed_gsc_stats['fetched_at'] ) ) : ?>
				<p class="gps-muted gps-mb-12">
					<?php
					printf(
						/* translators: 1: date range, 2: timestamp */
						esc_html__( 'Period: %1$s (updated %2$s)', 'gpagespeed' ),
						esc_html( (string) ( $gpagespeed_gsc_stats['period'] ?? '' ) ),
						esc_html( (string) ( $gpagespeed_gsc_stats['fetched_at'] ?? '' ) )
					);
					?>
				</p>
				<div class="gps-cwv-grid" style="grid-template-columns:repeat(4,minmax(0,1fr));">
					<div class="gps-cwv-tile gps-cwv-tile--good"><span class="gps-cwv-label"><?php esc_html_e( 'Total Clicks', 'gpagespeed' ); ?></span><strong class="gps-cwv-val"><?php echo esc_html( (string) ( $gpagespeed_gsc_stats['clicks'] ?? 0 ) ); ?></strong></div>
					<div class="gps-cwv-tile gps-cwv-tile--good"><span class="gps-cwv-label"><?php esc_html_e( 'Impressions', 'gpagespeed' ); ?></span><strong class="gps-cwv-val"><?php echo esc_html( (string) ( $gpagespeed_gsc_stats['impressions'] ?? 0 ) ); ?></strong></div>
					<div class="gps-cwv-tile"><span class="gps-cwv-label"><?php esc_html_e( 'Average CTR', 'gpagespeed' ); ?></span><strong class="gps-cwv-val"><?php echo esc_html( (string) ( $gpagespeed_gsc_stats['ctr'] ?? '0%' ) ); ?></strong></div>
					<div class="gps-cwv-tile"><span class="gps-cwv-label"><?php esc_html_e( 'Avg. Position', 'gpagespeed' ); ?></span><strong class="gps-cwv-val"><?php echo esc_html( (string) ( $gpagespeed_gsc_stats['position'] ?? 0 ) ); ?></strong></div>
				</div>
				<?php if ( ! empty( $gpagespeed_gsc_stats['queries'] ) && is_array( $gpagespeed_gsc_stats['queries'] ) ) : ?>
					<div class="gps-table-wrap gps-mt-16">
						<table class="gps-table">
							<thead>
								<tr>
									<th><?php esc_html_e( 'Top Query', 'gpagespeed' ); ?></th>
									<th><?php esc_html_e( 'Clicks', 'gpagespeed' ); ?></th>
									<th><?php esc_html_e( 'Impressions', 'gpagespeed' ); ?></th>
									<th><?php esc_html_e( 'CTR', 'gpagespeed' ); ?></th>
									<th><?php esc_html_e( 'Position', 'gpagespeed' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $gpagespeed_gsc_stats['queries'] as $gpagespeed_q ) : ?>
									<tr>
										<td><?php echo esc_html( (string) ( $gpagespeed_q['query'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( (string) ( $gpagespeed_q['clicks'] ?? 0 ) ); ?></td>
										<td><?php echo esc_html( (string) ( $gpagespeed_q['impressions'] ?? 0 ) ); ?></td>
										<td><?php echo esc_html( (string) ( $gpagespeed_q['ctr'] ?? '0%' ) ); ?></td>
										<td><?php echo esc_html( (string) ( $gpagespeed_q['position'] ?? 0 ) ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</article>
</section>
