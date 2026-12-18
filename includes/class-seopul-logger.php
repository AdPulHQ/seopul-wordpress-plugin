<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Logger {
	const OPTION_KEY = 'seopul_plugin_logs';
	const MAX_LINES  = 100;

	public static function log( $message, $level = 'info', $context = array() ) {
		$line = '[' . current_time( 'mysql' ) . '] ' . strtoupper( (string) $level ) . ': ' . (string) $message;
		if ( ! empty( $context ) && is_array( $context ) ) {
			$encoded = wp_json_encode( $context );
			if ( $encoded ) {
				$line .= ' ' . $encoded;
			}
		}

		$logs = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $logs ) ) {
			$logs = array();
		}
		$logs[] = $line;
		if ( count( $logs ) > self::MAX_LINES ) {
			$logs = array_slice( $logs, - self::MAX_LINES );
		}

		update_option( self::OPTION_KEY, $logs, false );
	}

	public static function get_logs() {
		$logs = get_option( self::OPTION_KEY, array() );
		return is_array( $logs ) ? $logs : array();
	}

	public static function clear() {
		delete_option( self::OPTION_KEY );
	}
}
