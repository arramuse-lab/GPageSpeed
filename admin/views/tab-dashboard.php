<?php
/**
 * Dashboard Overview tab template.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gps_opts
 * @var array<string, array> $gps_summary
 * @var array<string, mixed> $gps_assets
 */

defined( 'ABSPATH' ) || exit;

$gps_total_active = ( $gps_summary['seo']['active'] ?? 0 ) + $gps_summary['environment']['active'] + $gps_summary['frontend']['active'] + $gps_summary['media']['active'];
$gps_total_all    = max( 1, ( $gps_summary['seo']['total'] ?? 0 ) + $gps_summary['environment']['total'] + $gps_summary['frontend']['total'] + $gps_summary['media']['total'] );
$gps_pct          = (int) round( ( $gps_total_active / $gps_total_all ) * 100 );
$gps_dash_offset  = (int) round( 251.2 - ( 251.2 * $gps_pct / 100 ) );

$gps_htaccess_ok = \GPageSpeed\Htaccess::is_writable();
$gps_webp_ok     = \GPageSpeed\Media::supports_webp();
$gps_driver      = \GPageSpeed\Media::get_image_driver();
$gps_media_stats = \GPageSpeed\Media::get_library_stats();
$gps_history     = \GPageSpeed\Pagespeed::get_history();
$gps_latest_psi  = $gps_history[0] ?? null;

$gps_category_cards = array(
	array(
		'tab'    => 'search-console',
		'title'  => __( 'SEO, Search Console & Sitemap', 'gpagespeed' ),
		'desc'   => __( 'Google Search Console connect, Search Appearance titles/schema, and XML Sitemap generator.', 'gpagespeed' ),
		'active' => $gps_summary['seo']['active'] ?? 0,
		'total'  => $gps_summary['seo']['total'] ?? 5,
		'accent' => 'blue',
	),
	array(
		'tab'    => 'environment',
		'title'  => __( 'Environment', 'gpagespeed' ),
		'desc'   => __( 'GZIP, Browser Caching (Immutable/ETag), Keep-Alive, CDN, Heartbeat API, Database hygiene, and HTTPS.', 'gpagespeed' ),
		'active' => $gps_summary['environment']['active'],
		'total'  => $gps_summary['environment']['total'],
		'accent' => 'blue',
	),
	array(
		'tab'    => 'frontend',
		'title'  => __( 'Frontend', 'gpagespeed' ),
		'desc'   => __( 'HTML/CSS/JS minification, Inline small CSS, Defer & Delay 3rd-party JS, Preconnect, Web Fonts, and bloat cleanup.', 'gpagespeed' ),
		'active' => $gps_summary['frontend']['active'],
		'total'  => $gps_summary['frontend']['total'],
		'accent' => 'emerald',
	),
	array(
		'tab'    => 'media',
		'title'  => __( 'Media', 'gpagespeed' ),
		'desc'   => __( 'Lazy Load, LCP Preload, Explicit CLS Dimensions, YouTube Facades, GD/Imagick compression, and WebP.', 'gpagespeed' ),
		'active' => $gps_summary['media']['active'],
		'total'  => $gps_summary['media']['total'],
		'accent' => 'crimson',
	),
);
?>

