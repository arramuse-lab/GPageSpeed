<?php
/**
 * WordPress Dashboard UI controller using native Settings API, admin-post, and nonce-verified admin-ajax.
 *
 * Strictly zero custom REST API routes, zero external telemetry, zero promotional banners.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the GPageSpeed admin menu, assets, Settings API, and interactive tools.
 */
class Admin {

	/**
	 * Top-level menu slug.
	 */
	const MENU_SLUG = 'gpagespeed';

	/**
	 * Return valid UI tabs in display order (resolved lazily after init for WP 6.7+ i18n).
	 *
	 * @return array<string, string>
	 */
	public function get_tabs() {
		return array(
			'dashboard'         => __( 'Dashboard', 'gpagespeed' ),
			'search-console'    => __( 'Search Console', 'gpagespeed' ),
			'search-appearance' => __( 'Search Appearance', 'gpagespeed' ),
			'sitemap'           => __( 'XML Sitemap', 'gpagespeed' ),
			'environment'       => __( 'Environment', 'gpagespeed' ),
			'frontend'          => __( 'Frontend', 'gpagespeed' ),
			'media'             => __( 'Media', 'gpagespeed' ),
			'pagespeed'         => __( 'PageSpeed & GTmetrix', 'gpagespeed' ),
			'tools'             => __( 'Tools', 'gpagespeed' ),
		);
	}

	/**
	 * Register all WordPress admin hooks.
	 */
	public function register_hooks() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_head', array( $this, 'print_menu_icon_css' ) );
		add_filter( 'plugin_action_links_' . GPAGESPEED_BASENAME, array( $this, 'add_settings_link' ) );

		// Nonce-protected interactive tool handlers (zero REST API).
		add_action( 'wp_ajax_gpagespeed_clear_assets', array( $this, 'ajax_clear_assets' ) );
		add_action( 'wp_ajax_gpagespeed_run_db_cleanup', array( $this, 'ajax_run_db_cleanup' ) );
		add_action( 'wp_ajax_gpagespeed_run_pagespeed', array( $this, 'ajax_run_pagespeed' ) );
		add_action( 'wp_ajax_gpagespeed_batch_media', array( $this, 'ajax_batch_media' ) );

