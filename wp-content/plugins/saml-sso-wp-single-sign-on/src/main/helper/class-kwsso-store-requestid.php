<?php
class KWSSO_AuthnRequestStorage {

	const TTL      = 300; // 5 minutes

	public static function store( $key, $authn_requestid ) {
		$cache_key = self::buildKey( $key );

		self::maybeStartSession();
		$_SESSION[ $cache_key ] = $authn_requestid;

		wp_cache_set( $cache_key, $authn_requestid, '', self::TTL );
		set_site_transient( $cache_key, $authn_requestid, self::TTL );
	}

	public static function get( $key ) {
		$cache_key = self::buildKey( $key );

		self::maybeStartSession();
		if ( isset( $_SESSION[ $cache_key ] ) ) {
			return $_SESSION[ $cache_key ];
		}

		$val = wp_cache_get( $cache_key );
		if ( $val !== false ) {
			return $val;
		}

		$val = get_site_transient( $cache_key );
		if ( $val !== false ) {
			return $val;
		}

		return null;
	}

	public static function clear( $key ) {
		$cache_key = self::buildKey( $key );

		self::maybeStartSession();
		unset( $_SESSION[ $cache_key ] );

		wp_cache_delete( $cache_key );
		delete_site_transient( $cache_key );

	}

	private static function buildKey( $key ) {
		$site = is_multisite() ? get_current_blog_id() : 1;
		return 'kwsso_saml_authn_' . $site . '_' . md5( $key );
	}

	private static function maybeStartSession() {
		if ( php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE ) {
			@session_start();
		}
	}
}
