<?php
/**
 * Tankless section blocks.
 *
 * @package AK\Theme
 */

declare( strict_types = 1 );

namespace AK\Theme\Modules\Blocks;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class Blocks
 *
 * Registers the `tankless/*` section blocks from the built manifest (assets/build/blocks/blocks-manifest.php, made by
 * `npm run build:blocks`). They are static InnerBlocks wrappers: the saved markup is the content, so there is nothing
 * to render in PHP.
 *
 * Every block's stylesheet depends on `tankless-base` (src/blocks-shared/base.scss, the design shared by the sections),
 * so it loads once, and only on pages that use a section block.
 *
 * @since 1.0.0
 */
class Blocks implements Registrable {

	/**
	 * Block name prefix.
	 */
	public const PREFIX = 'tankless/';

	/**
	 * Built blocks directory, relative to the theme root.
	 */
	private const BLOCKS_PATH = 'assets/build/blocks';

	/**
	 * Sub-folders that group blocks: `global` for the ones used on several pages, the rest are named after their page.
	 */
	private const GROUPS = [ 'global', 'home', 'homev2', 'installation', 'repair', 'maintenance', 'about', 'contact' ];

	/**
	 * Folder of one built block: inside one of the groups, or at the root of the blocks directory.
	 *
	 * @param string $blocks_dir Built blocks directory, no trailing slash.
	 * @param string $slug       Block slug, e.g. `faq`.
	 *
	 * @return string The block's folder (the root path when it is in no group).
	 */
	public static function block_dir( string $blocks_dir, string $slug ): string {
		foreach ( self::GROUPS as $group ) {
			$dir = $blocks_dir . '/' . $group . '/' . $slug;

			if ( is_dir( $dir ) ) {
				return $dir;
			}
		}

		return $blocks_dir . '/' . $slug;
	}

	/**
	 * Register hooks.
	 *
	 * @since 1.0.0
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register_blocks' ] );
		add_action( 'after_setup_theme', [ $this, 'add_editor_styles' ], 30 );
		add_filter( 'block_categories_all', [ $this, 'add_category' ] );
		add_filter( 'render_block', [ $this, 'enqueue_effects' ], 10, 2 );
		add_action( 'wp_enqueue_scripts', [ $this, 'print_after_global_styles' ], 100 );
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
		add_action( 'enqueue_block_assets', [ $this, 'enqueue_editor_styles' ] );
		add_filter( 'style_loader_src', [ $this, 'version_asset' ] );
		add_filter( 'script_loader_src', [ $this, 'version_asset' ] );
	}

	/**
	 * Register the shared assets and every block in the manifest.
	 *
	 * @since 1.0.0
	 */
	public function register_blocks(): void {
		$blocks_dir = get_theme_file_path( self::BLOCKS_PATH );
		$manifest   = $blocks_dir . '/blocks-manifest.php';

		// Not built yet (a fresh clone, or CI without a build): there is nothing to register.
		if ( ! file_exists( $manifest ) ) {
			return;
		}

		$base = $blocks_dir . '/shared/base.css';

		wp_register_style(
			'tankless-base',
			get_theme_file_uri( self::BLOCKS_PATH . '/shared/base.css' ),
			// No dependencies: a stylesheet that depends on one the editor does not register is dropped there.
			[],
			file_exists( $base ) ? (string) filemtime( $base ) : null
		);
		wp_style_add_data( 'tankless-base', 'path', $base );

		$effects = AKTHEME_PATH . '/assets/build/js/frontend/effects.js';

		wp_register_script(
			'tankless-effects',
			get_theme_file_uri( 'assets/build/js/frontend/effects.js' ),
			[],
			file_exists( $effects ) ? (string) filemtime( $effects ) : null,
			[
				'strategy'  => 'defer',
				'in_footer' => true,
			]
		);

		// The manifest keys every block by its folder name; the grouped ones live one level down.
		$blocks = require $manifest; // phpcs:ignore WordPressVIPMinimum.Files.IncludingFile.UsingVariable -- Built file.

		foreach ( array_keys( is_array( $blocks ) ? $blocks : [] ) as $name ) {
			register_block_type( self::block_dir( $blocks_dir, basename( (string) $name ) ) );
		}
	}

	/**
	 * Give the editor the section styles again as editor styles.
	 *
	 * As block assets they load before WordPress's global styles in the editor canvas, so theme.json element styles
	 * would override them. Editor styles come after the global styles, as on the front end.
	 */
	public function add_editor_styles(): void {
		$root  = AKTHEME_PATH . '/';
		$path  = self::BLOCKS_PATH;
		$files = array_merge(
			[ $root . $path . '/shared/base.css' ],
			(array) glob( $root . $path . '/*/*/style-index.css' )
		);

		foreach ( $files as $file ) {
			if ( is_file( (string) $file ) ) {
				add_editor_style( substr( (string) $file, strlen( $root ) ) );
			}
		}
	}

