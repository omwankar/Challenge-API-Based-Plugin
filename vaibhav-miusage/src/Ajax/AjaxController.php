<?php
/**
 * AJAX endpoint controller.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage\Ajax;

use Vaibhav\Miusage\Service\DataService;
use WP_Error;

/**
 * Registers and handles the public AJAX endpoint.
 */
final class AjaxController {

	/**
	 * AJAX action name.
	 */
	public const ACTION = 'vaibhav_miusage_get_data';

	/**
	 * Data service instance.
	 *
	 * @var DataService
	 */
	private DataService $data_service;

	/**
	 * Constructor.
	 *
	 * @param DataService $data_service Data service dependency.
	 */
	public function __construct( DataService $data_service ) {
		$this->data_service = $data_service;
	}

	/**
	 * Register AJAX hooks.
	 */
	public function register(): void {
		add_action( 'wp_ajax_' . self::ACTION, array( $this, 'handle_request' ) );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, array( $this, 'handle_request' ) );
	}

	/**
	 * Handle incoming AJAX requests.
	 */
	public function handle_request(): void {
		$data = $this->data_service->get_data();

		if ( is_wp_error( $data ) ) {
			$this->send_error( $data );
		}

		wp_send_json_success( $data );
	}

	/**
	 * Send a JSON error response.
	 *
	 * @param WP_Error $error WordPress error object.
	 */
	private function send_error( WP_Error $error ): void {
		$status = 500;
		$data   = $error->get_error_data();

		if ( is_array( $data ) && isset( $data['status'] ) ) {
			$status = absint( $data['status'] );
		}

		wp_send_json_error(
			array(
				'message' => sanitize_text_field( $error->get_error_message() ),
			),
			$status
		);
	}

	/**
	 * Build the AJAX URL for client-side requests.
	 */
	public static function get_endpoint_url(): string {
		return add_query_arg(
			array(
				'action' => self::ACTION,
			),
			admin_url( 'admin-ajax.php' )
		);
	}
}
