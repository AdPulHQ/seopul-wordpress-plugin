<?php

defined( 'ABSPATH' ) || exit;

class Seopul_Cache {

	const STATUS_FRESH = 'fresh';
	const STATUS_STALE = 'stale';
	const STATUS_MISS  = 'miss';

	private $prefix;

	private $grace_period;

	private $lock_ttl;

	public function __construct( $prefix, $grace_period = 60, $lock_ttl = 30 ) {
		$this->prefix       = $prefix;
		$this->grace_period = $grace_period;
		$this->lock_ttl     = $lock_ttl;
	}

	public function read( $key ) {
		$cached = get_transient( $this->cache_key( $key ) );

		if (
			false !== $cached
			&& is_array( $cached )
			&& isset( $cached['__swr_expires'], $cached['data'] )
			&& is_numeric( $cached['__swr_expires'] )
		) {
			if ( time() < (int) $cached['__swr_expires'] ) {
				return array(
					'status'        => self::STATUS_FRESH,
					'data'          => $cached['data'],
					'needs_refresh' => false,
				);
			}

			return array(
				'status'        => self::STATUS_STALE,
				'data'          => $cached['data'],
				'needs_refresh' => $this->acquire_lock( $key ),
			);
		}

		if ( false !== $cached ) {
			delete_transient( $this->cache_key( $key ) );
		}

		return array(
			'status'        => self::STATUS_MISS,
			'data'          => null,
			'needs_refresh' => $this->acquire_lock( $key ),
		);
	}

	public function write( $key, $data, $ttl ) {
		$wrapped = array(
			'__swr_expires' => time() + $ttl,
			'data'          => $data,
		);
		set_transient( $this->cache_key( $key ), $wrapped, $ttl + $this->grace_period );
	}

	public function delete( $key ) {
		delete_transient( $this->cache_key( $key ) );
		delete_transient( $this->lock_key( $key ) );
	}

	public function unlock( $key ) {
		delete_transient( $this->lock_key( $key ) );
	}

	private function cache_key( $key ) {
		return $this->prefix . '_' . $key;
	}

	private function lock_key( $key ) {
		return $this->prefix . '_lock_' . $key;
	}

	private function acquire_lock( $key ) {
		$lock_key = $this->lock_key( $key );
		if ( get_transient( $lock_key ) ) {
			return false;
		}
		set_transient( $lock_key, time(), $this->lock_ttl );
		return true;
	}
}
