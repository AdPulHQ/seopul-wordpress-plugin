<?php

defined( 'ABSPATH' ) || exit;

$domain_key = isset( $settings['domain_key'] ) ? trim( (string) $settings['domain_key'] ) : '';
$has_domain_key = '' !== $domain_key;

$textlinks_configured = ! empty( $settings['placements'] ) && is_array( $settings['placements'] ) && in_array( true, $settings['placements'], true );
$guestposts_configured = ! empty( $settings['guestpost_prefix'] );

$stats = array(
	'domain_connected' => $has_domain_key,
	'textlinks_configured' => $textlinks_configured,
	'guestposts_configured' => $guestposts_configured,
	'cache_enabled' => empty( $settings['disable_cache'] ),
	'webhook_configured' => ! empty( Seopul_Webhook::get_token() ),
);

?>
<div id="seopul-tab-dashboard" class="seopul-tab-panel is-active" role="tabpanel">
	<div class="seopul-dashboard-header">
		<h2 style="margin: 0 0 8px; font-size: 24px; font-weight: 600; color: #1d2327;">
			<?php esc_html_e( 'Welcome to SEOPul', 'seopul' ); ?>
		</h2>
		<p style="margin: 0 0 20px; font-size: 14px; color: #646970;">
			<?php esc_html_e( 'Monitor your integration status and quickly access key settings.', 'seopul' ); ?>
		</p>
	</div>

	<div class="seopul-dashboard-grid" id="seopul-dashboard-stats">
		<!-- Domain Connection Card -->
		<div class="seopul-status-card <?php echo $has_domain_key ? 'is-connected' : 'is-warning'; ?>">
			<div class="seopul-status-card-header">
				<div class="seopul-status-card-icon">
					<span class="dashicons dashicons-admin-network"></span>
				</div>
				<h3 class="seopul-status-card-title">
					<?php esc_html_e( 'Domain Connection', 'seopul' ); ?>
				</h3>
			</div>
			<div class="seopul-status-card-value">
				<?php if ( $has_domain_key ) : ?>
					<span class="seopul-dashboard-connected-text"><?php esc_html_e( 'Connected', 'seopul' ); ?></span>
				<?php else : ?>
					<span class="seopul-dashboard-not-connected-text"><?php esc_html_e( 'Not Connected', 'seopul' ); ?></span>
				<?php endif; ?>
			</div>
			<p class="seopul-status-card-description">
				<?php
				if ( $has_domain_key ) {
					esc_html_e( 'Your domain is linked to SEOPul', 'seopul' );
				} else {
					esc_html_e( 'Add your domain key to get started', 'seopul' );
				}
				?>
			</p>
			<div class="seopul-status-card-actions">
				<a href="#seopul-tab-general" class="button button-small seopul-next-step-tab">
					<?php esc_html_e( 'Configure', 'seopul' ); ?>
				</a>
			</div>
		</div>

		<!-- Textlinks Card -->
		<div class="seopul-status-card <?php echo $textlinks_configured ? 'is-connected' : 'is-warning'; ?>" id="seopul-card-textlinks">
			<div class="seopul-status-card-header">
				<div class="seopul-status-card-icon">
					<span class="dashicons dashicons-admin-links"></span>
				</div>
				<h3 class="seopul-status-card-title">
					<?php esc_html_e( 'Textlinks', 'seopul' ); ?>
				</h3>
			</div>
			<div class="seopul-status-card-value">
				<?php if ( $textlinks_configured ) : ?>
					<span class="seopul-dashboard-connected-text"><?php esc_html_e( 'Configured', 'seopul' ); ?></span>
				<?php else : ?>
					<span class="seopul-dashboard-not-connected-text"><?php esc_html_e( 'Not Set', 'seopul' ); ?></span>
				<?php endif; ?>
			</div>
			<p class="seopul-status-card-description">
				<?php
				if ( $textlinks_configured ) {
					esc_html_e( 'Textlink placements are active', 'seopul' );
				} else {
					esc_html_e( 'Configure textlink placements', 'seopul' );
				}
				?>
			</p>
			<div class="seopul-status-card-actions">
				<a href="#seopul-tab-placement" class="button button-small seopul-next-step-tab">
					<?php esc_html_e( 'Configure', 'seopul' ); ?>
				</a>
			</div>
		</div>

		<!-- Guest Posts Card -->
		<div class="seopul-status-card <?php echo $guestposts_configured ? 'is-connected' : 'is-warning'; ?>" id="seopul-card-guestposts">
			<div class="seopul-status-card-header">
				<div class="seopul-status-card-icon">
					<span class="dashicons dashicons-welcome-write-blog"></span>
				</div>
				<h3 class="seopul-status-card-title">
					<?php esc_html_e( 'Auto Guest Post', 'seopul' ); ?>
				</h3>
			</div>
			<div class="seopul-status-card-value">
				<?php if ( $guestposts_configured ) : ?>
					<span class="seopul-dashboard-connected-text"><?php esc_html_e( 'Configured', 'seopul' ); ?></span>
				<?php else : ?>
					<span class="seopul-dashboard-not-connected-text"><?php esc_html_e( 'Not Set', 'seopul' ); ?></span>
				<?php endif; ?>
			</div>
			<p class="seopul-status-card-description">
				<?php
				if ( $guestposts_configured ) {
					esc_html_e( 'Auto guest post is enabled', 'seopul' );
				} else {
					esc_html_e( 'Set up auto guest post URL prefix', 'seopul' );
				}
				?>
			</p>
			<div class="seopul-status-card-actions">
				<a href="#seopul-tab-auto-guestpost" class="button button-small seopul-next-step-tab">
					<?php esc_html_e( 'Configure', 'seopul' ); ?>
				</a>
			</div>
		</div>

		<!-- Cache Status Card -->
		<div class="seopul-status-card <?php echo empty( $settings['disable_cache'] ) ? 'is-connected' : 'is-warning'; ?>">
			<div class="seopul-status-card-header">
				<div class="seopul-status-card-icon">
					<span class="dashicons dashicons-performance"></span>
				</div>
				<h3 class="seopul-status-card-title">
					<?php esc_html_e( 'Cache Status', 'seopul' ); ?>
				</h3>
			</div>
			<div class="seopul-status-card-value">
				<?php if ( empty( $settings['disable_cache'] ) ) : ?>
					<?php esc_html_e( 'Enabled', 'seopul' ); ?>
				<?php else : ?>
					<?php esc_html_e( 'Disabled', 'seopul' ); ?>
				<?php endif; ?>
			</div>
			<p class="seopul-status-card-description">
				<?php
				if ( empty( $settings['disable_cache'] ) ) {
					esc_html_e( 'Optimizing performance with caching', 'seopul' );
				} else {
					esc_html_e( 'Always fetching fresh data', 'seopul' );
				}
				?>
			</p>
			<div class="seopul-status-card-actions">
				<a href="#seopul-tab-general" class="button button-small seopul-next-step-tab">
					<?php esc_html_e( 'Settings', 'seopul' ); ?>
				</a>
			</div>
		</div>

		<!-- Webhook Status Card -->
		<div class="seopul-status-card <?php echo ! empty( Seopul_Webhook::get_token() ) ? 'is-connected' : 'is-warning'; ?>">
			<div class="seopul-status-card-header">
				<div class="seopul-status-card-icon">
					<span class="dashicons dashicons-rest-api"></span>
				</div>
				<h3 class="seopul-status-card-title">
					<?php esc_html_e( 'Webhook', 'seopul' ); ?>
				</h3>
			</div>
			<div class="seopul-status-card-value">
				<?php if ( ! empty( Seopul_Webhook::get_token() ) ) : ?>
					<?php esc_html_e( 'Configured', 'seopul' ); ?>
				<?php else : ?>
					<?php esc_html_e( 'Not Set', 'seopul' ); ?>
				<?php endif; ?>
			</div>
			<p class="seopul-status-card-description">
				<?php
				if ( ! empty( Seopul_Webhook::get_token() ) ) {
					esc_html_e( 'Real-time sync is active', 'seopul' );
				} else {
					esc_html_e( 'Set up webhook for instant updates', 'seopul' );
				}
				?>
			</p>
			<div class="seopul-status-card-actions">
				<a href="#seopul-tab-webhook" class="button button-small seopul-next-step-tab">
					<?php esc_html_e( 'Setup', 'seopul' ); ?>
				</a>
			</div>
		</div>
	</div>

	<!-- Quick Actions -->
	<?php
	Seopul_Admin_View::collapsible_section_start(
		__( 'Quick Actions', 'seopul' ),
		array(
			'emoji'       => '⚡',
			'id'          => 'dashboard-quick-actions',
			'expanded'    => true,
			'extra_class' => 'seopul-settings-group--quick-actions',
		)
	);
	?>
		<div class="seopul-quick-actions-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="button" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-external" style="margin-right: 6px;"></span>
				<?php esc_html_e( 'View Website', 'seopul' ); ?>
			</a>
			<a href="<?php echo esc_url( SEOPUL_PLUGIN_DOCS_WP_INTEGRATION_URL ); ?>" class="button" target="_blank" rel="noopener noreferrer">
				<span class="dashicons dashicons-book" style="margin-right: 6px;"></span>
				<?php esc_html_e( 'Documentation', 'seopul' ); ?>
			</a>
		</div>
		<div class="seopul-dashboard-feedback" id="seopul-dashboard-feedback" style="margin-top: 12px;"></div>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>

	<!-- Setup Progress -->
	<?php
	$setup_complete = $has_domain_key && ! empty( Seopul_Webhook::get_token() ) && ! empty( $settings['guestpost_prefix'] );
	$progress_steps = array(
		array(
			'id' => 'domain',
			'title' => __( 'Connect Domain', 'seopul' ),
			'complete' => $has_domain_key,
			'tab' => 'general',
		),
		array(
			'id' => 'textlink',
			'title' => __( 'Configure Textlinks', 'seopul' ),
			'complete' => ! empty( $settings['placements'] ) && is_array( $settings['placements'] ) && in_array( true, $settings['placements'], true ),
			'tab' => 'placement',
		),
		array(
			'id' => 'auto-guestpost',
			'title' => __( 'Setup Auto Guest Post', 'seopul' ),
			'complete' => ! empty( $settings['guestpost_prefix'] ),
			'tab' => 'auto-guestpost',
		),
		array(
			'id' => 'webhook',
			'title' => __( 'Setup Webhook', 'seopul' ),
			'complete' => ! empty( Seopul_Webhook::get_token() ),
			'tab' => 'webhook',
		),
	);
	$completed_steps = count( array_filter( $progress_steps, function( $step ) { return $step['complete']; } ) );
	$progress_percent = round( ( $completed_steps / count( $progress_steps ) ) * 100 );

	Seopul_Admin_View::collapsible_section_start(
		__( 'Setup Progress', 'seopul' ),
		array(
			'emoji'       => $setup_complete ? '✅' : '📋',
			'id'          => 'dashboard-setup-progress',
			'expanded'    => ! $setup_complete,
			'extra_class' => 'seopul-settings-group--setup-progress',
		)
	);
	?>
		<?php if ( $setup_complete ) : ?>
			<div style="text-align: center; padding: 20px;">
				<p style="font-size: 48px; margin: 0;">🎉</p>
				<h3 style="margin: 16px 0 8px; font-size: 18px; color: #1d2327;">
					<?php esc_html_e( 'Setup Complete!', 'seopul' ); ?>
				</h3>
				<p style="margin: 0; color: #646970;">
					<?php esc_html_e( 'Your SEOPul integration is fully configured and ready to go.', 'seopul' ); ?>
				</p>
			</div>
		<?php else : ?>
			<div style="margin-bottom: 16px;">
				<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
					<span style="font-weight: 600; color: #1d2327;">
						<?php esc_html_e( 'Configuration Progress', 'seopul' ); ?>
					</span>
					<span style="font-weight: 600; color: #ecc446;">
						<?php echo esc_html( $progress_percent ); ?>%
					</span>
				</div>
				<div style="width: 100%; height: 8px; background: #f0f0f1; border-radius: 4px; overflow: hidden;">
					<div style="width: <?php echo esc_attr( $progress_percent ); ?>%; height: 100%; background: linear-gradient(90deg, #ecc446 0%, #ffa101 100%); transition: width 0.5s ease;"></div>
				</div>
			</div>

			<div style="display: flex; flex-direction: column; gap: 12px;">
				<?php foreach ( $progress_steps as $step ) : ?>
					<div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: <?php echo $step['complete'] ? '#e7f7ed' : '#f6f7f7'; ?>; border-radius: 8px; border-left: 3px solid <?php echo $step['complete'] ? '#00a32a' : '#dcdcde'; ?>;">
						<span style="font-size: 20px;"><?php echo $step['complete'] ? '✓' : '○'; ?></span>
						<span style="flex: 1; font-weight: 500; color: #1d2327;">
							<?php echo esc_html( $step['title'] ); ?>
						</span>
						<?php if ( ! $step['complete'] ) : ?>
							<a href="#seopul-tab-<?php echo esc_attr( $step['tab'] ); ?>" class="button button-small seopul-next-step-tab">
								<?php esc_html_e( 'Complete', 'seopul' ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	<?php Seopul_Admin_View::collapsible_section_end(); ?>
</div>
