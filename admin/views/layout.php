<?php
/**
 * Main GPageSpeed admin layout shell.
 *
 * @package GPageSpeed
 *
 * @var array<string, string> $gpagespeed_tabs
 * @var string                $gpagespeed_active_tab
 * @var array<string, mixed>  $gpagespeed_opts
 * @var array<string, array>  $gpagespeed_summary
 * @var array<string, mixed>  $gpagespeed_assets
 * @var string                $gpagespeed_notice_code
 */

defined( 'ABSPATH' ) || exit;

$gpagespeed_tab_icons = array(
	'dashboard'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>',
	'search-console'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M8 11h6"/><path d="M11 8v6"/></svg>',
	'search-appearance' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9h10"/><path d="M7 13h6"/><path d="M7 17h4"/></svg>',
	'sitemap'           => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="3" width="6" height="4" rx="1"/><rect x="3" y="17" width="6" height="4" rx="1"/><rect x="15" y="17" width="6" height="4" rx="1"/><path d="M12 7v4"/><path d="M6 17v-3a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3"/></svg>',
	'environment'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="6" rx="2"/><rect x="2" y="14" width="20" height="6" rx="2"/><circle cx="6" cy="7" r="1"/><circle cx="6" cy="17" r="1"/></svg>',
	'frontend'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
	'media'             => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-5-5L5 20"/></svg>',
	'pagespeed'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 14l4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>',
	'tools'             => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
);

