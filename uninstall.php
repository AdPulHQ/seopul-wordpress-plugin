<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

function seopul_plugin_uninstall_cleanup_site() {
	global $wpdb;

	$options = array(
		'seopul_plugin_settings',
		'seopul_plugin_logs',
		'seopul_plugin_webhook_token',
		'seopul_plugin_webhook_log',
		'seopul_guestpost_cache_version',
	);

	foreach ( $options as $option ) {
		delete_option( $option );
	}

	$transient_prefixes = array(
		'_transient_seopul_textlink_',
		'_transient_timeout_seopul_textlink_',
		'_transient_seopul_guestpost_',
		'_transient_timeout_seopul_guestpost_',
	);

	foreach ( $transient_prefixes as $prefix ) {
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like( $prefix ) . '%'
			)
		);
	}

	if ( function_exists( 'flush_rewrite_rules' ) ) {
		flush_rewrite_rules( false );
	}
}

if ( is_multisite() ) {
	global $wpdb;
	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );
	if ( is_array( $blog_ids ) ) {
		foreach ( $blog_ids as $blog_id ) {
			switch_to_blog( (int) $blog_id );
			seopul_plugin_uninstall_cleanup_site();
			restore_current_blog();
		}
	}
} else {
	seopul_plugin_uninstall_cleanup_site();
}

if ( function_exists( 'wp_cache_flush' ) ) {
	wp_cache_flush();
}
