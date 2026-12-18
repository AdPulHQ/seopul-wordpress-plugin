<?php

defined( 'ABSPATH' ) || exit;

require_once SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/class-seopul-admin-view.php';

class Seopul_Admin {

	const MENU_SLUG = 'seopul';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_action( 'wp_ajax_seopul_fetch_links', array( __CLASS__, 'ajax_fetch_links' ) );
		add_action( 'wp_ajax_seopul_validate_domain_key', array( __CLASS__, 'ajax_validate_domain_key' ) );
		add_action( 'wp_ajax_seopul_clear_cache', array( __CLASS__, 'ajax_clear_cache' ) );
		add_action( 'wp_ajax_seopul_clear_guestpost_cache', array( __CLASS__, 'ajax_clear_guestpost_cache' ) );
		add_action( 'wp_ajax_seopul_clear_logs', array( __CLASS__, 'ajax_clear_logs' ) );
		add_action( 'wp_ajax_seopul_dashboard_stats', array( __CLASS__, 'ajax_dashboard_stats' ) );
		add_action( 'admin_post_seopul_download_logs', array( __CLASS__, 'handle_download_logs' ) );
		add_action( 'admin_post_seopul_download_webhook_log', array( __CLASS__, 'handle_download_webhook_log' ) );
		add_action( 'update_option_' . SEOPUL_PLUGIN_OPTION_KEY, array( __CLASS__, 'maybe_flush_guestpost_rewrites_on_settings_save' ), 10, 2 );
	}

	public static function add_menu() {
		add_menu_page(
			__( 'SEOPul', 'seopul' ),
			__( 'SEOPul', 'seopul' ),
			'manage_options',
			self::MENU_SLUG,
			array( __CLASS__, 'render_settings_page' ),
			'dashicons-admin-links',
			30
		);
	}

	public static function register_settings() {
		register_setting(
			'seopul_plugin_options',
			SEOPUL_PLUGIN_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
			)
		);
	}

	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			$input = array();
		}

		$previous = get_option( SEOPUL_PLUGIN_OPTION_KEY, array() );

		$raw_gp_prefix = '';
		if ( isset( $input['guestpost_prefix_keys'], $input['guestpost_prefix_values'] ) ) {
			$raw_gp_prefix = array();
			$gp_keys   = array_values( (array) $input['guestpost_prefix_keys'] );
			$gp_values = array_values( (array) $input['guestpost_prefix_values'] );
			foreach ( $gp_keys as $i => $k ) {
				if ( ! empty( $k ) && isset( $gp_values[$i] ) ) {
					$raw_gp_prefix[ $k ] = $gp_values[$i];
				}
			}
		} elseif ( isset( $input['guestpost_prefix'] ) ) {
			$raw_gp_prefix = $input['guestpost_prefix'];
		}

		$parsed_gp_prefix = self::parse_guestpost_prefix_input( $raw_gp_prefix );
		if ( ! empty( $raw_gp_prefix ) && empty( $parsed_gp_prefix ) ) {
			$parsed_gp_prefix = isset( $previous['guestpost_prefix'] ) ? $previous['guestpost_prefix'] : '';
		}

		$raw_gp_callback    = isset( $input['webhook_gp_callback'] ) ? $input['webhook_gp_callback'] : '';
		$parsed_gp_callback = self::sanitize_callback_hook( $raw_gp_callback );
		if ( '' !== $raw_gp_callback && '' === $parsed_gp_callback ) {
			$parsed_gp_callback = isset( $previous['webhook_gp_callback'] ) ? (string) $previous['webhook_gp_callback'] : '';
		}

		$raw_tl_callback    = isset( $input['webhook_textlink_callback'] ) ? $input['webhook_textlink_callback'] : '';
		$parsed_tl_callback = self::sanitize_callback_hook( $raw_tl_callback );
		if ( '' !== $raw_tl_callback && '' === $parsed_tl_callback ) {
			$parsed_tl_callback = isset( $previous['webhook_textlink_callback'] ) ? (string) $previous['webhook_textlink_callback'] : '';
		}

		$output = array(
			'domain_key'        => self::sanitize_domain_keys( $input ),
			'placements'        => array(),
			'disable_cache'     => ! empty( $input['disable_cache'] ),
			'cache_ttl'         => '15m',
			'guestpost_cache_ttl'   => '15m',
			'guestpost_disable_cache' => ! empty( $input['guestpost_disable_cache'] ),
			'guestpost_prefix'  => $parsed_gp_prefix,
			'guestpost_list_page_id'   => isset( $input['guestpost_list_page_id'] ) ? absint( $input['guestpost_list_page_id'] ) : 0,
			'webhook_gp_callback'      => $parsed_gp_callback,
			'webhook_textlink_callback' => $parsed_tl_callback,
		);

		if ( isset( $input['cache_ttl'] ) ) {
			$ttl = sanitize_text_field( $input['cache_ttl'] );
			if ( in_array( $ttl, array( '5m', '15m', '30m', '1h' ), true ) ) {
				$output['cache_ttl'] = $ttl;
			}
		}

		if ( isset( $input['guestpost_cache_ttl'] ) ) {
			$gp_ttl = sanitize_text_field( $input['guestpost_cache_ttl'] );
			if ( in_array( $gp_ttl, array( '5m', '15m', '30m', '1h' ), true ) ) {
				$output['guestpost_cache_ttl'] = $gp_ttl;
			}
		}

		$top_enabled        = ! empty( $input['top_enabled'] );
		$body_enabled       = ! empty( $input['body_enabled'] );
		$footer_enabled     = ! empty( $input['footer_enabled'] );
		$breadcrumb_enabled = ! empty( $input['breadcrumb_enabled'] );
		$sidebar_enabled    = ! empty( $input['sidebar_enabled'] );

		$top_position = isset( $input['top_position'] ) ? $input['top_position'] : 'below_header';
		if ( ! in_array( $top_position, array( 'above_header', 'below_header' ), true ) ) {
			$top_position = 'below_header';
		}

		$output['placements']['top']        = $top_enabled;
		$output['placements']['body']       = $body_enabled;
		$output['placements']['footer']     = $footer_enabled;
		$output['placements']['breadcrumb'] = $breadcrumb_enabled;
		$output['placements']['sidebar']    = $sidebar_enabled;

		$output['top_position'] = $top_position;

		if ( isset( $input['webhook_secret'] ) ) {
			Seopul_Webhook::save_token( sanitize_text_field( $input['webhook_secret'] ) );
		}

		$prev        = is_array( $previous ) ? $previous : array();
		$old_gp_ttl  = isset( $prev['guestpost_cache_ttl'] ) ? $prev['guestpost_cache_ttl'] : '15m';
		$new_gp_ttl  = $output['guestpost_cache_ttl'];
		$old_gp_dis  = ! empty( $prev['guestpost_disable_cache'] );
		$new_gp_dis  = ! empty( $output['guestpost_disable_cache'] );
		$new_domain    = trim( (string) $output['domain_key'] );
		$output['domain_key'] = $new_domain;
		$prev_key_trim        = isset( $prev['domain_key'] ) ? trim( (string) $prev['domain_key'] ) : '';

		if ( '' === $new_domain ) {
			add_settings_error(
				'seopul_plugin_options',
				'seopul_domain_key_required',
				__( 'Domain key is required. Please enter your domain key before saving.', 'seopul' ),
				'error'
			);
			if ( '' !== $prev_key_trim ) {
				$output['domain_key'] = $prev_key_trim;
				$new_domain           = $prev_key_trim;
			} else {
				return $prev;
			}
		}

		if ( $old_gp_ttl !== $new_gp_ttl || $old_gp_dis !== $new_gp_dis || $prev_key_trim !== (string) $output['domain_key'] ) {
			Seopul_Guestpost::bump_guestpost_cache_version();
		}

		Seopul_Api::clear_cache( $output['domain_key'] );
		return $output;
	}

	private static function sanitize_domain_keys( $input ) {
		if ( isset( $input['domain_keys'] ) && is_array( $input['domain_keys'] ) ) {
			$raw = $input['domain_keys'];
		} elseif ( isset( $input['domain_key'] ) ) {
			$raw = explode( ',', (string) $input['domain_key'] );
		} else {
			return '';
		}
		$keys = array_filter( array_map( 'sanitize_text_field', array_map( 'trim', array_map( 'strval', $raw ) ) ) );
		return implode( ',', array_values( array_unique( $keys ) ) );
	}

	public static function parse_guestpost_prefix_input( $value ) {
		if ( is_array( $value ) ) {
			$parsed = array();
			foreach ( $value as $k => $v ) {
				$v = sanitize_text_field( wp_unslash( (string) $v ) );
				$v = trim( $v, "/ \t\n\r\0\x0B" );
				if ( $v !== '' && ! preg_match( '/^[a-z0-9][a-z0-9\-]*$/', $v ) ) {
					add_settings_error(
						'seopul_plugin_options',
						'invalid_guestpost_prefix',
						__( 'Guest post prefix must start with a letter or digit and contain only lowercase letters, digits, and hyphens.', 'seopul' )
					);
					continue;
				}
				if ( $v !== '' ) {
					$parsed[ sanitize_text_field( (string) $k ) ] = $v;
				}
			}
			return empty( $parsed ) ? '' : $parsed;
		}

		if ( ! is_string( $value ) ) {
			return '';
		}
		$value = sanitize_text_field( wp_unslash( $value ) );
		$value = trim( $value, "/ \t\n\r\0\x0B" );
		if ( $value !== '' && ! preg_match( '/^[a-z0-9][a-z0-9\-]*$/', $value ) ) {
			add_settings_error(
				'seopul_plugin_options',
				'invalid_guestpost_prefix',
				__( 'Guest post prefix must start with a letter or digit and contain only lowercase letters, digits, and hyphens.', 'seopul' )
			);
			return '';
		}
		return $value;
	}

	public static function sanitize_callback_hook( $value ) {
		if ( ! is_string( $value ) ) {
			return '';
		}
		$value = trim( $value );
		$value = sanitize_text_field( $value );

		if ( preg_match( '/^seopul_custom_[a-z0-9_]{1,80}$/i', $value ) ) {
			return $value;
		}

		if ( '' !== $value ) {
			add_settings_error(
				'seopul_plugin_options',
				'invalid_callback_hook',
				__( 'Callback hook name must start with seopul_custom_ followed by lowercase letters, digits, or underscores (e.g. seopul_custom_my_handler).', 'seopul' )
			);
		}

		return '';
	}

	private static function normalize_guestpost_prefix_for_rewrite( $settings ) {
		if ( ! is_array( $settings ) ) {
			return '';
		}
		return self::parse_guestpost_prefix_input( isset( $settings['guestpost_prefix'] ) ? $settings['guestpost_prefix'] : '' );
	}

	public static function maybe_flush_guestpost_rewrites_on_settings_save( $old_value, $value ) {
		$old_prefix = self::normalize_guestpost_prefix_for_rewrite( is_array( $old_value ) ? $old_value : array() );
		$new_prefix = self::normalize_guestpost_prefix_for_rewrite( is_array( $value ) ? $value : array() );
		if ( $old_prefix === $new_prefix ) {
			return;
		}
		if ( class_exists( 'Seopul_Guestpost' ) ) {
			Seopul_Guestpost::register_rewrites();
			flush_rewrite_rules( false );
		}
	}

	public static function enqueue_assets( $hook_suffix ) {
		$allowed = array( 'toplevel_page_' . self::MENU_SLUG );
		if ( ! in_array( $hook_suffix, $allowed, true ) ) {
			return;
		}

		wp_enqueue_style( 'dashicons' );
		wp_enqueue_style(
			'seopul-admin',
			SEOPUL_PLUGIN_URL . 'assets/css/admin.css',
			array( 'dashicons' ),
			seopul_plugin_asset_version()
		);
		wp_enqueue_script(
			'seopul-admin',
			SEOPUL_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery', 'common' ),
			seopul_plugin_asset_version(),
			true
		);
		$guestpost_page_placeholder = '___SEOPUL_PG___';
		wp_localize_script( 'seopul-admin', 'seopulAdmin', array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'seopul_fetch_links' ),
			'showNextStepsAfterSave'       => isset( $_GET['settings-updated'] ),
			'validateDomainKeyNonce'       => wp_create_nonce( 'seopul_validate_domain_key' ),
			'clearCacheNonce'              => wp_create_nonce( 'seopul_clear_cache' ),
			'clearGuestpostCacheNonce'     => wp_create_nonce( 'seopul_clear_guestpost_cache' ),
			'clearLogsNonce'               => wp_create_nonce( 'seopul_clear_logs' ),
			'dashboardStatsNonce'          => wp_create_nonce( 'seopul_dashboard_stats' ),
			'guestPostUrls'                => array(
				'editTpl'           => admin_url( 'post.php?post=' . $guestpost_page_placeholder . '&action=edit' ),
				'viewTpl'           => esc_url( add_query_arg( 'page_id', $guestpost_page_placeholder, home_url( '/' ) ) ),
				'pageIdPlaceholder' => $guestpost_page_placeholder,
			),
			'i18n'    => array(
				'fetching' => __( 'Fetching links…', 'seopul' ),
				'fetchNoLinks' => __( 'No textlinks found.', 'seopul' ),
				'requestFailed' => __( 'Request failed. Please try again.', 'seopul' ),
				'validatingKey' => __( 'Checking…', 'seopul' ),
				'keyValid'   => __( 'Connected', 'seopul' ),
				'keyInvalid' => __( 'Invalid key or waiting for approval.', 'seopul' ),
				'keyRequired' => __( 'Domain key is required', 'seopul' ),
				'keyDuplicate' => __( 'Duplicate domain key', 'seopul' ),
				'clearingCache' => __( 'Clearing cache…', 'seopul' ),
				'textlinkCacheCleared' => __( 'Textlink cache cleared.', 'seopul' ),
				'guestPostCacheCleared' => __( 'Guest post cache cleared.', 'seopul' ),
				'logsCleared'       => __( 'Logs cleared.', 'seopul' ),
				'opensInNewTabSr'   => __( '(opens in a new tab)', 'seopul' ),
				'invalidGpPrefix'   => __( 'Guest post prefix must start with a letter or digit and contain only lowercase letters, digits, and hyphens.', 'seopul' ),
				'invalidCallbackHook' => __( 'Callback hook name must start with seopul_custom_ followed by lowercase letters, digits, or underscores (e.g. seopul_custom_my_handler).', 'seopul' ),
			),
		) );
	}

	public static function ajax_fetch_links() {
		check_ajax_referer( 'seopul_fetch_links', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'seopul' ) ) );
		}

		$domain_key = isset( $_POST['domain_key'] ) ? sanitize_text_field( wp_unslash( $_POST['domain_key'] ) ) : '';
		$placements = Seopul_Placements::get_links( false, '' !== $domain_key ? $domain_key : null );
		if ( ! empty( $placements ) && is_array( $placements ) ) {
			$preview = array();
			foreach ( array_keys( Seopul_Settings::get_placement_options() ) as $slug ) {
				if ( empty( $placements[ $slug ] ) ) {
					continue;
				}
				$rendered = Seopul_Placements::render_links( $placements, $slug );
				if ( '' !== $rendered ) {
					$preview[ $slug ] = $rendered;
				}
			}
			if ( ! empty( $preview ) ) {
				wp_send_json_success(
					array(
						'placements' => $preview,
					)
				);
			}
		}

		wp_send_json_error(
			array(
				'message' => __( 'No textlinks found.', 'seopul' ),
			)
		);
	}

	public static function ajax_validate_domain_key() {
		check_ajax_referer( 'seopul_validate_domain_key', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'valid' => false, 'message' => __( 'Unauthorized.', 'seopul' ) ) );
		}

		$key = isset( $_POST['domain_key'] ) ? sanitize_text_field( wp_unslash( $_POST['domain_key'] ) ) : '';
		if ( $key === '' ) {
			$settings = get_option( SEOPUL_PLUGIN_OPTION_KEY, array() );
			$key      = isset( $settings['domain_key'] ) ? $settings['domain_key'] : '';
		}

		if ( $key === '' ) {
			wp_send_json_success( array( 'valid' => false, 'message' => __( 'No domain key to check.', 'seopul' ) ) );
		}

		$result = Seopul_Api::get_textlinks( $key, false );
		if ( $result['success'] ) {
			wp_send_json_success( array(
				'valid' => true,
				'message' => __( 'Connected', 'seopul' ),
			) );
		}
		wp_send_json_success( array(
			'valid'   => false,
			'message' => __( 'Invalid key or waiting for approval.', 'seopul' ),
		) );
	}

	public static function ajax_clear_cache() {
		check_ajax_referer( 'seopul_clear_cache', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'seopul' ) ) );
		}

		Seopul_Api::clear_cache();
		wp_send_json_success( array( 'message' => __( 'Cache cleared.', 'seopul' ) ) );
	}

	public static function ajax_clear_guestpost_cache() {
		check_ajax_referer( 'seopul_clear_guestpost_cache', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'seopul' ) ) );
		}

		Seopul_Guestpost::bump_guestpost_cache_version();
		wp_send_json_success( array( 'message' => __( 'Guest post cache cleared.', 'seopul' ) ) );
	}

	public static function ajax_clear_logs() {
		check_ajax_referer( 'seopul_clear_logs', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'seopul' ) ) );
		}

		if ( class_exists( 'Seopul_Logger' ) ) {
			Seopul_Logger::clear();
		}
		wp_send_json_success( array( 'message' => __( 'Logs cleared.', 'seopul' ) ) );
	}

		public static function ajax_dashboard_stats() {
			check_ajax_referer( 'seopul_dashboard_stats', 'nonce' );
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'seopul' ) ) );
			}

			$settings = Seopul_Settings::get_settings();
			$domain_key = isset( $settings['domain_key'] ) ? trim( (string) $settings['domain_key'] ) : '';

			$stats = array(
				'domain_connected' => '' !== $domain_key,
				'textlinks_count' => 0,
				'guestposts_count' => 0,
				'cache_enabled' => empty( $settings['disable_cache'] ),
				'webhook_configured' => ! empty( Seopul_Webhook::get_token() ),
			);

			if ( '' !== $domain_key ) {
				$placements = Seopul_Placements::get_links( false, $domain_key );
				if ( is_array( $placements ) ) {
					$count = 0;
					foreach ( $placements as $placement_links ) {
						if ( is_array( $placement_links ) ) {
							$count += count( $placement_links );
						}
					}
					$stats['textlinks_count'] = $count;
				}
			}

			if ( '' !== $domain_key && class_exists( 'Seopul_Guestpost' ) ) {
				$guestposts = Seopul_Guestpost::fetch_guestposts_multi( '', 1 );
				if ( ! is_wp_error( $guestposts ) && isset( $guestposts['items'] ) && is_array( $guestposts['items'] ) ) {
					$stats['guestposts_count'] = count( $guestposts['items'] );
				}
			}

			wp_send_json_success( $stats );
		}

	public static function render_settings_page() {
		$settings = Seopul_Settings::get_settings();
		$logs     = class_exists( 'Seopul_Logger' ) ? Seopul_Logger::get_logs() : array();
		$has_logs   = ! empty( $logs );
		$download_url = wp_nonce_url( admin_url( 'admin-post.php?action=seopul_download_logs' ), 'seopul_download_logs' );
		$webhook_log = Seopul_Webhook::get_log();
		$has_webhook_log = ! empty( $webhook_log );
		$webhook_log_download_url = wp_nonce_url( admin_url( 'admin-post.php?action=seopul_download_webhook_log' ), 'seopul_download_webhook_log' );
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error(
				'seopul_plugin_options',
				'settings_updated',
				__( 'Settings saved successfully.', 'seopul' ),
				'success'
			);
		}
		require SEOPUL_PLUGIN_PLUGIN_DIR . 'admin/views/settings-page.php';
	}

	public static function handle_download_logs() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to access this file.', 'seopul' ) );
		}

		check_admin_referer( 'seopul_download_logs' );

		if ( ! class_exists( 'Seopul_Logger' ) ) {
			wp_die( esc_html__( 'Logging is not available.', 'seopul' ) );
		}

		$logs = Seopul_Logger::get_logs();
		if ( empty( $logs ) ) {
			wp_die( esc_html__( 'No debug logs recorded yet.', 'seopul' ) );
		}

		$filename = 'seopul-debug-log-' . gmdate( 'Ymd-His' ) . '.txt';

		nocache_headers();
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

		echo implode( "\n", $logs );
		exit;
	}

	public static function handle_download_webhook_log() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to access this file.', 'seopul' ) );
		}

		check_admin_referer( 'seopul_download_webhook_log' );

		$entries = Seopul_Webhook::get_log();
		if ( empty( $entries ) ) {
			wp_die( esc_html__( 'No webhook payloads received yet.', 'seopul' ) );
		}

		$lines = array();
		foreach ( $entries as $entry ) {
			$time    = isset( $entry['time'] ) ? $entry['time'] : '';
			$payload = isset( $entry['raw'] ) ? $entry['raw'] : ( isset( $entry['data'] ) ? wp_json_encode( $entry['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) : '' );
			$lines[] = '[' . $time . '] ' . $payload;
		}

		$filename = 'seopul-webhook-log-' . gmdate( 'Ymd-His' ) . '.txt';

		nocache_headers();
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

		echo implode( "\n\n", $lines );
		exit;
	}
}
