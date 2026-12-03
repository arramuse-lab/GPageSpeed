<?php
/**
 * Universal media optimization: Native Lazy Load + LCP protection, Max Image Resize,
 * PHP GD/Imagick Image Compression, and PHP GD/Imagick WebP Generation & Delivery.
 *
 * Zero external shell binary dependencies, compatible with all WordPress hosting environments.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Handles lazy loading, LCP hero protection, resizing, compression, and WebP conversion.
 */
class Media {

	/**
	 * Counter of frontend images processed in the current request for LCP protection.
	 *
	 * @var int
	 */
	private $image_counter = 0;

	/**
	 * Register media optimization hooks.
	 */
	public function register_hooks() {
		// 1. Maximum image width threshold (core WP filter).
		$max_width = (int) Options::get( 'max_image_width', 2560 );
		if ( 2560 !== $max_width ) {
			add_filter(
				'big_image_size_threshold',
				static function () use ( $max_width ) {
					return 0 === $max_width ? false : $max_width;
				}
			);
		}

		// 2. Compression quality for new uploads via WordPress native GD / Imagick editors.
		$level = (int) Options::get( 'image_compression_level', 0 );
		if ( $level > 0 ) {
			add_filter( 'wp_editor_set_quality', array( $this, 'filter_editor_quality' ), 20, 2 );
			add_filter( 'jpeg_quality', array( $this, 'filter_jpeg_quality' ), 20 );
			add_filter( 'wp_generate_attachment_metadata', array( $this, 'on_upload_compress' ), 15, 2 );
		}

		// 3. WebP generation on new uploads + cleanup on attachment delete.
		if ( Options::is_enabled( 'webp_enabled' ) && self::supports_webp() ) {
			add_filter( 'wp_generate_attachment_metadata', array( $this, 'on_upload_generate_webp' ), 20, 2 );
			add_action( 'delete_attachment', array( $this, 'delete_webp_copies' ) );
		}

		// 4. Native Lazy Loading + LCP First-Image protection on frontend views.
		if ( ! is_admin() && ! Plugin::is_builder_request() && Options::is_enabled( 'lazy_load_enabled' ) ) {
			$this->register_lazy_load_hooks();
		}
	}

	/**
	 * Map compression level preset (1..3) to numeric JPEG/WebP quality (85, 75, 60).
	 *
	 * @param int $level Preset level.
	 * @return int
	 */
	public static function level_to_quality( $level ) {
		switch ( (int) $level ) {
			case 1:
				return 85;
			case 2:
				return 75;
			case 3:
				return 60;
			default:
				return 82;
		}
	}

	/**
	 * Filter wp_editor_set_quality for GD and Imagick.
	 *
	 * @param mixed $quality   Default quality.
	 * @param mixed $mime_type Image MIME type.
	 * @return int
	 */
	public function filter_editor_quality( $quality, $mime_type = '' ) {
		if ( 'image/webp' === (string) $mime_type ) {
			return (int) Options::get( 'webp_quality', 80 );
		}

		$level = (int) Options::get( 'image_compression_level', 0 );
		return $level > 0 ? self::level_to_quality( $level ) : (int) $quality;
	}

	/**
	 * Filter legacy jpeg_quality hook.
	 *
	 * @param mixed $quality Default quality.
	 * @return int
	 */
	public function filter_jpeg_quality( $quality ) {
		$level = (int) Options::get( 'image_compression_level', 0 );
		return $level > 0 ? self::level_to_quality( $level ) : (int) $quality;
	}

	/**
	 * Re-save uploaded main image with chosen quality and record optimization meta.
	 *
	 * @param mixed $metadata      Attachment metadata.
	 * @param mixed $attachment_id Attachment ID.
	 * @return mixed
	 */
	public function on_upload_compress( $metadata, $attachment_id ) {
		if ( is_array( $metadata ) && (int) $attachment_id > 0 ) {
			$this->optimize_attachment( (int) $attachment_id, $metadata );
		}
		return $metadata;
	}

