<?php
/**
 * The Tankless site: assets, menu locations and link helper.
 *
 * @package AK\Theme
 */

declare( strict_types = 1 );

namespace AK\Theme\Modules\Tankless;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class Site
 *
 * Loads `assets/tankless/` on the front end and in the editor, and registers the header and footer menu locations.
 * With no menu assigned to a location the header and footer print the links saved in their blocks.
 *
 * @since 1.3.0
 */
class Site implements Registrable {

	/**
	 * Satoshi, from Fontshare.
	 */
	private const FONT_URL = 'https://api.fontshare.com/v2/css?f[]=satoshi@400,401,500,700,701&display=swap';

	/**
	 * Register hooks.
	 *
	 * @since 1.3.0
	 */
	public function register_hooks(): void {
		add_action( 'after_setup_theme', [ $this, 'register_menus' ] );
		add_action( 'after_setup_theme', [ $this, 'editor_styles' ], 20 );
		add_action( 'init', [ $this, 'register_pattern_category' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ], 30 );
		add_action( 'wp_head', [ $this, 'color_mode_script' ], 1 );
	}

	/**
	 * Permalink of a page of the site, by slug. Before the page exists, the address it will have.
	 *
	 * @since 1.3.0
	 *
	 * @param string $slug Page slug; empty for the home page.
	 *
	 * @return string URL.
	 */
	public static function url( string $slug = '' ): string {
		if ( '' === $slug ) {
			return home_url( '/' );
		}

		if ( 'blog' === $slug ) {
			$posts_page = (int) get_option( 'page_for_posts' );

			if ( $posts_page ) {
				return (string) get_permalink( $posts_page );
			}
		}

		$page = get_page_by_path( $slug );

		if ( $page && 'publish' === $page->post_status ) {
			return (string) get_permalink( $page );
		}

		global $wp_rewrite;

		// `root` is "index.php/" on sites without URL rewriting.
		return home_url( user_trailingslashit( '/' . ( $wp_rewrite ? $wp_rewrite->root : '' ) . $slug ) );
	}

	/**
	 * URL of an image in assets/tankless/images/.
	 *
	 * @since 1.3.0
	 *
	 * @param string $file File name.
	 *
	 * @return string URL.
	 */
	public static function image( string $file ): string {
		return get_theme_file_uri( 'assets/tankless/images/' . $file );
	}

	/**
	 * Menu locations used by the header and footer.
	 *
	 * @since 1.3.0
	 */
	public function register_menus(): void {
		register_nav_menus(
			[
				'tk-header'   => esc_html__( 'Tankless: Header', 'aktheme' ),
				'tk-services' => esc_html__( 'Tankless: Footer services', 'aktheme' ),
				'tk-company'  => esc_html__( 'Tankless: Footer company', 'aktheme' ),
				'tk-legal'    => esc_html__( 'Tankless: Footer legal links', 'aktheme' ),
			]
		);
	}

	/**
	 * Pattern category for the site's page patterns.
	 *
	 * @since 1.3.0
	 */
	public function register_pattern_category(): void {
		register_block_pattern_category( 'tankless', [ 'label' => __( 'The Tankless', 'aktheme' ) ] );
	}

	/**
	 * Show the site styles in the editors.
	 *
	 * @since 1.3.0
	 */
	public function editor_styles(): void {
		add_editor_style( [ self::FONT_URL, 'assets/tankless/tankless.css' ] );
	}

	/**
	 * Front-end styles and script.
	 *
	 * @since 1.3.0
	 */
	public function enqueue(): void {
		// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Remote font stylesheet.
		wp_enqueue_style( 'tankless-font', self::FONT_URL, [], null );
		wp_enqueue_style( 'tankless', get_theme_file_uri( 'assets/tankless/tankless.css' ), [ 'ak-base' ], $this->version( 'tankless.css' ) );
		wp_enqueue_script(
			'tankless',
			get_theme_file_uri( 'assets/tankless/tankless.js' ),
			[],
			$this->version( 'tankless.js' ),
			[
				'strategy'  => 'defer',
				'in_footer' => true,
			]
		);
	}

	/**
	 * Apply the saved light/dark choice before the page paints.
	 *
	 * @since 1.3.0
	 */
	public function color_mode_script(): void {
		wp_print_inline_script_tag( 'try{var t=localStorage.getItem("theme");if(t)document.documentElement.setAttribute("data-theme",t)}catch(e){}' );
	}

	/**
	 * Cache key of an asset: its modification time.
	 *
	 * @param string $file File in assets/tankless/.
	 *
	 * @return string Version.
	 */
	private function version( string $file ): string {
		$path = get_theme_file_path( 'assets/tankless/' . $file );

		return is_file( $path ) ? (string) filemtime( $path ) : '1';
	}
}
