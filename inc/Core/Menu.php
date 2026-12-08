<?php
/**
 * Menu registration.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme\Core;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class Menu
 *
 * @since 1.0.0
 */
class Menu implements Registrable {

	/**
	 * Register hooks.
	 *
	 * @since 1.0.0
	 */
	public function register_hooks(): void {
		add_action( 'after_setup_theme', [ $this, 'register_menus' ] );
	}

	/**
	 * Menu locations of the header and footer. With no menu assigned they print the links saved in their blocks.
	 *
	 * @since 1.0.0
	 */
	public function register_menus(): void {
		register_nav_menus(
			[
				'tk-header'   => esc_html__( 'Tankless: Header', 'tankless' ),
				'tk-services' => esc_html__( 'Tankless: Footer services', 'tankless' ),
				'tk-company'  => esc_html__( 'Tankless: Footer company', 'tankless' ),
				'tk-legal'    => esc_html__( 'Tankless: Footer legal links', 'tankless' ),
			]
		);
	}
}
