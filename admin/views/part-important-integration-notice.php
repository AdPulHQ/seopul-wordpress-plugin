<?php

defined( 'ABSPATH' ) || exit;

if ( ! isset( $seopul_integration_notice_id ) || '' === $seopul_integration_notice_id ) {
	return;
}
?>
<div class="notice notice-warning is-dismissible inline seopul-integration-important-notice" id="<?php echo esc_attr( $seopul_integration_notice_id ); ?>" role="status">
	<div class="seopul-integration-important-notice__inner">
		<p><strong><?php esc_html_e( 'Important', 'seopul' ); ?></strong></p>
		<p><?php esc_html_e( 'If your domain is already using manual integration (e.g. Nginx, Apache, or custom code), do NOT enable the same feature in this plugin.', 'seopul' ); ?></p>
		<p><strong><?php esc_html_e( 'This may cause:', 'seopul' ); ?></strong></p>
		<ul class="seopul-placement-intro-list">
			<li><?php esc_html_e( 'Duplicate content or links', 'seopul' ); ?></li>
			<li><?php esc_html_e( 'Incorrect display positions', 'seopul' ); ?></li>
			<li><?php esc_html_e( 'URL or routing conflicts', 'seopul' ); ?></li>
		</ul>
		<p><?php esc_html_e( 'Use only ONE integration method per feature: Manual OR Plugin.', 'seopul' ); ?></p>
	</div>
</div>
