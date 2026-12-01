<?php
/**
 * Theme bootstrap file.
 *
 * @package AK\Theme
 */

declare( strict_types = 1 );

namespace AK\Theme;

use rtCamp\WPPrimitives\Contracts\Traits\{Singleton, Loader};
use AK\Theme\Core\{Assets, Components, FeatureRegistry, Logger, Menu, Templates, ThemeSetup};

use AK\Theme\Modules\Blocks\Blocks;
use AK\Theme\Modules\Media\Images;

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
		Components::class,
		Templates::class,
		FeatureRegistry::class,
		Logger::class,
		Blocks::class,
		Images::class,
		Modules\Shortcodes\CurrentYear::class,
		Modules\Shortcodes\ShortcodeBlock::class,
		Modules\Patterns\SyncedSections::class,
		Modules\Typography\LineBreaks::class,
		Modules\Menus\MenuRenderer::class,
		Modules\Blog\SinglePost::class,
		Modules\Tankless\Site::class,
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
