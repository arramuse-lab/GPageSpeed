<?php
/**
 * Environment Optimization tab template.
 *
 * @package GPageSpeed
 *
 * @var array<string, mixed> $gpagespeed_opts
 */

defined( 'ABSPATH' ) || exit;

$gpagespeed_htaccess_writable = \GPageSpeed\Htaccess::is_writable();
$gpagespeed_db_counts         = \GPageSpeed\Database::get_counts();
$gpagespeed_last_cleanup      = (string) get_option( 'gpagespeed_last_db_cleanup', '' );

$gpagespeed_intervals = array(
	0   => __( 'Disabled', 'gpagespeed' ),
	15  => __( 'Every 15s (WP Default Post)', 'gpagespeed' ),
	30  => __( 'Every 30s', 'gpagespeed' ),
	60  => __( 'Every 60s (WP Default Admin)', 'gpagespeed' ),
	90  => __( 'Every 90s', 'gpagespeed' ),
	120 => __( 'Every 120s (Recommended Post)', 'gpagespeed' ),
);

$gpagespeed_db_task_labels = array(
	'revisions'          => array(
		'opt'   => 'db_delete_revisions',
		'label' => __( 'Delete Post Revisions', 'gpagespeed' ),
	),
	'auto_drafts'        => array(
		'opt'   => 'db_delete_auto_drafts',
		'label' => __( 'Delete Auto-Drafts', 'gpagespeed' ),
	),
	'trashed_posts'      => array(
		'opt'   => 'db_delete_trashed_posts',
		'label' => __( 'Delete Trashed Posts', 'gpagespeed' ),
	),
	'spam_comments'      => array(
		'opt'   => 'db_delete_spam_comments',
		'label' => __( 'Delete Spam Comments', 'gpagespeed' ),
	),
	'trash_comments'     => array(
		'opt'   => 'db_delete_trash_comments',
		'label' => __( 'Delete Trashed Comments', 'gpagespeed' ),
	),
	'expired_transients' => array(
		'opt'   => 'db_delete_expired_transients',
		'label' => __( 'Delete Expired Transients', 'gpagespeed' ),
	),
	'optimize_tables'    => array(
		'opt'   => 'db_optimize_tables',
		'label' => __( 'Optimize Database Tables', 'gpagespeed' ),
	),
);
?>

