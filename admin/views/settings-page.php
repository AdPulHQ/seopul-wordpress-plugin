<?php

defined( 'ABSPATH' ) || exit;

?>
<div class="wrap seopul-settings-wrap">
	<h1><?php esc_html_e( 'SEOPul', 'seopul' ); ?></h1>

	<?php settings_errors( 'seopul_plugin_options' ); ?>

	<nav class="nav-tab-wrapper seopul-nav-tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'seopul' ); ?>">
		<a href="#seopul-tab-dashboard" class="nav-tab nav-tab-active" data-tab="dashboard"><?php esc_html_e( 'Dashboard', 'seopul' ); ?></a>
		<a href="#seopul-tab-general" class="nav-tab" data-tab="general"><?php esc_html_e( 'General', 'seopul' ); ?></a>
		<a href="#seopul-tab-placement" class="nav-tab" data-tab="placement"><?php esc_html_e( 'Textlink', 'seopul' ); ?></a>
		<a href="#seopul-tab-auto-guestpost" class="nav-tab" data-tab="auto-guestpost"><?php esc_html_e( 'Auto Guest Post', 'seopul' ); ?></a>
		<a href="#seopul-tab-webhook" class="nav-tab" data-tab="webhook"><?php esc_html_e( 'Webhook', 'seopul' ); ?></a>
	</nav>

	<form method="post" action="options.php" id="seopul-settings-form">
		<?php settings_fields( 'seopul_plugin_options' ); ?>

		<?php require SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/views/tab-dashboard.php'; ?>
		<?php require SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/views/tab-general.php'; ?>
		<?php require SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/views/tab-placement.php'; ?>
		<?php require SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/views/tab-auto-guestpost.php'; ?>
		<?php require SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/views/tab-webhook.php'; ?>

	</form>
</div>
