<?php
/**
 * WordPress admin settings page.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage\Admin;

use Vaibhav\Miusage\Service\ApiClient;
use Vaibhav\Miusage\Service\DataService;
use WP_Error;

/**
 * Renders the plugin admin page styled after WP Mail SMTP.
 */
final class AdminPage {

	/**
	 * Admin menu slug.
	 */
	public const MENU_SLUG = 'vaibhav-miusage';

	/**
	 * Nonce action for refresh requests.
	 */
	public const REFRESH_NONCE_ACTION = 'vaibhav_miusage_refresh_data';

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
	 * Register admin hooks.
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_post_vaibhav_miusage_refresh', array( $this, 'handle_refresh' ) );
	}

	/**
	 * Register the admin menu page.
	 */
	public function register_menu(): void {
		add_menu_page(
			__( 'Vaibhav Miusage Data', 'vaibhav-miusage' ),
			__( 'Vaibhav Miusage', 'vaibhav-miusage' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'render_page' ),
			'dashicons-database-view',
			80
		);
	}

	/**
	 * Enqueue admin styles on the plugin page only.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 */
	public function enqueue_assets( string $hook_suffix ): void {
		if ( 'toplevel_page_' . self::MENU_SLUG !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'vaibhav-miusage-admin',
			VAIBHAV_MIUSAGE_URL . 'assets/css/admin.css',
			array(),
			VAIBHAV_MIUSAGE_VERSION
		);
	}

	/**
	 * Handle the refresh form submission.
	 */
	public function handle_refresh(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to perform this action.', 'vaibhav-miusage' ) );
		}

		check_admin_referer( self::REFRESH_NONCE_ACTION );

		$this->data_service->clear_cache();
		$this->data_service->get_data( true );

		$redirect = add_query_arg(
			array(
				'page'    => self::MENU_SLUG,
				'updated' => 'true',
			),
			admin_url( 'admin.php' )
		);

		wp_safe_redirect( $redirect );
		exit;
	}

	/**
	 * Render the admin page.
	 */
	public function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'vaibhav-miusage' ) );
		}

		$data    = $this->data_service->get_data();
		$updated = isset( $_GET['updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['updated'] ) );

		?>
		<div class="vaibhav-miusage-wrap">
			<div class="vaibhav-miusage-header">
				<div class="vaibhav-miusage-header__brand">
					<span class="vaibhav-miusage-header__icon dashicons dashicons-database-view" aria-hidden="true"></span>
					<div>
						<h1><?php echo esc_html__( 'Vaibhav Miusage Data', 'vaibhav-miusage' ); ?></h1>
						<p><?php echo esc_html__( 'View and manage cached data from the Miusage API.', 'vaibhav-miusage' ); ?></p>
					</div>
				</div>
			</div>

			<?php if ( $updated ) : ?>
				<div class="notice notice-success is-dismissible">
					<p><?php echo esc_html__( 'Data refreshed successfully.', 'vaibhav-miusage' ); ?></p>
				</div>
			<?php endif; ?>

			<div class="vaibhav-miusage-content">
				<div class="vaibhav-miusage-card">
					<div class="vaibhav-miusage-card__header">
						<h2><?php echo esc_html__( 'API Data', 'vaibhav-miusage' ); ?></h2>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( self::REFRESH_NONCE_ACTION ); ?>
							<input type="hidden" name="action" value="vaibhav_miusage_refresh" />
							<button type="submit" class="button button-primary vaibhav-miusage-refresh-btn">
								<span class="dashicons dashicons-update" aria-hidden="true"></span>
								<?php echo esc_html__( 'Refresh Data', 'vaibhav-miusage' ); ?>
							</button>
						</form>
					</div>

					<div class="vaibhav-miusage-card__body">
						<?php $this->render_data_table( $data ); ?>
					</div>

					<div class="vaibhav-miusage-card__footer">
						<p>
							<?php
							echo esc_html__(
								'Data is cached for one hour. Use the refresh button or run `wp vaibhav-miusage refresh` to force an update.',
								'vaibhav-miusage'
							);
							?>
						</p>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render the data table or error message.
	 *
	 * @param array<string, mixed>|WP_Error $data API data or error.
	 */
	private function render_data_table( $data ): void {
		if ( is_wp_error( $data ) ) {
			printf(
				'<div class="vaibhav-miusage-notice vaibhav-miusage-notice--error"><p>%s</p></div>',
				esc_html( $data->get_error_message() )
			);
			return;
		}

		$title   = $data['title'] ?? '';
		$headers = $data['data']['headers'] ?? array();
		$rows    = $data['data']['rows'] ?? array();
		$columns = ApiClient::get_column_map();

		if ( empty( $headers ) || empty( $rows ) ) {
			echo '<p>' . esc_html__( 'No data available.', 'vaibhav-miusage' ) . '</p>';
			return;
		}

		?>
		<h3 class="vaibhav-miusage-table-title"><?php echo esc_html( $title ); ?></h3>
		<div class="vaibhav-miusage-table-wrap">
			<table class="vaibhav-miusage-table widefat striped">
				<thead>
					<tr>
						<?php foreach ( $headers as $header ) : ?>
							<th scope="col"><?php echo esc_html( $header ); ?></th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<?php foreach ( $headers as $header ) : ?>
								<?php
								$field = $columns[ $header ] ?? sanitize_key( strtolower( $header ) );
								$value = $row[ $field ] ?? '';
								?>
								<td>
									<?php
									if ( 'date' === $field && is_numeric( $value ) ) {
										echo esc_html( wp_date( get_option( 'date_format' ), (int) $value ) );
									} elseif ( 'email' === $field ) {
										echo esc_html( sanitize_email( (string) $value ) );
									} else {
										echo esc_html( (string) $value );
									}
									?>
								</td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
