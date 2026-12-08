<?php
/**
 * Autoloader for PHP classes inside Tankless theme.
 *
 * Provides graceful failure if the Composer autoloader is missing.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme;

/**
 * Class Autoloader
 *
 * @since 1.0.0
 */
final class Autoloader {

	/**
	 * Attempts to autoload the Composer dependencies.
	 *
	 * If the autoloader is missing, it will display an admin notice.
	 *
	 * @return bool True if the autoloader was successfully loaded, false otherwise.
	 *
	 * @since 1.0.0
	 */
	public static function autoload(): bool {
		$autoloader = TANKLESS_PATH . '/vendor/autoload.php';

		if ( ! is_readable( $autoloader ) ) {
			self::missing_autoloader_notice();
			return false;
		}

		require_once $autoloader; // phpcs:ignore WordPressVIPMinimum.Files.IncludingFile.UsingVariable

		return true;
	}

	/**
	 * Displays a notice if the autoloader is missing.
	 *
	 * @since 1.0.0
	 */
	private static function missing_autoloader_notice(): void {
		$error_message = sprintf(
			/* translators: %s: The theme name. */
			__( '%s: The Composer autoloader was not found. If you installed the theme from the GitHub source code, make sure to run `composer install`.', 'tankless' ),
			esc_html( 'Tankless' )
		);

		_doing_it_wrong( esc_html( self::class ), esc_html( $error_message ), '1.0.0' );

		add_action(
			'admin_notices',
			static function () use ( $error_message ): void {
				wp_admin_notice(
					esc_html( $error_message ),
					[
						'type'    => 'error',
						'dismiss' => false,
					]
				);
			}
		);
	}
}
