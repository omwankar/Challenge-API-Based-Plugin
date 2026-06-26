<?php
/**
 * Plugin Name:       Vaibhav Miusage Data
 * Plugin URI:        https://github.com/vaibhav/vaibhav-miusage
 * Description:       Retrieves data from the Miusage API, caches it hourly, and exposes it via AJAX, a Gutenberg block, admin page, and WP-CLI.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Vaibhav
 * Author URI:        https://github.com/vaibhav
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vaibhav-miusage
 * Domain Path:       /languages
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VAIBHAV_MIUSAGE_VERSION', '1.0.0' );
define( 'VAIBHAV_MIUSAGE_FILE', __FILE__ );
define( 'VAIBHAV_MIUSAGE_DIR', plugin_dir_path( __FILE__ ) );
define( 'VAIBHAV_MIUSAGE_URL', plugin_dir_url( __FILE__ ) );

$vaibhav_miusage_autoloader = VAIBHAV_MIUSAGE_DIR . 'vendor/autoload.php';

if ( file_exists( $vaibhav_miusage_autoloader ) ) {
	require_once $vaibhav_miusage_autoloader;
} else {
	require_once VAIBHAV_MIUSAGE_DIR . 'src/Autoloader.php';
	Autoloader::register( VAIBHAV_MIUSAGE_DIR . 'src/', 'Vaibhav\\Miusage\\' );
}

/**
 * Initialize the plugin.
 */
function vaibhav_miusage_init(): void {
	$plugin = new Plugin();
	$plugin->run();
}
add_action( 'plugins_loaded', __NAMESPACE__ . '\\vaibhav_miusage_init' );

/**
 * Load plugin text domain.
 */
function vaibhav_miusage_load_textdomain(): void {
	load_plugin_textdomain(
		'vaibhav-miusage',
		false,
		dirname( plugin_basename( VAIBHAV_MIUSAGE_FILE ) ) . '/languages'
	);
}
add_action( 'init', __NAMESPACE__ . '\\vaibhav_miusage_load_textdomain' );
