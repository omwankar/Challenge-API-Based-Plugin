<?php
/**
 * Main plugin bootstrap class.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage;

use Vaibhav\Miusage\Admin\AdminPage;
use Vaibhav\Miusage\Ajax\AjaxController;
use Vaibhav\Miusage\Block\BlockRegistrar;
use Vaibhav\Miusage\Cli\RefreshCommand;
use Vaibhav\Miusage\Service\DataService;

/**
 * Coordinates plugin components.
 */
final class Plugin {

	/**
	 * Data service instance.
	 *
	 * @var DataService
	 */
	private DataService $data_service;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->data_service = new DataService();
	}

	/**
	 * Register hooks for all plugin components.
	 */
	public function run(): void {
		( new AjaxController( $this->data_service ) )->register();
		( new AdminPage( $this->data_service ) )->register();
		( new BlockRegistrar() )->register();

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			RefreshCommand::register( $this->data_service );
		}
	}
}
