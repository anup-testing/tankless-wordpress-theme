<?php
/**
 * Theme assets registration.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme\Core;

use rtCamp\WPPrimitives\AssetLoader;
use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;
use rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;

/**
 * Class Assets
 *
 * The theme's asset loader: extends the framework AssetLoader and registers
 * the theme's own scripts and styles on the relevant hooks. Shared so the
 * component loader registers component assets through the same instance.
 *
 * @since 1.0.0
 */
class Assets extends AssetLoader implements Registrable, Shareable {

	/**
	 * Asset handle prefix, namespacing this theme's handles. Overrides the
	 * framework default; read by AssetLoader::handle().
	 */
	public const HANDLE_PREFIX = 'tankless-';

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			TANKLESS_PATH,
			get_template_directory_uri(),
			'assets/build'
		);
	}

	/**
	 * Whether Tailwind CSS is enabled for this theme.
	 *
	 * Off by default. The scaffold's Tailwind feature flips
	 * TANKLESS_ENABLE_TAILWIND to true in functions.php when enabled.
	 *
	 * Resolved at enqueue time (not in the constructor) so the
	 * tankless_tailwind_enabled filter can be added by child themes or
	 * plugins that load after this one.
	 *
	 * To force-enable or disable before the theme loads, define the constant in
	 * wp-config.php or a must-use plugin:
	 *
	 *   define( 'TANKLESS_ENABLE_TAILWIND', true );
	 *   define( 'TANKLESS_ENABLE_TAILWIND', false );
	 *
	 * To override at runtime (e.g. from a child theme or plugin):
	 *
	 *   add_filter( 'tankless_tailwind_enabled', '__return_true' );
	 *   add_filter( 'tankless_tailwind_enabled', '__return_false' );
	 */
	private function is_tailwind_enabled(): bool {
		return (bool) apply_filters(
			'tankless_tailwind_enabled',
			TANKLESS_ENABLE_TAILWIND
		);
	}

	/**
	 * Register hooks.
	 *
	 * @since 1.0.0
	 */
	public function register_hooks(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_filter( 'styles_inline_size_limit', [ $this, 'inline_size_limit' ] );
	}

	/**
	 * Inline budget for block stylesheets, in bytes.
	 *
	 * WordPress prints a block's stylesheet inline in the page (instead of a separate render-blocking request) while the
	 * page's total stays under this budget. The default is used up by the small core block styles, so the budget is
	 * raised to fit the section styles too.
	 *
	 * @since 1.1.93
	 */
	public const INLINE_STYLES_LIMIT = 260000;

	/**
	 * Raise the inline style budget (never lower one set elsewhere).
	 *
	 * @since 1.1.93
	 *
	 * @param int $limit Budget in bytes.
	 *
	 * @return int Budget in bytes.
	 *
	 * @filter styles_inline_size_limit
	 */
	public function inline_size_limit( int $limit ): int {
		return max( $limit, self::INLINE_STYLES_LIMIT );
	}

	/**
	 * Register assets.
	 *
	 * @since 1.0.0
	 *
	 * @action wp_enqueue_scripts
	 */
	public function register_assets(): void {
		$this->register_script( $this->handle( 'header-scroll' ), 'js/frontend/header-scroll' );
		$this->register_script( $this->handle( 'site' ), 'js/frontend/site' );
		$this->register_script( $this->handle( 'article' ), 'js/frontend/article' );
		$this->register_style( $this->handle( 'styles' ), 'css/frontend/styles' );

		if ( $this->is_tailwind_enabled() ) {
			$this->register_style( $this->handle( 'tailwind' ), 'css/frontend/tailwind' );
		}
	}

	/**
	 * Enqueue the global JS and CSS in the frontend.
	 *
	 * @since 1.0.0
	 *
	 * @action wp_enqueue_scripts
	 */
	public function enqueue_assets(): void {
		wp_enqueue_style( $this->handle( 'styles' ) );
		wp_enqueue_script( $this->handle( 'site' ) );
		wp_enqueue_script( $this->handle( 'header-scroll' ) );

		// The table of contents of a blog article.
		if ( is_singular( 'post' ) ) {
			wp_enqueue_script( $this->handle( 'article' ) );
		}

		if ( $this->is_tailwind_enabled() ) {
			wp_enqueue_style( $this->handle( 'tailwind' ) );
		}
	}
}