	/**
	 * Add the "Tankless" inserter category, first in the list.
	 *
	 * @param array<int, array<string, mixed>> $categories Block categories.
	 *
	 * @return array<int, array<string, mixed>> Block categories.
	 */
	public function add_category( array $categories ): array {
		array_unshift(
			$categories,
			[
				'slug'  => 'tankless',
				'title' => __( 'Tankless', 'aktheme' ),
				'icon'  => null,
			]
		);

		return $categories;
	}

	/**
	 * Load the shared front-end effects (reveal on scroll, image borders, videos) on pages with a section block.
	 *
	 * @param string               $html  Block markup.
	 * @param array<string, mixed> $block Parsed block.
	 *
	 * @return string Block markup, unchanged.
	 */
	public function enqueue_effects( string $html, array $block ): string {
		if ( str_starts_with( (string) ( $block['blockName'] ?? '' ), self::PREFIX ) ) {
			wp_enqueue_script( 'tankless-effects' );
		}

		return $html;
	}

	/**
	 * Print the site's stylesheets after WordPress's global styles.
	 *
	 * A block theme renders its blocks before `wp_enqueue_scripts`, so the section styles are queued first and the
	 * theme.json element styles (headings, buttons) would override them. This moves the theme's stylesheets to the end
	 * of the queue: the global one first, then the section styles in their queued order.
	 */
	public function print_after_global_styles(): void {
		$styles = wp_styles();
		$theme  = array_filter(
			$styles->queue,
			static fn ( string $handle ): bool => 'ak-styles' === $handle || str_starts_with( $handle, 'tankless-' )
		);

		$global = array_intersect( [ 'ak-styles' ], $theme );
		$theme  = array_merge( $global, array_diff( $theme, $global ) );

		$styles->queue = array_values( array_merge( array_diff( $styles->queue, $theme ), $theme ) );
	}

	/**
	 * Version a built block asset by its file time.
	 *
	 * Blocks registered from block.json get that file's `version` as the cache key of their CSS and JS, which does not
	 * change between releases. Keying the URL on the built file makes every deploy deliver the new assets.
	 *
	 * @param string $src Style or script URL.
	 *
	 * @return string URL with `ver` set to the file's modification time, or unchanged for anything else.
	 */
	public function version_asset( string $src ): string {
		$base = get_theme_file_uri( self::BLOCKS_PATH . '/' );

		if ( ! str_starts_with( $src, $base ) ) {
			return $src;
		}

		$relative = (string) strtok( substr( $src, strlen( $base ) ), '?' );
		$file     = get_theme_file_path( self::BLOCKS_PATH . '/' . $relative );

		if ( '' === $relative || ! is_file( $file ) ) {
			return $src;
		}

		return add_query_arg( 'ver', (string) filemtime( $file ), remove_query_arg( 'ver', $src ) );
	}

	/**
	 * Editor canvas only: styles that make the sections easy to edit.
	 */
	public function enqueue_editor_styles(): void {
		$file = AKTHEME_PATH . '/' . self::BLOCKS_PATH . '/shared/editor.css';

		if ( is_admin() && file_exists( $file ) ) {
			wp_enqueue_style(
				'tankless-blocks-editor',
				get_theme_file_uri( self::BLOCKS_PATH . '/shared/editor.css' ),
				[],
				(string) filemtime( $file )
			);
		}
	}

	/**
	 * Editor: the shared editor script and the default content of newly inserted blocks.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_editor_assets(): void {
		// A function call (not a constant path) because this is build output that is not in the repo.
		$asset_file = get_theme_file_path( self::BLOCKS_PATH . '/shared/editor.asset.php' );

		if ( file_exists( $asset_file ) ) {
			$asset = require $asset_file; // phpcs:ignore WordPressVIPMinimum.Files.IncludingFile.UsingVariable -- Built file.

			wp_enqueue_script(
				'tankless-blocks-editor',
				get_theme_file_uri( self::BLOCKS_PATH . '/shared/editor.js' ),
				$asset['dependencies'],
				$asset['version'],
				true
			);
		}

		$names = array_filter(
			array_keys( \WP_Block_Type_Registry::get_instance()->get_all_registered() ),
			static fn ( string $name ): bool => str_starts_with( $name, self::PREFIX )
		);

		wp_add_inline_script(
			'wp-blocks',
			'window.tanklessBlocks = ' . wp_json_encode( [ 'defaults' => ( new Defaults() )->all( $names ) ] ) . ';',
			'before'
		);
	}
}
