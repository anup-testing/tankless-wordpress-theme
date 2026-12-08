<?php
/**
 * Shortcodes inside Shortcode blocks, wherever the block renders.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme\Modules\Shortcodes;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class ShortcodeBlock
 *
 * A template runs its shortcodes before it renders its blocks, so a Shortcode block that only appears once a Pattern
 * block is rendered would print its shortcode as text. Running the shortcode when the block renders fixes that; in
 * post content the later `the_content` pass then finds nothing left to do.
 *
 * @since 1.1.4
 */
class ShortcodeBlock implements Registrable {

	/**
	 * Register hooks.
	 *
	 * @since 1.1.4
	 */
	public function register_hooks(): void {
		add_filter( 'render_block_core/shortcode', [ $this, 'run' ] );
	}

	/**
	 * Run the shortcodes in a Shortcode block's output, without the paragraph the block puts around a shortcode on its
	 * own line: around a form it would leave empty paragraphs.
	 *
	 * @since 1.1.4
	 *
	 * @param string $content Block output.
	 *
	 * @return string Block output with its shortcodes run.
	 */
	public function run( string $content ): string {
		return false === strpos( $content, '[' ) ? $content : do_shortcode( shortcode_unautop( $content ) );
	}
}
