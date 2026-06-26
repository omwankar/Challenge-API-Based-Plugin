<?php
/**
 * WP-CLI refresh command.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage\Cli;

use Vaibhav\Miusage\Service\DataService;

/**
 * Registers the WP-CLI command for scheduling data refresh.
 */
final class RefreshCommand {

	/**
	 * Register the WP-CLI command.
	 *
	 * @param DataService $data_service Data service dependency.
	 */
	public static function register( DataService $data_service ): void {
		if ( ! class_exists( 'WP_CLI' ) ) {
			return;
		}

		\WP_CLI::add_command(
			'vaibhav-miusage refresh',
			static function () use ( $data_service ): void {
				$data_service->schedule_force_refresh();
				\WP_CLI::success( __( 'Miusage data will be refreshed on the next AJAX request.', 'vaibhav-miusage' ) );
			}
		);
	}
}
