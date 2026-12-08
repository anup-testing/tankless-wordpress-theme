<?php
/**
 * Theme bootstrap file.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme;

use rtCamp\WPPrimitives\Contracts\Traits\{Singleton, Loader};
use Tankless\Theme\Core\{Assets, Menu, ThemeSetup};

use Tankless\Theme\Modules\Blocks\Blocks;
use Tankless\Theme\Modules\Media\Images;

/**
 * Class Main
 *
 * @since 1.0.0
 */
class Main {

	use Singleton;
	use Loader;

	/**
	 * List of classes to load.
	 */
	public const CLASSES = [
		Assets::class,
		Menu::class,
		ThemeSetup::class,
		Blocks::class,
		Images::class,
		Modules\Shortcodes\CurrentYear::class,
		Modules\Shortcodes\ShortcodeBlock::class,
		Modules\Patterns\SyncedSections::class,
		Modules\Menus\MenuRenderer::class,
		Modules\Blog\SinglePost::class,
		Modules\Tankless\Site::class,
		Modules\Tankless\ColorMode::class,
		Modules\Tankless\QuoteForm::class,
	];

	/**
	 * Constructor.
	 */
	protected function __construct() {
		static::$instance = $this;
		$this->load( self::CLASSES );
	}
}