		// Native admin-post handlers for JSON Export, Import, Reset, and Performance CSV Export.
		add_action( 'admin_post_gpagespeed_export_settings', array( $this, 'handle_export' ) );
		add_action( 'admin_post_gpagespeed_import_settings', array( $this, 'handle_import' ) );
		add_action( 'admin_post_gpagespeed_reset_settings', array( $this, 'handle_reset' ) );
		add_action( 'admin_post_gpagespeed_export_csv', array( $this, 'handle_export_csv' ) );
	}

	/**
	 * Register top-level GPageSpeed admin menu with custom jet speedometer icon.
	 */
	public function register_menu() {
		add_menu_page(
			__( 'GPageSpeed', 'gpagespeed' ),
			__( 'GPageSpeed', 'gpagespeed' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'render_page' ),
			GPAGESPEED_URL . 'admin/images/menu-icon.png',
			81
		);
	}

	/**
	 * Constrain custom PNG menu icon smoothly to 20x20 inside WP admin sidebar.
	 */
	public function print_menu_icon_css() {
		echo '<style>#toplevel_page_gpagespeed .wp-menu-image img{width:20px;height:20px;padding:6px 0 0;opacity:1;}</style>';
	}

	/**
	 * Add quick "Settings" link on the Plugins list screen.
	 *
	 * @param mixed $links Existing plugin action links.
	 * @return array<int, string>
	 */
	public function add_settings_link( $links ) {
		if ( ! is_array( $links ) ) {
			$links = array();
		}

		$url = admin_url( 'admin.php?page=' . self::MENU_SLUG );
		array_unshift(
			$links,
			'<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'gpagespeed' ) . '</a>'
		);
		return $links;
	}

	/**
	 * Register unified plugin setting with WordPress Settings API.
	 */
	public function register_settings() {
		register_setting(
			'gpagespeed_settings_group',
			GPAGESPEED_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Options::class, 'sanitize' ),
				'default'           => Options::defaults(),
			)
		);
	}

	/**
	 * Enqueue lightweight vanilla CSS and vanilla JS strictly on the GPageSpeed admin screen.
	 *
	 * @param mixed $hook_suffix Current admin screen hook suffix.
	 */
	public function enqueue_assets( $hook_suffix = '' ) {
		if ( 'toplevel_page_' . self::MENU_SLUG !== (string) $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'gpagespeed-admin',
			GPAGESPEED_URL . 'admin/css/admin.css',
			array(),
			GPAGESPEED_VERSION
		);

		wp_enqueue_script(
			'gpagespeed-admin',
			GPAGESPEED_URL . 'admin/js/admin.js',
			array(),
			GPAGESPEED_VERSION,
			true
		);

		wp_localize_script(
			'gpagespeed-admin',
			'gpagespeedAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'gpagespeed_admin_nonce' ),
				'i18n'    => array(
					'running'      => __( 'Running...', 'gpagespeed' ),
					'testing'      => __( 'Analyzing via Google PageSpeed Insights (15-30s)...', 'gpagespeed' ),
					'clearing'     => __( 'Clearing...', 'gpagespeed' ),
					'cleaning'     => __( 'Cleaning database...', 'gpagespeed' ),
					'processing'   => __( 'Processing images...', 'gpagespeed' ),
					'done'         => __( 'Completed.', 'gpagespeed' ),
					'errorGeneric' => __( 'Request failed. Please try again.', 'gpagespeed' ),
					'confirmReset' => __( 'Reset all GPageSpeed settings to defaults?', 'gpagespeed' ),
				),
			)
		);
	}

	/**
	 * Determine the currently requested tab slug.
	 *
	 * @return string
	 */
	public function get_active_tab() {
		$tabs = $this->get_tabs();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard';
		return array_key_exists( $tab, $tabs ) ? $tab : 'dashboard';
	}

	/**
	 * Render the GPageSpeed admin dashboard shell and active tab template.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'gpagespeed' ) );
		}

		$gpagespeed_tabs       = $this->get_tabs();
		$gpagespeed_active_tab = $this->get_active_tab();
		$gpagespeed_opts       = Options::all();
		$gpagespeed_summary    = Options::get_summary_counts();
		$gpagespeed_assets     = Assets_Store::stats();

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$gpagespeed_notice_code = isset( $_GET['gps_notice'] ) ? sanitize_key( wp_unslash( $_GET['gps_notice'] ) ) : '';

		include GPAGESPEED_DIR . 'admin/views/layout.php';
	}

	/**
	 * AJAX handler: clear generated minified/combined CSS & JS files.
	 */
	public function ajax_clear_assets(): void {
		check_ajax_referer( 'gpagespeed_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'gpagespeed' ) ), 403 );
		}

		$deleted = Assets_Store::purge_all( false );
		$stats   = Assets_Store::stats();

		wp_send_json_success(
			array(
				'deleted' => $deleted,
				'stats'   => $stats,
				/* translators: %d: number of removed files */
				'message' => sprintf( __( 'Cleared %d generated asset file(s).', 'gpagespeed' ), $deleted ),
			)
		);
	}

	/**
	 * AJAX handler: run selected database maintenance tasks on demand.
	 */
	public function ajax_run_db_cleanup(): void {
		check_ajax_referer( 'gpagespeed_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'gpagespeed' ) ), 403 );
		}

		$raw_tasks = isset( $_POST['tasks'] ) && is_array( $_POST['tasks'] )
			? array_map( 'sanitize_key', wp_unslash( $_POST['tasks'] ) )
			: array();
		$tasks     = array_values( array_intersect( Database::TASKS, $raw_tasks ) );

		if ( empty( $tasks ) ) {
			wp_send_json_error(
				array( 'message' => __( 'Select at least one cleanup task before running maintenance.', 'gpagespeed' ) )
			);
		}

		$db      = new Database();
		$results = $db->run_tasks( $tasks );
		$counts  = Database::get_counts();
		$total   = array_sum( $results );

		wp_send_json_success(
			array(
				'results'      => $results,
				'counts'       => $counts,
				'last_cleanup' => (string) get_option( 'gpagespeed_last_db_cleanup', '' ),
				/* translators: %d: total database items cleaned */
				'message'      => sprintf( __( 'Database maintenance complete (%d item(s) cleaned/optimized).', 'gpagespeed' ), $total ),
			)
		);
	}

	/**
	 * AJAX handler: run on-demand Google PageSpeed Insights v5 or GTmetrix v2.0 analysis.
	 */
	public function ajax_run_pagespeed() {
		check_ajax_referer( 'gpagespeed_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'gpagespeed' ) ), 403 );
		}

		$url        = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : home_url( '/' );
		$strategy   = isset( $_POST['strategy'] ) ? sanitize_key( wp_unslash( $_POST['strategy'] ) ) : 'mobile';
		$engine     = isset( $_POST['engine'] ) ? sanitize_key( wp_unslash( $_POST['engine'] ) ) : 'psi';
		$extra      = array(
			'location'   => isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : (string) Options::get( 'gtmetrix_location', '1' ),
			'connection' => isset( $_POST['connection'] ) ? sanitize_key( wp_unslash( $_POST['connection'] ) ) : (string) Options::get( 'gtmetrix_connection', 'unthrottled' ),
			'adblock'    => ! empty( $_POST['adblock'] ) ? 1 : (int) Options::get( 'gtmetrix_adblock', 0 ),
		);

		$result = Pagespeed::run_test( $url, $strategy, $engine, $extra );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		$history = Pagespeed::get_history();

		wp_send_json_success(
			array(
				'result'    => $result,
				'history'   => $history,
				'trend_svg' => Pagespeed::render_trend_svg( $history ),
				'message'   => 'gtmetrix' === $engine
					? __( 'GTmetrix analysis completed.', 'gpagespeed' )
					: __( 'PageSpeed Insights analysis completed.', 'gpagespeed' ),
			)
		);
	}

	/**
	 * AJAX handler: batch-process existing Media Library images (compression or WebP).
	 */
	public function ajax_batch_media() {
		check_ajax_referer( 'gpagespeed_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'gpagespeed' ) ), 403 );
		}

		$mode = isset( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : 'webp';
		if ( ! in_array( $mode, array( 'compress', 'webp' ), true ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid batch mode.', 'gpagespeed' ) ) );
		}

		if ( 'webp' === $mode && ! Media::supports_webp() ) {
			wp_send_json_error( array( 'message' => __( 'WebP encoding is not supported by PHP GD/Imagick on this server.', 'gpagespeed' ) ) );
		}

		if ( 'compress' === $mode && (int) Options::get( 'image_compression_level', 0 ) <= 0 ) {
			wp_send_json_error( array( 'message' => __( 'Select a compression level (Low, Medium, or High) and save settings first.', 'gpagespeed' ) ) );
		}

		$media  = new Media();
		$batch  = $media->process_batch( $mode, 5 );
		$stats  = Media::get_library_stats();

		wp_send_json_success(
			array(
				'batch' => $batch,
				'stats' => $stats,
			)
		);
	}

	/**
	 * Download current plugin settings as a JSON file.
	 */
	public function handle_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized.', 'gpagespeed' ) );
		}

		check_admin_referer( 'gpagespeed_export_action', 'gpagespeed_export_nonce' );

		$filename = 'gpagespeed-settings-' . gmdate( 'Y-m-d' ) . '.json';
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON file download.
		echo Options::export_json( false );
		exit;
	}

	/**
	 * Download performance test history as an RFC-4180 CSV report.
	 */
	public function handle_export_csv() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized.', 'gpagespeed' ) );
		}

		check_admin_referer( 'gpagespeed_export_csv_action', 'gpagespeed_export_csv_nonce' );

		$filename = 'gpagespeed-performance-report-' . gmdate( 'Y-m-d' ) . '.csv';
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSV file download.
		echo Pagespeed::build_csv();
		exit;
	}

	/**
	 * Import settings from pasted JSON string.
	 */
	public function handle_import() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized.', 'gpagespeed' ) );
		}

		check_admin_referer( 'gpagespeed_import_action', 'gpagespeed_import_nonce' );

		$raw_json = isset( $_POST['gpagespeed_import_json'] ) ? sanitize_textarea_field( wp_unslash( $_POST['gpagespeed_import_json'] ) ) : '';
		$ok       = '' !== trim( $raw_json ) && Options::import_json( $raw_json );

		$redirect = add_query_arg(
			array(
				'page'       => self::MENU_SLUG,
				'tab'        => 'tools',
				'gps_notice' => $ok ? 'imported' : 'import_failed',
			),
			admin_url( 'admin.php' )
		);

		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Reset all settings to clean defaults, remove .htaccess blocks, and clear generated assets.
	 */
	public function handle_reset() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized.', 'gpagespeed' ) );
		}

		check_admin_referer( 'gpagespeed_reset_action', 'gpagespeed_reset_nonce' );

		Htaccess::remove_all_blocks();
		Assets_Store::purge_all( false );
		wp_clear_scheduled_hook( 'gpagespeed_db_maintenance_cron' );
		wp_clear_scheduled_hook( 'gpagespeed_monitor_cron' );
		wp_clear_scheduled_hook( 'gpagespeed_weekly_digest_cron' );

		update_option( GPAGESPEED_OPTION_KEY, Options::defaults(), false );
		Options::flush_cache();

		$redirect = add_query_arg(
			array(
				'page'       => self::MENU_SLUG,
				'tab'        => 'tools',
				'gps_notice' => 'reset',
			),
			admin_url( 'admin.php' )
		);

		wp_safe_redirect( $redirect );
		exit;
	}
}
