<?php
/**
 * Manages generated minified/combined CSS & JS asset files on disk.
 *
 * Strictly handles static optimized CSS/JS files (NOT HTML page caching).
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Disk storage manager for wp-content/uploads/gpagespeed-assets/.
 */
class Assets_Store {

	/**
	 * Maximum directory size in bytes before automatic cleanup (250 MB).
	 */
	const MAX_DIR_SIZE_BYTES = 262144000;

	/**
	 * Get absolute directory path for generated assets (with trailing slash).
	 *
	 * @return string
	 */
	public static function dir() {
		$upload = wp_upload_dir();
		if ( ! is_array( $upload ) || ! empty( $upload['error'] ) || empty( $upload['basedir'] ) ) {
			return trailingslashit( WP_CONTENT_DIR ) . 'uploads/gpagespeed-assets/';
		}

		return trailingslashit( (string) $upload['basedir'] ) . 'gpagespeed-assets/';
	}

	/**
	 * Get public URL for generated assets (with trailing slash).
	 *
	 * @return string
	 */
	public static function url() {
		$upload  = wp_upload_dir();
		$baseurl = ( is_array( $upload ) && ! empty( $upload['baseurl'] ) )
			? (string) $upload['baseurl']
			: content_url( 'uploads' );

		if ( is_ssl() && 0 === strpos( $baseurl, 'http://' ) ) {
			$baseurl = 'https://' . substr( $baseurl, 7 );
		}

		return trailingslashit( $baseurl ) . 'gpagespeed-assets/';
	}

	/**
	 * Ensure the asset directory exists and is writable.
	 *
	 * @return bool
	 */
	public static function ensure_dir() {
		$dir = self::dir();

		if ( ! is_dir( $dir ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return false;
			}
		}

		$index = $dir . 'index.php';
		if ( ! file_exists( $index ) && wp_is_writable( $dir ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			@file_put_contents( $index, "<?php\n// Silence is golden.\n" );
		}

		return is_dir( $dir ) && wp_is_writable( $dir );
	}

	/**
	 * Write an optimized CSS or JS asset if not already present.
	 *
	 * @param string $filename Clean basename (e.g. min-abc123.css).
	 * @param string $content  Asset file contents.
	 * @return string|false Public URL on success, false on failure.
	 */
	public static function put( $filename, $content ) {
		if ( ! self::ensure_dir() ) {
			return false;
		}

		$safe_name = sanitize_file_name( (string) $filename );
		$path      = self::dir() . $safe_name;

		if ( ! file_exists( $path ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			$written = @file_put_contents( $path, (string) $content, LOCK_EX );
			if ( false === $written ) {
				return false;
			}
		}

		return self::url() . $safe_name;
	}

	/**
	 * Check if a generated asset file already exists and return its URL.
	 *
	 * @param string $filename Clean basename.
	 * @return string|false
	 */
	public static function get_url_if_exists( $filename ) {
		$safe_name = sanitize_file_name( (string) $filename );
		$path      = self::dir() . $safe_name;

		if ( is_readable( $path ) && (int) @filesize( $path ) > 0 ) {
			return self::url() . $safe_name;
		}

		return false;
	}

	/**
	 * Compute directory stats (file count and total bytes) using portable scandir().
	 *
	 * @return array{files:int,bytes:int,formatted:string}
	 */
	public static function stats() {
		$dir   = self::dir();
		$files = 0;
		$bytes = 0;

		if ( is_dir( $dir ) && is_readable( $dir ) ) {
			$items = @scandir( $dir );
			if ( is_array( $items ) ) {
				foreach ( $items as $item ) {
					if ( '.' === $item || '..' === $item ) {
						continue;
					}
					$ext = strtolower( pathinfo( $item, PATHINFO_EXTENSION ) );
					if ( 'css' !== $ext && 'js' !== $ext ) {
						continue;
					}
					$full = $dir . $item;
					if ( is_file( $full ) ) {
						$files++;
						$size = @filesize( $full );
						if ( false !== $size ) {
							$bytes += (int) $size;
						}
					}
				}
			}
		}

		$formatted = function_exists( 'size_format' ) ? size_format( $bytes, 2 ) : false;
		if ( ! is_string( $formatted ) || '' === $formatted ) {
			$formatted = '0 B';
		}

		return array(
			'files'     => $files,
			'bytes'     => $bytes,
			'formatted' => $formatted,
		);
	}

	/**
	 * Delete all generated CSS/JS asset files.
	 *
	 * @param bool $remove_dir Whether to also remove the directory itself (uninstall).
	 * @return int Number of deleted files.
	 */
	public static function purge_all( $remove_dir = false ) {
		$dir     = self::dir();
		$deleted = 0;

		if ( ! is_dir( $dir ) || ! is_readable( $dir ) ) {
			return 0;
		}

		$items = @scandir( $dir );
		if ( is_array( $items ) ) {
			foreach ( $items as $item ) {
				if ( '.' === $item || '..' === $item ) {
					continue;
				}

				if ( ! $remove_dir && 'index.php' === $item ) {
					continue;
				}

				$full = $dir . $item;
				if ( is_file( $full ) && @unlink( $full ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
					$deleted++;
				}
			}
		}

		if ( $remove_dir ) {
			@rmdir( $dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
		}

		return $deleted;
	}

	/**
	 * Daily garbage collector to prevent unbounded disk growth.
	 */
	public static function maybe_garbage_collect() {
		$stats = self::stats();
		if ( $stats['bytes'] > self::MAX_DIR_SIZE_BYTES ) {
			self::purge_all( false );
		}
	}
}
