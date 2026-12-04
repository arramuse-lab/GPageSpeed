<?php
/**
 * Lightweight XML Sitemap Generator for GPageSpeed.
 *
 * Serves /sitemap.xml (Sitemap Index), paginated post-type & taxonomy sub-sitemaps,
 * optional image sitemap tags (xmlns:image), clean styled XSL (/sitemap-style.xsl),
 * and automatic robots.txt Sitemap directive, compatible with all permalink structures.
 *
 * @package GPageSpeed
 */

namespace GPageSpeed;

defined( 'ABSPATH' ) || exit;

/**
 * Dynamic XML Sitemap Index, sub-sitemaps, and XSL stylesheet generator.
 */
class Sitemap {

	/**
	 * Register XML sitemap hooks when enabled.
	 */
	public function register_hooks() {
		if ( ! Options::is_enabled( 'sitemap_enabled' ) ) {
			return;
		}

		// Yield to dedicated WordPress core sitemap only when disabled; disable duplicate WP core sitemap when ours is active.
		add_filter( 'wp_sitemaps_enabled', '__return_false', 20 );

		// Intercept sitemap & XSL requests early on parse_request (permalink-agnostic).
		add_action( 'parse_request', array( $this, 'handle_request' ), 1 );

		// Inject Sitemap directive into dynamic WordPress robots.txt after other SEO plugins.
		if ( Options::is_enabled( 'sitemap_add_to_robots' ) ) {
			add_filter( 'robots_txt', array( $this, 'append_to_robots_txt' ), 99999, 2 );
		}
	}

	/**
	 * Return public Sitemap Index URL.
	 *
	 * @return string
	 */
	public static function get_index_url() {
		return home_url( '/sitemap.xml' );
	}

	/**
	 * Return XSL stylesheet URL.
	 *
	 * @return string
	 */
	public static function get_xsl_url() {
		return home_url( '/sitemap-style.xsl' );
	}

	/**
	 * Append Sitemap directive to dynamic robots.txt output without duplicating existing entries.
	 *
	 * @param mixed $output Robots.txt content.
	 * @param mixed $public Site visibility flag.
	 * @return string
	 */
	public function append_to_robots_txt( $output, $public = true ) {
		$output = (string) $output;
		if ( empty( $public ) ) {
			return $output;
		}

		$line = 'Sitemap: ' . esc_url_raw( self::get_index_url() );
		if ( false === stripos( $output, $line ) ) {
			$output = rtrim( $output ) . "\n\n" . $line . "\n";
		}

		// Deduplicate exact duplicate Sitemap directives if another plugin appended the same URL.
		$seen  = array();
		$lines = preg_split( "/\r\n|\n|\r/", $output );
		if ( is_array( $lines ) ) {
			$clean = array();
			foreach ( $lines as $row ) {
				$trimmed = trim( $row );
				if ( 0 === stripos( $trimmed, 'Sitemap:' ) ) {
					$key = strtolower( preg_replace( '/\s+/', ' ', $trimmed ) ?? $trimmed );
					if ( isset( $seen[ $key ] ) ) {
						continue;
					}
					$seen[ $key ] = true;
				}
				$clean[] = $row;
			}
			$output = implode( "\n", $clean );
		}

		return $output;
	}

	/**
	 * Intercept /sitemap.xml, /<type>-sitemap[N].xml, /wp-sitemap.xml, and /sitemap-style.xsl.
	 *
	 * @param mixed $wp WP environment instance.
	 */
	public function handle_request( $wp = null ) {
		$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		if ( '' === $request_uri ) {
			return;
		}

		$req_path  = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
		$base_path = rtrim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );

		if ( '' !== $base_path && 0 === strpos( $req_path, $base_path ) ) {
			$req_path = substr( $req_path, strlen( $base_path ) );
		}

		$slug = ltrim( $req_path, '/' );

		// Redirect legacy core /wp-sitemap.xml to /sitemap.xml.
		if ( 'wp-sitemap.xml' === $slug ) {
			wp_safe_redirect( self::get_index_url(), 301 );
			exit;
		}

