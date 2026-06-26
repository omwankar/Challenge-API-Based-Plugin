<?php
/**
 * Gutenberg block registration.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage\Block;

use Vaibhav\Miusage\Ajax\AjaxController;

/**
 * Registers the Miusage data table block.
 */
final class BlockRegistrar {

	/**
	 * Register block hooks.
	 */
	public function register(): void {
		add_action( 'init', array( $this, 'register_block' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'localize_frontend_data' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'localize_editor_data' ) );
	}

	/**
	 * Register the block type from block.json.
	 */
	public function register_block(): void {
		$block_path = VAIBHAV_MIUSAGE_DIR . 'build/blocks/data-table';

		if ( ! file_exists( $block_path . '/block.json' ) ) {
			$block_path = VAIBHAV_MIUSAGE_DIR . 'blocks/data-table';
		}

		register_block_type( $block_path );
	}

	/**
	 * Pass AJAX configuration to the frontend script.
	 */
	public function localize_frontend_data(): void {
		if ( ! has_block( 'vaibhav-miusage/data-table' ) ) {
			return;
		}

		$this->localize_script( 'vaibhav-miusage-data-table-view-script' );
	}

	/**
	 * Pass AJAX configuration to the editor script.
	 */
	public function localize_editor_data(): void {
		$this->localize_script( 'vaibhav-miusage-data-table-editor-script' );
	}

	/**
	 * Localize script with endpoint URL and i18n strings.
	 *
	 * @param string $handle Script handle.
	 */
	private function localize_script( string $handle ): void {
		if ( ! wp_script_is( $handle, 'registered' ) ) {
			return;
		}

		wp_localize_script(
			$handle,
			'vaibhavMiusageData',
			array(
				'ajaxUrl' => esc_url_raw( AjaxController::get_endpoint_url() ),
				'i18n'    => array(
					'loading'  => __( 'Loading data…', 'vaibhav-miusage' ),
					'error'    => __( 'Unable to load data. Please try again later.', 'vaibhav-miusage' ),
					'noData'   => __( 'No data available.', 'vaibhav-miusage' ),
					'dateFormat' => get_option( 'date_format' ),
				),
			)
		);
	}
}