<section class="gps-section">
	<div class="gps-hero-card">
		<div class="gps-hero-copy">
			<h2><?php esc_html_e( 'SEO, GTmetrix & Core Web Vitals Readiness', 'gpagespeed' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: 1: active optimizations count, 2: total optimizations count */
					esc_html__( '%1$d of %2$d core SEO, GTmetrix, and Core Web Vitals optimizations are currently active. GPageSpeed operates without page-cache conflicts, custom REST endpoints, or background telemetry.', 'gpagespeed' ),
					(int) $gps_total_active,
					(int) $gps_total_all
				);
				?>
			</p>
			<div class="gps-hero-links">
				<a class="gps-btn gps-btn-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=gpagespeed&tab=search-console' ) ); ?>">
					<?php esc_html_e( 'Connect Search Console', 'gpagespeed' ); ?>
				</a>
				<a class="gps-btn gps-btn-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=gpagespeed&tab=sitemap' ) ); ?>">
					<?php esc_html_e( 'XML Sitemap', 'gpagespeed' ); ?>
				</a>
				<a class="gps-btn gps-btn-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=gpagespeed&tab=pagespeed' ) ); ?>">
					<?php esc_html_e( 'PageSpeed & GTmetrix', 'gpagespeed' ); ?>
				</a>
			</div>
		</div>

		<div class="gps-gauge" aria-label="<?php echo esc_attr( sprintf( '%d%%', $gps_pct ) ); ?>">
			<svg viewBox="0 0 100 100" class="gps-gauge-svg" aria-hidden="true">
				<circle cx="50" cy="50" r="40" class="gps-gauge-track" />
				<circle cx="50" cy="50" r="40" class="gps-gauge-fill" stroke-dasharray="251.2" stroke-dashoffset="<?php echo esc_attr( (string) $gps_dash_offset ); ?>" />
			</svg>
			<div class="gps-gauge-center">
				<strong><?php echo esc_html( (string) $gps_pct ); ?>%</strong>
				<span><?php esc_html_e( 'Active', 'gpagespeed' ); ?></span>
			</div>
		</div>
	</div>

	<div class="gps-grid-2">
		<?php foreach ( $gps_category_cards as $gps_card ) : ?>
			<article class="gps-card gps-card--stat">
				<div class="gps-card-head">
					<h3><?php echo esc_html( $gps_card['title'] ); ?></h3>
					<span class="gps-pill gps-pill--<?php echo esc_attr( $gps_card['accent'] ); ?>">
						<?php echo esc_html( $gps_card['active'] . '/' . $gps_card['total'] ); ?>
					</span>
				</div>
				<p class="gps-muted"><?php echo esc_html( $gps_card['desc'] ); ?></p>
				<a class="gps-text-link" href="<?php echo esc_url( admin_url( 'admin.php?page=gpagespeed&tab=' . $gps_card['tab'] ) ); ?>">
					<?php esc_html_e( 'Manage settings', 'gpagespeed' ); ?> &rarr;
				</a>
			</article>
		<?php endforeach; ?>
	</div>

	<div class="gps-grid-2">
		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Server Capabilities', 'gpagespeed' ); ?></h3>
			</div>
			<dl class="gps-dl">
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'PHP Version', 'gpagespeed' ); ?></dt>
					<dd><span class="gps-badge gps-badge--ok"><?php echo esc_html( PHP_VERSION ); ?></span></dd>
				</div>
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'Image Engine', 'gpagespeed' ); ?></dt>
					<dd><?php echo esc_html( $gps_driver ); ?></dd>
				</div>
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'Native WebP Encoding', 'gpagespeed' ); ?></dt>
					<dd>
						<?php if ( $gps_webp_ok ) : ?>
							<span class="gps-badge gps-badge--ok"><?php esc_html_e( 'Supported', 'gpagespeed' ); ?></span>
						<?php else : ?>
							<span class="gps-badge gps-badge--warn"><?php esc_html_e( 'Unavailable', 'gpagespeed' ); ?></span>
						<?php endif; ?>
					</dd>
				</div>
				<div class="gps-dl-row">
					<dt><?php esc_html_e( '.htaccess Writable', 'gpagespeed' ); ?></dt>
					<dd>
						<?php if ( $gps_htaccess_ok ) : ?>
							<span class="gps-badge gps-badge--ok"><?php esc_html_e( 'Writable', 'gpagespeed' ); ?></span>
						<?php else : ?>
							<span class="gps-badge gps-badge--neutral"><?php esc_html_e( 'Read-only / Non-Apache', 'gpagespeed' ); ?></span>
						<?php endif; ?>
					</dd>
				</div>
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'Generated CSS/JS Assets', 'gpagespeed' ); ?></dt>
					<dd id="gps-dashboard-assets-stat">
						<?php
						printf(
							/* translators: 1: file count, 2: formatted size */
							esc_html__( '%1$d files (%2$s)', 'gpagespeed' ),
							(int) $gps_assets['files'],
							esc_html( (string) $gps_assets['formatted'] )
						);
						?>
					</dd>
				</div>
			</dl>
		</article>

		<article class="gps-card">
			<div class="gps-card-head">
				<h3><?php esc_html_e( 'Media & Latest Speed Check', 'gpagespeed' ); ?></h3>
			</div>
			<dl class="gps-dl">
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'JPEG/PNG Library Items', 'gpagespeed' ); ?></dt>
					<dd><?php echo esc_html( (string) $gps_media_stats['total'] ); ?></dd>
				</div>
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'Optimized Images', 'gpagespeed' ); ?></dt>
					<dd><?php echo esc_html( $gps_media_stats['compressed'] . ' / ' . $gps_media_stats['total'] ); ?></dd>
				</div>
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'WebP Copies Generated', 'gpagespeed' ); ?></dt>
					<dd><?php echo esc_html( $gps_media_stats['webp'] . ' / ' . $gps_media_stats['total'] ); ?></dd>
				</div>
				<div class="gps-dl-row">
					<dt><?php esc_html_e( 'Last PageSpeed Score', 'gpagespeed' ); ?></dt>
					<dd>
						<?php if ( is_array( $gps_latest_psi ) ) : ?>
							<?php
							$gps_psi_score = (int) ( $gps_latest_psi['score'] ?? 0 );
							$gps_psi_cls   = $gps_psi_score >= 90 ? 'ok' : ( $gps_psi_score >= 50 ? 'warn' : 'bad' );
							?>
							<span class="gps-badge gps-badge--<?php echo esc_attr( $gps_psi_cls ); ?>">
								<?php echo esc_html( $gps_psi_score . '/100 (' . strtoupper( (string) ( $gps_latest_psi['strategy'] ?? 'mobile' ) ) . ')' ); ?>
							</span>
						<?php else : ?>
							<span class="gps-muted"><?php esc_html_e( 'Not tested yet', 'gpagespeed' ); ?></span>
						<?php endif; ?>
					</dd>
				</div>
			</dl>
		</article>
	</div>
</section>
