<?php
/**
 * Theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Define theme constants.
 */
function constants(): void {
	if ( ! defined( 'TANKLESS_VERSION' ) ) {
		define( 'TANKLESS_VERSION', wp_get_theme()->get( 'Version' ) );
	}

	if ( ! defined( 'TANKLESS_PATH' ) ) {
		define( 'TANKLESS_PATH', untrailingslashit( get_template_directory() ) );
	}

	if ( ! defined( 'TANKLESS_BUILD_URI' ) ) {
		define( 'TANKLESS_BUILD_URI', untrailingslashit( get_template_directory_uri() ) . '/assets/build' );
	}

	if ( ! defined( 'TANKLESS_BUILD_DIR' ) ) {
		define( 'TANKLESS_BUILD_DIR', untrailingslashit( get_template_directory() ) . '/assets/build' );
	}

	if ( ! defined( 'TANKLESS_ENABLE_TAILWIND' ) ) {
		define( 'TANKLESS_ENABLE_TAILWIND', false );
	}
}

constants();

// If the autoloader fails, we cannot proceed.
require_once TANKLESS_PATH . '/inc/Autoloader.php';
if ( ! class_exists( Autoloader::class ) || ! Autoloader::autoload() ) {
	return;
}

// Instantiate the theme.
if ( class_exists( Main::class ) ) {
	Main::get_instance();
}
