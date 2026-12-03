<?php
/**
 * WordPress Heartbeat API frequency and disable controller.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Controls WordPress Heartbeat API separately for Post Editor, Dashboard, and Frontend.
 */
class Heartbeat {

	/**
	 * Register Heartbeat control hooks.
	 */
	public function register_hooks() {
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		if ( false !== strpos( $uri, '/wp-admin/admin-ajax.php' ) ) {
			return;
		}

		add_action( 'admin_enqueue_scripts', array( $this, 'maybe_disable' ), 99 );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_disable' ), 99 );
		add_filter( 'heartbeat_settings', array( $this, 'maybe_modify_interval' ), 99 );
	}

	/**
	 * Determine current request context: post, dashboard, or frontend.
	 *
	 * @return string
	 */
	private function current_location() {
		if ( ! is_admin() ) {
			return 'frontend';
		}

		global $pagenow;
		if ( in_array( $pagenow, array( 'post.php', 'post-new.php' ), true ) ) {
			return 'post';
		}

		return 'dashboard';
	}

	/**
	 * Dequeue heartbeat script when disabled (interval = 0) without breaking wp-auth-check registrations.
	 */
	public function maybe_disable() {
		$location = $this->current_location();
		$interval = (int) Options::get( 'heartbeat_' . $location, 60 );

		if ( 0 === $interval ) {
			wp_dequeue_script( 'heartbeat' );
		}
	}

	/**
	 * Modify Heartbeat polling interval when >= 15 for the current context.
	 *
	 * @param mixed $settings Heartbeat JS settings.
	 * @return mixed
	 */
	public function maybe_modify_interval( $settings ) {
		if ( ! is_array( $settings ) ) {
			return $settings;
		}

		$location = $this->current_location();
		$interval = (int) Options::get( 'heartbeat_' . $location, 60 );

		if ( $interval >= 15 ) {
			$settings['interval'] = $interval;
		}

		return $settings;
	}
}
