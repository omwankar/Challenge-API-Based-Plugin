<?php
/**
 * Data caching and retrieval service.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage\Service;

use WP_Error;

/**
 * Manages cached Miusage API data with hourly refresh limits.
 */
final class DataService {

	/**
	 * Transient key for cached API data.
	 */
	public const TRANSIENT_KEY = 'vaibhav_miusage_cached_data';

	/**
	 * Option key indicating the next request should bypass cache.
	 */
	public const FORCE_REFRESH_OPTION = 'vaibhav_miusage_force_refresh';

	/**
	 * Cache duration in seconds (one hour).
	 */
	public const CACHE_DURATION = HOUR_IN_SECONDS;

	/**
	 * API client instance.
	 *
	 * @var ApiClient
	 */
	private ApiClient $api_client;

	/**
	 * Constructor.
	 *
	 * @param ApiClient|null $api_client Optional API client for dependency injection.
	 */
	public function __construct( ?ApiClient $api_client = null ) {
		$this->api_client = $api_client ?? new ApiClient();
	}

	/**
	 * Retrieve data, respecting cache and force-refresh rules.
	 *
	 * @param bool $force When true, bypass cache and fetch fresh data immediately.
	 * @return array<string, mixed>|WP_Error
	 */
	public function get_data( bool $force = false ) {
		$should_force = $force || $this->consume_force_refresh_flag();

		if ( ! $should_force ) {
			$cached = get_transient( self::TRANSIENT_KEY );

			if ( is_array( $cached ) && ! empty( $cached ) ) {
				return $cached;
			}
		}

		$data = $this->api_client->fetch();

		if ( is_wp_error( $data ) ) {
			$stale = get_transient( self::TRANSIENT_KEY );

			if ( is_array( $stale ) && ! empty( $stale ) ) {
				return $stale;
			}

			return $data;
		}

		set_transient( self::TRANSIENT_KEY, $data, self::CACHE_DURATION );

		return $data;
	}

	/**
	 * Schedule a forced refresh on the next data request.
	 */
	public function schedule_force_refresh(): void {
		update_option( self::FORCE_REFRESH_OPTION, '1', false );
	}

	/**
	 * Check whether a forced refresh is scheduled.
	 */
	public function is_force_refresh_scheduled(): bool {
		return (bool) get_option( self::FORCE_REFRESH_OPTION, false );
	}

	/**
	 * Consume and clear the force-refresh flag.
	 */
	private function consume_force_refresh_flag(): bool {
		if ( ! $this->is_force_refresh_scheduled() ) {
			return false;
		}

		delete_option( self::FORCE_REFRESH_OPTION );

		return true;
	}

	/**
	 * Clear cached data.
	 */
	public function clear_cache(): void {
		delete_transient( self::TRANSIENT_KEY );
	}
}