$gpagespeed_total_active = ( $gpagespeed_summary['seo']['active'] ?? 0 ) + $gpagespeed_summary['environment']['active'] + $gpagespeed_summary['frontend']['active'] + $gpagespeed_summary['media']['active'];
$gpagespeed_total_all    = ( $gpagespeed_summary['seo']['total'] ?? 0 ) + $gpagespeed_summary['environment']['total'] + $gpagespeed_summary['frontend']['total'] + $gpagespeed_summary['media']['total'];
?>
<div class="wrap gps-wrap">
	<header class="gps-header">
		<div class="gps-brand">
			<img
				class="gps-brand-logo"
				src="<?php echo esc_url( GPAGESPEED_URL . 'admin/images/logo.png' ); ?>"
				alt="<?php esc_attr_e( 'GPageSpeed Logo', 'gpagespeed' ); ?>"
				width="46"
				height="46"
			>
			<div class="gps-brand-meta">
				<div class="gps-brand-title-row">
					<h1 class="gps-brand-title"><?php esc_html_e( 'GPageSpeed', 'gpagespeed' ); ?></h1>
					<span class="gps-version-tag">v<?php echo esc_html( GPAGESPEED_VERSION ); ?></span>
				</div>
				<p class="gps-brand-subtitle"><?php esc_html_e( 'Search Engine Optimizations Assistant - Speed, Core Web Vitals & SEO', 'gpagespeed' ); ?></p>
			</div>
		</div>

		<div class="gps-header-actions">
			<div class="gps-header-stat" title="<?php esc_attr_e( 'Active optimizations across SEO, Environment, Frontend, and Media', 'gpagespeed' ); ?>">
				<span class="gps-header-stat-label"><?php esc_html_e( 'Active', 'gpagespeed' ); ?></span>
				<strong class="gps-header-stat-value"><?php echo esc_html( $gpagespeed_total_active . '/' . $gpagespeed_total_all ); ?></strong>
			</div>
			<button type="button" class="gps-btn gps-btn-secondary" id="gps-clear-assets-top">
				<?php esc_html_e( 'Clear Minified Assets', 'gpagespeed' ); ?>
				<span class="gps-chip" id="gps-assets-size-chip"><?php echo esc_html( (string) $gpagespeed_assets['formatted'] ); ?></span>
			</button>
		</div>
	</header>

	<div class="gps-toast-region" id="gps-toast-region" role="status" aria-live="polite"></div>

	<?php
	if ( function_exists( 'settings_errors' ) ) {
		settings_errors( GPAGESPEED_OPTION_KEY );
	}
	?>

	<?php if ( 'imported' === $gpagespeed_notice_code ) : ?>
		<div class="gps-inline-alert gps-inline-alert--success">
			<?php esc_html_e( 'Settings imported successfully.', 'gpagespeed' ); ?>
		</div>
	<?php elseif ( 'import_failed' === $gpagespeed_notice_code ) : ?>
		<div class="gps-inline-alert gps-inline-alert--error">
			<?php esc_html_e( 'Import failed. Please provide a valid GPageSpeed JSON export.', 'gpagespeed' ); ?>
		</div>
	<?php elseif ( 'reset' === $gpagespeed_notice_code ) : ?>
		<div class="gps-inline-alert gps-inline-alert--info">
			<?php esc_html_e( 'All settings have been reset to defaults and generated files cleared.', 'gpagespeed' ); ?>
		</div>
	<?php elseif ( 'gsc_connected' === $gpagespeed_notice_code ) : ?>
		<div class="gps-inline-alert gps-inline-alert--success">
			<?php esc_html_e( 'Google Search Console connected successfully via OAuth 2.0.', 'gpagespeed' ); ?>
		</div>
	<?php elseif ( 'gsc_disconnected' === $gpagespeed_notice_code ) : ?>
		<div class="gps-inline-alert gps-inline-alert--info">
			<?php esc_html_e( 'Google Search Console OAuth connection removed.', 'gpagespeed' ); ?>
		</div>
	<?php elseif ( 'gsc_missing_creds' === $gpagespeed_notice_code ) : ?>
		<div class="gps-inline-alert gps-inline-alert--error">
			<?php esc_html_e( 'Please enter and save your Google OAuth Client ID and Client Secret first before connecting.', 'gpagespeed' ); ?>
		</div>
	<?php elseif ( 'gsc_auth_failed' === $gpagespeed_notice_code ) : ?>
		<div class="gps-inline-alert gps-inline-alert--error">
			<?php esc_html_e( 'Google OAuth authorization failed. Double-check your Client ID, Secret, and Authorized Redirect URI.', 'gpagespeed' ); ?>
		</div>
	<?php endif; ?>

	<div class="gps-shell">
		<nav class="gps-nav" aria-label="<?php esc_attr_e( 'GPageSpeed Sections', 'gpagespeed' ); ?>">
			<ul class="gps-nav-list">
				<?php foreach ( $gpagespeed_tabs as $gpagespeed_slug => $gpagespeed_label ) : ?>
					<?php
					$gpagespeed_url       = add_query_arg(
						array(
							'page' => \GPageSpeed\Admin::MENU_SLUG,
							'tab'  => $gpagespeed_slug,
						),
						admin_url( 'admin.php' )
					);
					$gpagespeed_is_active = ( $gpagespeed_active_tab === $gpagespeed_slug );
					?>
					<li>
						<a
							href="<?php echo esc_url( $gpagespeed_url ); ?>"
							class="gps-nav-link<?php echo $gpagespeed_is_active ? ' is-active' : ''; ?>"
							<?php echo $gpagespeed_is_active ? 'aria-current="page"' : ''; ?>
						>
							<span class="gps-nav-icon">
								<?php
								echo wp_kses(
									$gpagespeed_tab_icons[ $gpagespeed_slug ] ?? '',
									array(
										'svg'      => array(
											'viewbox'         => true,
											'fill'            => true,
											'stroke'          => true,
											'stroke-width'    => true,
											'stroke-linecap'  => true,
											'stroke-linejoin' => true,
											'aria-hidden'     => true,
										),
										'rect'     => array(
											'x'      => true,
											'y'      => true,
											'width'  => true,
											'height' => true,
											'rx'     => true,
										),
										'circle'   => array(
											'cx' => true,
											'cy' => true,
											'r'  => true,
										),
										'polyline' => array(
											'points' => true,
										),
										'path'     => array(
											'd' => true,
										),
									)
								);
								?>
							</span>
							<span><?php echo esc_html( $gpagespeed_label ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<main class="gps-main" tabindex="-1">
			<?php
			$gpagespeed_view_file = GPAGESPEED_DIR . 'admin/views/tab-' . $gpagespeed_active_tab . '.php';
			if ( is_readable( $gpagespeed_view_file ) ) {
				include $gpagespeed_view_file;
			}
			?>
		</main>
	</div>
</div>