<form method="post" action="options.php" class="gps-form">
	<?php settings_fields( 'gpagespeed_settings_group' ); ?>
	<input type="hidden" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[_active_tab]" value="environment">

	<div class="gps-section-header">
		<h2><?php esc_html_e( 'Environment Optimization', 'gpagespeed' ); ?></h2>
		<p class="gps-muted"><?php esc_html_e( 'Server compression headers, WordPress Heartbeat control, database maintenance, and HTTPS rules.', 'gpagespeed' ); ?></p>
	</div>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Server & Compression Rules (.htaccess)', 'gpagespeed' ); ?></h3>
			<?php if ( ! $gpagespeed_htaccess_writable ) : ?>
				<span class="gps-badge gps-badge--warn"><?php esc_html_e( '.htaccess not writable (NGINX or read-only)', 'gpagespeed' ); ?></span>
			<?php endif; ?>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_gzip_compression"><?php esc_html_e( 'GZIP Compression', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Writes mod_deflate rules to compress HTML, CSS, JavaScript, JSON, SVG, and fonts in transit.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_gzip_compression" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[gzip_compression]" value="1" <?php checked( ! empty( $gpagespeed_opts['gzip_compression'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_browser_caching"><?php esc_html_e( 'Browser Caching (Expires, Cache-Control Immutable & ETag)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Sets 1-year expiry, Cache-Control immutable headers, and clean ETag rules for static images, fonts, stylesheets, and scripts.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_browser_caching" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[browser_caching]" value="1" <?php checked( ! empty( $gpagespeed_opts['browser_caching'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_keep_alive"><?php esc_html_e( 'Enable HTTP Keep-Alive', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Adds Connection: keep-alive header in .htaccess so browsers reuse TCP connections across multiple asset requests.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_keep_alive" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[keep_alive]" value="1" <?php checked( ! empty( $gpagespeed_opts['keep_alive'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_enforce_https"><?php esc_html_e( 'Enforce HTTPS Redirect (301)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Adds a 301 HTTP-to-HTTPS redirect rule in .htaccess. Only enable if your SSL certificate is already active.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_enforce_https" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[enforce_https]" value="1" <?php checked( ! empty( $gpagespeed_opts['enforce_https'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_fix_insecure_content"><?php esc_html_e( 'Fix Insecure Content (Mixed Content)', 'gpagespeed' ); ?></label>
				<p><?php esc_html_e( 'Automatically upgrades same-domain http:// image, script, stylesheet, and font URLs to https:// in frontend HTML.', 'gpagespeed' ); ?></p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_fix_insecure_content" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[fix_insecure_content]" value="1" <?php checked( ! empty( $gpagespeed_opts['fix_insecure_content'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-field gps-mt-12">
			<label for="gps_cdn_url"><?php esc_html_e( 'Content Delivery Network (CDN) Origin URL (Optional)', 'gpagespeed' ); ?></label>
			<input type="url" id="gps_cdn_url" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[cdn_url]" value="<?php echo esc_attr( (string) $gpagespeed_opts['cdn_url'] ); ?>" class="gps-input" placeholder="https://cdn.example.com">
			<p class="gps-muted"><?php esc_html_e( 'Rewrites local static asset URLs (wp-content/uploads, themes, plugins) to your pull-zone CDN hostname for faster global delivery.', 'gpagespeed' ); ?></p>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'WordPress Heartbeat Control', 'gpagespeed' ); ?></h3>
		</div>
		<p class="gps-muted gps-mb-16"><?php esc_html_e( 'Reduce admin-ajax.php CPU spikes by lowering or disabling Heartbeat polling per area.', 'gpagespeed' ); ?></p>

		<div class="gps-grid-3">
			<div class="gps-field">
				<label for="gps_heartbeat_post"><?php esc_html_e( 'Post & Page Editor', 'gpagespeed' ); ?></label>
				<select id="gps_heartbeat_post" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[heartbeat_post]" class="gps-select">
					<?php foreach ( $gpagespeed_intervals as $gpagespeed_sec => $gpagespeed_label ) : ?>
						<option value="<?php echo esc_attr( (string) $gpagespeed_sec ); ?>" <?php selected( (int) $gpagespeed_opts['heartbeat_post'], $gpagespeed_sec ); ?>>
							<?php echo esc_html( $gpagespeed_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="gps-field">
				<label for="gps_heartbeat_dashboard"><?php esc_html_e( 'WordPress Dashboard', 'gpagespeed' ); ?></label>
				<select id="gps_heartbeat_dashboard" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[heartbeat_dashboard]" class="gps-select">
					<?php foreach ( $gpagespeed_intervals as $gpagespeed_sec => $gpagespeed_label ) : ?>
						<option value="<?php echo esc_attr( (string) $gpagespeed_sec ); ?>" <?php selected( (int) $gpagespeed_opts['heartbeat_dashboard'], $gpagespeed_sec ); ?>>
							<?php echo esc_html( $gpagespeed_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="gps-field">
				<label for="gps_heartbeat_frontend"><?php esc_html_e( 'Frontend Visitors', 'gpagespeed' ); ?></label>
				<select id="gps_heartbeat_frontend" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[heartbeat_frontend]" class="gps-select">
					<?php foreach ( $gpagespeed_intervals as $gpagespeed_sec => $gpagespeed_label ) : ?>
						<option value="<?php echo esc_attr( (string) $gpagespeed_sec ); ?>" <?php selected( (int) $gpagespeed_opts['heartbeat_frontend'], $gpagespeed_sec ); ?>>
							<?php echo esc_html( $gpagespeed_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
	</article>

	<article class="gps-card">
		<div class="gps-card-head">
			<h3><?php esc_html_e( 'Database Maintenance', 'gpagespeed' ); ?></h3>
			<button type="button" class="gps-btn gps-btn-secondary" id="gps-run-db-cleanup">
				<?php esc_html_e( 'Run Selected Cleanup Now', 'gpagespeed' ); ?>
			</button>
		</div>

		<div class="gps-toggle-row">
			<div class="gps-toggle-info">
				<label for="gps_db_schedule_enabled"><?php esc_html_e( 'Scheduled Weekly Maintenance', 'gpagespeed' ); ?></label>
				<p>
					<?php esc_html_e( 'Automatically runs the checked cleanup tasks once a week via WP-Cron.', 'gpagespeed' ); ?>
					<?php if ( '' !== $gpagespeed_last_cleanup ) : ?>
						<span class="gps-last-run" id="gps-db-last-run">
							<?php
							/* translators: %s: timestamp */
							printf( esc_html__( 'Last run: %s', 'gpagespeed' ), esc_html( $gpagespeed_last_cleanup ) );
							?>
						</span>
					<?php else : ?>
						<span class="gps-last-run" id="gps-db-last-run"></span>
					<?php endif; ?>
				</p>
			</div>
			<label class="gps-switch">
				<input type="checkbox" id="gps_db_schedule_enabled" name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[db_schedule_enabled]" value="1" <?php checked( ! empty( $gpagespeed_opts['db_schedule_enabled'] ) ); ?>>
				<span class="gps-switch-track"></span>
			</label>
		</div>

		<div class="gps-checklist">
			<?php foreach ( $gpagespeed_db_task_labels as $gpagespeed_task_key => $gpagespeed_meta ) : ?>
				<label class="gps-check-item">
					<input
						type="checkbox"
						class="gps-db-task-checkbox"
						data-task="<?php echo esc_attr( $gpagespeed_task_key ); ?>"
						name="<?php echo esc_attr( GPAGESPEED_OPTION_KEY ); ?>[<?php echo esc_attr( $gpagespeed_meta['opt'] ); ?>]"
						value="1"
						<?php checked( ! empty( $gpagespeed_opts[ $gpagespeed_meta['opt'] ] ) ); ?>
					>
					<span><?php echo esc_html( $gpagespeed_meta['label'] ); ?></span>
					<span class="gps-count-pill" data-db-count="<?php echo esc_attr( $gpagespeed_task_key ); ?>">
						<?php echo esc_html( (string) ( $gpagespeed_db_counts[ $gpagespeed_task_key ] ?? 0 ) ); ?>
					</span>
				</label>
			<?php endforeach; ?>
		</div>
	</article>

	<div class="gps-form-footer">
		<button type="submit" class="gps-btn gps-btn-primary">
			<?php esc_html_e( 'Save Environment Settings', 'gpagespeed' ); ?>
		</button>
	</div>
</form>