	/**
	 * Generate sidecar .webp copies on newly uploaded attachments.
	 *
	 * @param mixed $metadata      Attachment metadata.
	 * @param mixed $attachment_id Attachment ID.
	 * @return mixed
	 */
	public function on_upload_generate_webp( $metadata, $attachment_id ) {
		if ( is_array( $metadata ) && (int) $attachment_id > 0 ) {
			$this->generate_webp_for_attachment( (int) $attachment_id, $metadata );
		}
		return $metadata;
	}

	/**
	 * Check whether PHP GD or Imagick supports encoding WebP images on this server.
	 *
	 * @return bool
	 */
	public static function supports_webp() {
		try {
			if ( extension_loaded( 'imagick' ) && class_exists( '\Imagick' ) && method_exists( '\Imagick', 'queryFormats' ) ) {
				$formats = \Imagick::queryFormats( 'WEBP' );
				if ( is_array( $formats ) && ! empty( $formats ) ) {
					return true;
				}
			}
		} catch ( \Throwable $e ) {
			// Fall through to GD check.
		}

		if ( function_exists( 'imagewebp' ) && function_exists( 'gd_info' ) ) {
			$info = gd_info();
			if ( is_array( $info ) && ! empty( $info['WebP Support'] ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Return human-readable graphics driver name for server diagnostics.
	 *
	 * @return string
	 */
	public static function get_image_driver() {
		$drivers = array();
		if ( extension_loaded( 'imagick' ) && class_exists( '\Imagick' ) ) {
			$drivers[] = 'Imagick';
		}
		if ( extension_loaded( 'gd' ) && function_exists( 'gd_info' ) ) {
			$drivers[] = 'GD';
		}
		return empty( $drivers ) ? __( 'None', 'gpagespeed' ) : implode( ' + ', $drivers );
	}

	/**
	 * Compress an attachment and all its intermediate sizes using WP native Image Editor.
	 *
	 * @param int                       $attachment_id Attachment post ID.
	 * @param array<string, mixed>|null $metadata      Optional metadata array.
	 * @return bool
	 */
	public function optimize_attachment( int $attachment_id, ?array $metadata = null ): bool {
		$level = (int) Options::get( 'image_compression_level', 0 );
		if ( $level <= 0 ) {
			return false;
		}

		$file = get_attached_file( $attachment_id );
		if ( ! is_string( $file ) || ! is_readable( $file ) ) {
			return false;
		}

		$mime = get_post_mime_type( $attachment_id );
		if ( ! in_array( $mime, array( 'image/jpeg', 'image/png', 'image/webp' ), true ) ) {
			return false;
		}

		$quality = self::level_to_quality( $level );
		$files   = array( $file );

		if ( null === $metadata ) {
			$meta = wp_get_attachment_metadata( $attachment_id );
			$metadata = is_array( $meta ) ? $meta : array();
		}

		if ( ! empty( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
			$dir = trailingslashit( dirname( $file ) );
			foreach ( $metadata['sizes'] as $size ) {
				if ( ! empty( $size['file'] ) ) {
					$files[] = $dir . $size['file'];
				}
			}
		}

		foreach ( array_unique( $files ) as $path ) {
			if ( ! is_readable( $path ) || ! wp_is_writable( $path ) ) {
				continue;
			}

			$before = (int) filesize( $path );
			$editor = wp_get_image_editor( $path );
			if ( is_wp_error( $editor ) ) {
				continue;
			}

			$editor->set_quality( $quality );

			// Write to a temporary sibling preserving file extension so WP_Image_Editor picks the right encoder.
			$ext_mime = $mime;
			$ext      = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
			if ( 'png' === $ext ) {
				$ext_mime = 'image/png';
			} elseif ( 'webp' === $ext ) {
				$ext_mime = 'image/webp';
			} elseif ( in_array( $ext, array( 'jpg', 'jpeg' ), true ) ) {
				$ext_mime = 'image/jpeg';
			}

			$tmp   = preg_replace( '/(\.[^.]+)$/', '.gps-tmp$1', $path );
			$tmp   = ( is_string( $tmp ) && $tmp !== $path ) ? $tmp : ( $path . '.gps-tmp.jpg' );
			$saved = $editor->save( $tmp, $ext_mime );
			if ( ! is_wp_error( $saved ) && ! empty( $saved['path'] ) && file_exists( $saved['path'] ) ) {
				$after = (int) filesize( $saved['path'] );
				if ( $after > 0 && $after < $before ) {
					// phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
					@rename( $saved['path'], $path );
				} else {
					// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
					@unlink( $saved['path'] );
				}
			} elseif ( file_exists( $tmp ) ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
				@unlink( $tmp );
			}
		}

		// Mark processed even if original was already optimal so batch optimization advances.
		update_post_meta( $attachment_id, '_gpagespeed_optimized', $level );
		return true;
	}

	/**
	 * Convert a single image file into a sidecar `.webp` file using Imagick or GD.
	 *
	 * @param string $filepath Absolute source image path.
	 * @param int    $quality  WebP quality (40..100).
	 * @return bool True if WebP exists or was created smaller than original.
	 */
	public static function create_webp_file( string $filepath, int $quality = 80 ): bool {
		if ( ! is_readable( $filepath ) ) {
			return false;
		}

		$ext = strtolower( pathinfo( $filepath, PATHINFO_EXTENSION ) );
		if ( ! in_array( $ext, array( 'jpg', 'jpeg', 'png' ), true ) ) {
			return false;
		}

		$dest   = $filepath . '.webp';
		$before = (int) filesize( $filepath );

		// Prefer Imagick when available with WebP encoder.
		try {
			if ( extension_loaded( 'imagick' ) && class_exists( '\Imagick' ) && method_exists( '\Imagick', 'queryFormats' ) && ! empty( \Imagick::queryFormats( 'WEBP' ) ) ) {
				$im = new \Imagick( $filepath );
				$im->setImageFormat( 'webp' );
				$im->setImageCompressionQuality( $quality );
				$im->stripImage();
				$im->writeImage( $dest );
				$im->clear();
				$im->destroy();
			}
		} catch ( \Throwable $e ) {
			// Fall through to GD if Imagick throws.
		}

		// Fallback to PHP GD.
		if ( ! file_exists( $dest ) && function_exists( 'imagewebp' ) ) {
			$img = null;
			if ( 'png' === $ext && function_exists( 'imagecreatefrompng' ) ) {
				$img = @imagecreatefrompng( $filepath );
				if ( $img ) {
					imagepalettetotruecolor( $img );
					imagealphablending( $img, true );
					imagesavealpha( $img, true );
				}
			} elseif ( function_exists( 'imagecreatefromjpeg' ) ) {
				$img = @imagecreatefromjpeg( $filepath );
			}

			if ( $img ) {
				@imagewebp( $img, $dest, $quality );
				imagedestroy( $img );
			}
		}

		if ( ! file_exists( $dest ) ) {
			return false;
		}

		// Discard WebP if larger than original.
		$after = (int) filesize( $dest );
		if ( 0 === $after || ( $before > 0 && $after >= $before ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			@unlink( $dest );
			return false;
		}

		return true;
	}

	/**
	 * Generate WebP copies for an attachment and all its cropped sizes.
	 *
	 * @param int                       $attachment_id Attachment ID.
	 * @param array<string, mixed>|null $metadata      Optional metadata array.
	 * @return int Number of WebP files created.
	 */
	public function generate_webp_for_attachment( $attachment_id, $metadata = null ) {
		if ( ! self::supports_webp() ) {
			return 0;
		}

		$attachment_id = (int) $attachment_id;
		$file          = get_attached_file( $attachment_id );
		if ( ! is_string( $file ) || ! is_readable( $file ) ) {
			return 0;
		}

		$quality = (int) Options::get( 'webp_quality', 80 );
		$files   = array( $file );

		if ( ! is_array( $metadata ) ) {
			$meta     = wp_get_attachment_metadata( $attachment_id );
			$metadata = is_array( $meta ) ? $meta : array();
		}

		if ( ! empty( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
			$dir = trailingslashit( dirname( $file ) );
			foreach ( $metadata['sizes'] as $size ) {
				if ( ! empty( $size['file'] ) ) {
					$files[] = $dir . $size['file'];
				}
			}
		}

		$created = 0;
		foreach ( array_unique( $files ) as $path ) {
			if ( self::create_webp_file( $path, $quality ) ) {
				$created++;
			}
		}

		update_post_meta( $attachment_id, '_gpagespeed_webp_generated', 1 );
		return $created;
	}

	/**
	 * Delete sidecar `.webp` files when an attachment is deleted.
	 *
	 * @param mixed $attachment_id Attachment ID.
	 */
	public function delete_webp_copies( $attachment_id ) {
		$attachment_id = (int) $attachment_id;
		$file          = get_attached_file( $attachment_id );
		if ( ! is_string( $file ) || '' === $file ) {
			return;
		}

		$files = array( $file . '.webp' );
		$meta  = wp_get_attachment_metadata( $attachment_id );
		if ( is_array( $meta ) && ! empty( $meta['sizes'] ) ) {
			$dir = trailingslashit( dirname( $file ) );
			foreach ( $meta['sizes'] as $size ) {
				if ( ! empty( $size['file'] ) ) {
					$files[] = $dir . $size['file'] . '.webp';
				}
			}
		}

		foreach ( array_unique( $files ) as $webp ) {
			if ( file_exists( $webp ) ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
				@unlink( $webp );
			}
		}
	}

	/**
	 * Count Media Library JPEG/PNG attachments and how many are optimized / converted to WebP.
	 *
	 * @return array{total:int,compressed:int,webp:int}
	 */
	public static function get_library_stats(): array {
		global $wpdb;

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$total = (int) $wpdb->get_var(
			"SELECT COUNT(ID) FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_mime_type IN ('image/jpeg','image/png')"
		);

		$compressed = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(DISTINCT post_id) FROM {$wpdb->postmeta} WHERE meta_key = %s",
				'_gpagespeed_optimized'
			)
		);

		$webp = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(DISTINCT post_id) FROM {$wpdb->postmeta} WHERE meta_key = %s",
				'_gpagespeed_webp_generated'
			)
		);
		// phpcs:enable WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching

		return array(
			'total'      => $total,
			'compressed' => min( $compressed, $total ),
			'webp'       => min( $webp, $total ),
		);
	}

	/**
	 * Process a small batch of attachments for compression or WebP generation (called via admin-ajax).
	 *
	 * @param string $mode  'compress' or 'webp'.
	 * @param int    $limit Batch size per tick.
	 * @return array{processed:int,remaining:int,done:bool}
	 */
	public function process_batch( string $mode, int $limit = 5 ): array {
		$meta_key = 'webp' === $mode ? '_gpagespeed_webp_generated' : '_gpagespeed_optimized';

		$query = new \WP_Query(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'post_mime_type' => array( 'image/jpeg', 'image/png' ),
				'posts_per_page' => max( 1, min( 15, $limit ) ),
				'fields'         => 'ids',
				'no_found_rows'  => false,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'meta_query'     => array(
					array(
						'key'     => $meta_key,
						'compare' => 'NOT EXISTS',
					),
				),
			)
		);

		$processed = 0;
		foreach ( $query->posts as $id ) {
			$att_id = (int) $id;
			if ( 'webp' === $mode ) {
				$this->generate_webp_for_attachment( $att_id );
			} else {
				$this->optimize_attachment( $att_id );
			}
			$processed++;
		}

		$remaining = max( 0, (int) $query->found_posts - $processed );

		return array(
			'processed' => $processed,
			'remaining' => $remaining,
			'done'      => 0 === $remaining,
		);
	}

	/**
	 * Rewrite local <img> tags to <picture> with <source type="image/webp"> when sidecar .webp exists.
	 *
	 * Works universally on NGINX, Apache, and LiteSpeed without requiring server config edits.
	 *
	 * @param string $html Rendered HTML document.
	 * @return string
	 */
	public static function rewrite_images_to_picture( $html ) {
		if ( ! is_string( $html ) || false === stripos( $html, '<img' ) ) {
			return is_string( $html ) ? $html : '';
		}

		// Protect existing <picture>, <script>, <noscript>, and <template> blocks so we never double-wrap or corrupt JS/fallback markup.
		$protected = array();
		$idx       = 0;
		$html      = preg_replace_callback(
			'/<(picture|script|noscript|template)\b[^>]*>[\s\S]*?<\/\1>/i',
			static function ( $m ) use ( &$protected, &$idx ) {
				$token               = '<!--GPS_PIC_' . ( $idx++ ) . '-->';
				$protected[ $token ] = $m[0];
				return $token;
			},
			$html
		) ?? $html;

		$html = preg_replace_callback(
			'/<img\b[^>]*src=["\']([^"\']+\.(?:jpe?g|png)(?:\?[^"\']*)?)["\'][^>]*>/i',
			static function ( $m ) {
				$img_tag = $m[0];
				$src_url = html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' );
				$local   = Frontend::url_to_local_path( $src_url );

				if ( false === $local || ! file_exists( $local . '.webp' ) ) {
					return $img_tag;
				}

				$webp_url = preg_replace( '/(\.(?:jpe?g|png))(\?.*)?$/i', '$1.webp$2', $src_url );
				if ( ! is_string( $webp_url ) ) {
					return $img_tag;
				}

				$source = '<source type="image/webp" srcset="' . esc_url( $webp_url ) . '">';
				return '<picture>' . $source . $img_tag . '</picture>';
			},
			$html
		) ?? $html;

		if ( ! empty( $protected ) ) {
			$html = strtr( $html, $protected );
		}

		return $html;
	}

	/**
	 * Register native browser Lazy Loading & LCP First-Image protection hooks.
	 */
	private function register_lazy_load_hooks(): void {
		if ( Options::is_enabled( 'lazy_load_images' ) ) {
			add_filter( 'the_content', array( $this, 'filter_html_media' ), 999 );
		}
		if ( Options::is_enabled( 'lazy_load_thumbnails' ) ) {
			add_filter( 'post_thumbnail_html', array( $this, 'filter_html_media' ), 999 );
		}
		if ( Options::is_enabled( 'lazy_load_gravatars' ) ) {
			add_filter( 'get_avatar', array( $this, 'filter_html_media' ), 999 );
		}
		if ( Options::is_enabled( 'lazy_load_widgets' ) ) {
			add_filter( 'widget_text', array( $this, 'filter_html_media' ), 999 );
			add_filter( 'widget_block_content', array( $this, 'filter_html_media' ), 999 );
		}
		if ( Options::is_enabled( 'lazy_load_woocommerce' ) ) {
			add_filter( 'woocommerce_product_get_image', array( $this, 'filter_html_media' ), 999 );
			add_filter( 'woocommerce_single_product_image_thumbnail_html', array( $this, 'filter_html_media' ), 999 );
		}
	}

	/**
	 * Apply native loading="lazy", decoding="async", and LCP fetchpriority="high" to media HTML.
	 *
	 * @param mixed $html HTML fragment.
	 * @return mixed
	 */
	public function filter_html_media( $html ) {
		if ( ! is_string( $html ) || '' === $html || is_feed() ) {
			return $html;
		}

		$excluded_classes = (array) Options::get( 'lazy_load_exclude_classes', array() );
		$lcp_skip_count   = (int) Options::get( 'lazy_load_lcp_skip', 1 );

		// Process <img> tags.
		if ( false !== stripos( $html, '<img' ) ) {
			$html = preg_replace_callback(
				'/<img\b[^>]*>/i',
				function ( array $m ) use ( $excluded_classes, $lcp_skip_count ): string {
					$tag = $m[0];

					if ( $this->has_excluded_class( $tag, $excluded_classes ) ) {
						return $tag;
					}

					$this->image_counter++;

					// Protect above-the-fold LCP image(s): force eager + high fetchpriority.
					if ( $this->image_counter <= $lcp_skip_count ) {
						$tag = preg_replace( '/\sloading=["\'][^"\']*["\']/i', '', $tag ) ?? $tag;
						$tag = preg_replace( '/\sdecoding=["\'][^"\']*["\']/i', '', $tag ) ?? $tag;
						if ( false === stripos( $tag, 'fetchpriority=' ) ) {
							$tag = preg_replace( '/<img\b/i', '<img fetchpriority="high" loading="eager" decoding="sync"', $tag, 1 ) ?? $tag;
						}
						return $tag;
					}

					if ( false === stripos( $tag, 'loading=' ) ) {
						$tag = preg_replace( '/<img\b/i', '<img loading="lazy"', $tag, 1 ) ?? $tag;
					}
					if ( false === stripos( $tag, 'decoding=' ) ) {
						$tag = preg_replace( '/<img\b/i', '<img decoding="async"', $tag, 1 ) ?? $tag;
					}

					return $tag;
				},
				$html
			) ?? $html;
		}

		// Process <iframe> tags.
		if ( Options::is_enabled( 'lazy_load_iframes' ) && false !== stripos( $html, '<iframe' ) ) {
			$html = preg_replace_callback(
				'/<iframe\b[^>]*>/i',
				function ( array $m ) use ( $excluded_classes ): string {
					$tag = $m[0];
					if ( $this->has_excluded_class( $tag, $excluded_classes ) || false !== stripos( $tag, 'loading=' ) ) {
						return $tag;
					}
					return preg_replace( '/<iframe\b/i', '<iframe loading="lazy"', $tag, 1 ) ?? $tag;
				},
				$html
			) ?? $html;
		}

		// Process <video> tags (set preload="none" to save initial bandwidth).
		if ( Options::is_enabled( 'lazy_load_videos' ) && false !== stripos( $html, '<video' ) ) {
			$html = preg_replace_callback(
				'/<video\b[^>]*>/i',
				function ( array $m ) use ( $excluded_classes ): string {
					$tag = $m[0];
					if ( $this->has_excluded_class( $tag, $excluded_classes ) || false !== stripos( $tag, 'autoplay' ) ) {
						return $tag;
					}
					if ( preg_match( '/\bpreload=["\'][^"\']*["\']/i', $tag ) ) {
						return preg_replace( '/\bpreload=["\'][^"\']*["\']/i', 'preload="none"', $tag, 1 ) ?? $tag;
					}
					return preg_replace( '/<video\b/i', '<video preload="none"', $tag, 1 ) ?? $tag;
				},
				$html
			) ?? $html;
		}

		return $html;
	}

	/**
	 * Check whether an HTML tag contains any excluded CSS class.
	 *
	 * @param string             $tag              HTML tag string.
	 * @param array<int, string> $excluded_classes Excluded class names.
	 * @return bool
	 */
	private function has_excluded_class( string $tag, array $excluded_classes ): bool {
		if ( empty( $excluded_classes ) || ! preg_match( '/\bclass=["\']([^"\']+)["\']/i', $tag, $m ) ) {
			return false;
		}

		$tag_classes = preg_split( '/\s+/', trim( $m[1] ) ) ?: array();
		foreach ( $excluded_classes as $cls ) {
			if ( '' !== $cls && in_array( $cls, $tag_classes, true ) ) {
				return true;
			}
		}

		return false;
	}
}