		// Styled XSL stylesheet for browser viewing.
		if ( 'sitemap-style.xsl' === $slug ) {
			self::disable_page_cache_for_xml();
			$this->render_xsl();
			exit;
		}

		// Main Sitemap Index.
		if ( 'sitemap.xml' === $slug || 'sitemap_index.xml' === $slug ) {
			self::disable_page_cache_for_xml();
			$this->render_index();
			exit;
		}

		// Sub-sitemap: e.g. post-sitemap.xml, post-sitemap2.xml, category-sitemap.xml, author-sitemap.xml.
		if ( preg_match( '/^([a-z0-9_\-]+)-sitemap([0-9]*)\.xml$/i', $slug, $matches ) ) {
			$target = sanitize_key( $matches[1] );
			$page   = '' !== $matches[2] ? max( 1, (int) $matches[2] ) : 1;

			self::disable_page_cache_for_xml();
			if ( $this->render_sub_sitemap( $target, $page ) ) {
				exit;
			}
		}
	}

	/**
	 * Signal page caching plugins not to append HTML comments or cache XML sitemaps as HTML.
	 */
	private static function disable_page_cache_for_xml() {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Standard WordPress caching plugin constant.
			define( 'DONOTCACHEPAGE', true );
		}
		if ( ! defined( 'DONOTMINIFY' ) ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Standard WordPress caching plugin constant.
			define( 'DONOTMINIFY', true );
		}
	}

	/**
	 * Build summary inventory of all active sub-sitemaps (used by both Index and Admin UI).
	 *
	 * @return array<int, array{loc:string,lastmod:string,type:string,count:int}>
	 */
	public static function get_index_entries() {
		$entries  = array();
		$per_page = max( 100, (int) Options::get( 'sitemap_links_per_index', 1000 ) );

		// 1. Enabled Post Types.
		$post_types = (array) Options::get( 'sitemap_post_types', array( 'post', 'page' ) );
		foreach ( $post_types as $pt ) {
			if ( ! post_type_exists( $pt ) ) {
				continue;
			}

			$count = self::count_public_posts( $pt );
			if ( 'page' === $pt && 0 === $count ) {
				$count = 1; // Always include site homepage in page-sitemap.xml.
			}
			if ( $count <= 0 ) {
				continue;
			}

			$pages   = (int) ceil( $count / $per_page );
			$lastmod = self::get_latest_post_modified( $pt );

			for ( $p = 1; $p <= $pages; $p++ ) {
				$suffix    = $p > 1 ? (string) $p : '';
				$entries[] = array(
					'loc'     => home_url( '/' . $pt . '-sitemap' . $suffix . '.xml' ),
					'lastmod' => $lastmod,
					'type'    => $pt,
					'count'   => min( $per_page, $count - ( ( $p - 1 ) * $per_page ) ),
				);
			}
		}

		// 2. Enabled Taxonomies.
		$taxonomies = (array) Options::get( 'sitemap_taxonomies', array( 'category', 'post_tag' ) );
		foreach ( $taxonomies as $tax ) {
			if ( ! taxonomy_exists( $tax ) ) {
				continue;
			}

			$raw_count = wp_count_terms(
				array(
					'taxonomy'   => $tax,
					'hide_empty' => true,
				)
			);

			if ( is_wp_error( $raw_count ) ) {
				continue;
			}

			$terms_count = (int) $raw_count;
			if ( $terms_count <= 0 ) {
				continue;
			}

			$pages = (int) ceil( $terms_count / $per_page );
			for ( $p = 1; $p <= $pages; $p++ ) {
				$suffix    = $p > 1 ? (string) $p : '';
				$entries[] = array(
					'loc'     => home_url( '/' . $tax . '-sitemap' . $suffix . '.xml' ),
					'lastmod' => gmdate( 'c' ),
					'type'    => $tax,
					'count'   => min( $per_page, $terms_count - ( ( $p - 1 ) * $per_page ) ),
				);
			}
		}

		// 3. Optional Author Archives sitemap.
		if ( Options::is_enabled( 'sitemap_include_authors' ) ) {
			$authors = get_users(
				array(
					'has_published_posts' => true,
					'fields'              => 'ID',
				)
			);
			if ( ! empty( $authors ) ) {
				$entries[] = array(
					'loc'     => home_url( '/author-sitemap.xml' ),
					'lastmod' => gmdate( 'c' ),
					'type'    => 'author',
					'count'   => count( $authors ),
				);
			}
		}

		return $entries;
	}

	/**
	 * Output the main XML Sitemap Index (/sitemap.xml).
	 */
	private function render_index() {
		$entries = self::get_index_entries();

		status_header( 200 );
		header( 'Content-Type: application/xml; charset=utf-8' );
		header( 'X-Robots-Tag: noindex, follow', true );

		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		echo '<?xml-stylesheet type="text/xsl" href="' . esc_url( self::get_xsl_url() ) . '"?>' . "\n";
		echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

		foreach ( $entries as $entry ) {
			echo "\t<sitemap>\n";
			echo "\t\t<loc>" . esc_url( $entry['loc'] ) . "</loc>\n";
			if ( ! empty( $entry['lastmod'] ) ) {
				echo "\t\t<lastmod>" . esc_html( $entry['lastmod'] ) . "</lastmod>\n";
			}
			echo "\t</sitemap>\n";
		}

		echo '</sitemapindex>';
	}

	/**
	 * Output a post-type, taxonomy, or author sub-sitemap XML.
	 *
	 * @param string $target Post type, taxonomy slug, or 'author'.
	 * @param int    $page   1-indexed page number.
	 * @return bool True if matched and rendered, false to fall through to WordPress 404.
	 */
	private function render_sub_sitemap( $target, $page ) {
		$per_page       = max( 100, (int) Options::get( 'sitemap_links_per_index', 1000 ) );
		$offset         = ( $page - 1 ) * $per_page;
		$include_images = Options::is_enabled( 'sitemap_include_images' );
		$urls           = array();

		$post_types = (array) Options::get( 'sitemap_post_types', array( 'post', 'page' ) );
		$taxonomies = (array) Options::get( 'sitemap_taxonomies', array( 'category', 'post_tag' ) );

		if ( in_array( $target, $post_types, true ) && post_type_exists( $target ) ) {
			$excluded_map = array_flip( self::get_excluded_post_ids() );
			$query        = new \WP_Query(
				array(
					'post_type'              => $target,
					'post_status'            => 'publish',
					'posts_per_page'         => $per_page,
					'offset'                 => $offset,
					'orderby'                => 'modified',
					'order'                  => 'DESC',
					'has_password'           => false,
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
				)
			);

			if ( 'page' === $target && 1 === $page ) {
				$front_id      = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
				$front_lastmod = $front_id > 0 ? ( get_post_modified_time( 'c', true, $front_id ) ?: gmdate( 'c' ) ) : self::get_latest_post_modified( 'post' );
				$urls[]        = array(
					'loc'     => trailingslashit( home_url( '/' ) ),
					'lastmod' => $front_lastmod,
					'images'  => array(),
				);
			}

			$seen_home = trailingslashit( home_url( '/' ) );
			foreach ( $query->posts as $post ) {
				if ( ! ( $post instanceof \WP_Post ) || isset( $excluded_map[ (int) $post->ID ] ) ) {
					continue;
				}
				$loc = get_permalink( $post->ID );
				if ( ! is_string( $loc ) || '' === $loc || ( 'page' === $target && trailingslashit( $loc ) === $seen_home ) ) {
					continue;
				}

				$images = $include_images ? self::extract_post_images( $post ) : array();
				$urls[] = array(
					'loc'     => $loc,
					'lastmod' => get_post_modified_time( 'c', true, $post ) ?: gmdate( 'c' ),
					'images'  => $images,
				);
			}
		} elseif ( in_array( $target, $taxonomies, true ) && taxonomy_exists( $target ) ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $target,
					'hide_empty' => true,
					'number'     => $per_page,
					'offset'     => $offset,
				)
			);

			if ( is_array( $terms ) ) {
				foreach ( $terms as $term ) {
					$link = get_term_link( $term );
					if ( is_string( $link ) && '' !== $link ) {
						$urls[] = array(
							'loc'     => $link,
							'lastmod' => '',
							'images'  => array(),
						);
					}
				}
			}
		} elseif ( 'author' === $target && Options::is_enabled( 'sitemap_include_authors' ) ) {
			$authors = get_users(
				array(
					'has_published_posts' => true,
					'number'              => $per_page,
					'offset'              => $offset,
					'fields'              => 'ID',
				)
			);

			foreach ( $authors as $uid ) {
				$urls[] = array(
					'loc'     => get_author_posts_url( (int) $uid ),
					'lastmod' => '',
					'images'  => array(),
				);
			}
		} else {
			return false;
		}

		status_header( 200 );
		header( 'Content-Type: application/xml; charset=utf-8' );
		header( 'X-Robots-Tag: noindex, follow', true );

		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		echo '<?xml-stylesheet type="text/xsl" href="' . esc_url( self::get_xsl_url() ) . '"?>' . "\n";
		echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
		if ( $include_images ) {
			echo ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"';
		}
		echo ">\n";

		foreach ( $urls as $item ) {
			echo "\t<url>\n";
			echo "\t\t<loc>" . esc_url( $item['loc'] ) . "</loc>\n";
			if ( ! empty( $item['lastmod'] ) ) {
				echo "\t\t<lastmod>" . esc_html( $item['lastmod'] ) . "</lastmod>\n";
			}
			foreach ( $item['images'] as $img_url ) {
				echo "\t\t<image:image><image:loc>" . esc_url( $img_url ) . "</image:loc></image:image>\n";
			}
			echo "\t</url>\n";
		}

		echo '</urlset>';
		return true;
	}

	/**
	 * Output clean browser-readable XSL stylesheet for XML Sitemaps.
	 */
	private function render_xsl() {
		status_header( 200 );
		header( 'Content-Type: application/xsl+xml; charset=utf-8' );
		header( 'X-Robots-Tag: noindex, follow', true );

		$site_name = html_entity_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' );
		$index_url = self::get_index_url();

		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		?>
<xsl:stylesheet version="1.0"
	xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
	xmlns:sitemap="http://www.sitemaps.org/schemas/sitemap/0.9"
	xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
<xsl:output method="html" version="1.0" encoding="UTF-8" indent="yes"/>
<xsl:template match="/">
<html lang="en">
<head>
	<title><?php echo esc_html( $site_name ); ?> - XML Sitemap</title>
	<style>
		body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#f6f8fb;color:#0f172a;margin:0;padding:32px 16px;}
		.wrap{max-width:960px;margin:0 auto;}
		.head{background:#fff;border:1px solid #e2e8f0;border-left:4px solid #0052cc;border-radius:10px;padding:20px 24px;margin-bottom:20px;}
		.head h1{margin:0 0 6px;font-size:20px;color:#0b1a4a;}
		.head p{margin:0;font-size:13px;color:#475569;}
		.head a{color:#0052cc;text-decoration:none;font-weight:600;}
		table{width:100%;border-collapse:collapse;background:#fff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;font-size:13px;}
		th{text-align:left;background:#f1f5f9;color:#475569;font-size:11.5px;text-transform:uppercase;letter-spacing:.04em;padding:11px 14px;border-bottom:1px solid #e2e8f0;}
		td{padding:10px 14px;border-bottom:1px solid #e2e8f0;word-break:break-all;}
		tr:last-child td{border-bottom:0;}
		tr:hover td{background:#f8fafc;}
		td a{color:#0052cc;text-decoration:none;}
		td a:hover{text-decoration:underline;}
	</style>
</head>
<body>
<div class="wrap">
	<div class="head">
		<h1><?php echo esc_html( $site_name ); ?> - XML Sitemap</h1>
		<p>Generated cleanly for search engines. <a href="<?php echo esc_url( $index_url ); ?>">Sitemap Index</a></p>
	</div>
	<xsl:if test="count(sitemap:sitemapindex/sitemap:sitemap) &gt; 0">
		<table>
			<thead><tr><th>Sitemap</th><th>Last Modified</th></tr></thead>
			<tbody>
			<xsl:for-each select="sitemap:sitemapindex/sitemap:sitemap">
				<tr>
					<td><a href="{sitemap:loc}"><xsl:value-of select="sitemap:loc"/></a></td>
					<td><xsl:value-of select="sitemap:lastmod"/></td>
				</tr>
			</xsl:for-each>
			</tbody>
		</table>
	</xsl:if>
	<xsl:if test="count(sitemap:urlset/sitemap:url) &gt; 0">
		<table>
			<thead><tr><th>URL</th><th>Images</th><th>Last Modified</th></tr></thead>
			<tbody>
			<xsl:for-each select="sitemap:urlset/sitemap:url">
				<tr>
					<td><a href="{sitemap:loc}"><xsl:value-of select="sitemap:loc"/></a></td>
					<td><xsl:value-of select="count(image:image)"/></td>
					<td><xsl:value-of select="sitemap:lastmod"/></td>
				</tr>
			</xsl:for-each>
			</tbody>
		</table>
	</xsl:if>
</div>
</body>
</html>
</xsl:template>
</xsl:stylesheet>
		<?php
	}

	/**
	 * Combine manually excluded Post IDs and posts flagged noindex in GPageSpeed SEO metabox.
	 *
	 * @return array<int, int>
	 */
	private static function get_excluded_post_ids() {
		global $wpdb;

		$manual = array_map( 'intval', (array) Options::get( 'sitemap_exclude_post_ids', array() ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$noindex_ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value = %s",
				'_gpagespeed_seo_noindex',
				'1'
			)
		);

		$noindex_ids = is_array( $noindex_ids ) ? array_map( 'intval', $noindex_ids ) : array();
		return array_values( array_unique( array_filter( array_merge( $manual, $noindex_ids ) ) ) );
	}

	/**
	 * Count published indexable posts for a post type.
	 *
	 * @param string $post_type Post type slug.
	 * @return int
	 */
	private static function count_public_posts( $post_type ) {
		$query = new \WP_Query(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'has_password'   => false,
				'no_found_rows'  => false,
			)
		);

		return (int) $query->found_posts;
	}

	/**
	 * Return ISO-8601 last modified timestamp for the newest post of a post type.
	 *
	 * @param string $post_type Post type slug.
	 * @return string
	 */
	private static function get_latest_post_modified( $post_type ) {
		$latest = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'modified',
				'order'          => 'DESC',
			)
		);

		if ( ! empty( $latest[0] ) && $latest[0] instanceof \WP_Post ) {
			return get_post_modified_time( 'c', true, $latest[0] ) ?: gmdate( 'c' );
		}

		return gmdate( 'c' );
	}

	/**
	 * Extract unique featured and inline image URLs from a post for XML Image Sitemaps.
	 *
	 * @param \WP_Post $post Post object.
	 * @return array<int, string>
	 */
	private static function extract_post_images( $post ) {
		$images = array();

		if ( has_post_thumbnail( $post->ID ) ) {
			$thumb = get_the_post_thumbnail_url( $post->ID, 'full' );
			if ( is_string( $thumb ) && '' !== $thumb ) {
				$images[] = $thumb;
			}
		}

		if ( ! empty( $post->post_content ) && preg_match_all( '/<img\b[^>]*src=["\']([^"\']+)["\'][^>]*>/i', (string) $post->post_content, $m ) ) {
			foreach ( $m[1] as $src ) {
				$url = esc_url_raw( html_entity_decode( $src, ENT_QUOTES, 'UTF-8' ) );
				if ( '' !== $url ) {
					$images[] = $url;
				}
			}
		}

		return array_slice( array_values( array_unique( $images ) ), 0, 20 );
	}
}
