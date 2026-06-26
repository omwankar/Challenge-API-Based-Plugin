<?php
/**
 * PSR-4 autoloader fallback when Composer vendor directory is absent.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage;

/**
 * Simple PSR-4 autoloader.
 */
final class Autoloader {

	/**
	 * Register the autoloader.
	 *
	 * @param string $base_dir Base directory for class files.
	 * @param string $namespace Root namespace prefix.
	 */
	public static function register( string $base_dir, string $namespace ): void {
		spl_autoload_register(
			static function ( string $class ) use ( $base_dir, $namespace ): void {
				$prefix_length = strlen( $namespace );

				if ( strncmp( $namespace, $class, $prefix_length ) !== 0 ) {
					return;
				}

				$relative_class = substr( $class, $prefix_length );
				$file             = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

				if ( file_exists( $file ) ) {
					require $file;
				}
			}
		);
	}
}
