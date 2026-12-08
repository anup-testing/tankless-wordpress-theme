<?php
/**
 * Image loading hints.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme\Modules\Media;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class Images
 *
 * Image loading by position on the page, not by class name. The section block that opens the page is on screen as soon
 * as the page loads, so its images load eagerly; so do the images of any hero block. Images in every other section block
 * are further down and load lazily. Images outside section blocks, and any image that already has a `loading`
 * attribute, are left alone. WordPress adds its own loading attribute later, and only to images that have none yet.
 *
 * Theme images are not Media Library items, so WordPress cannot size them; their `width` and `height` are read from the
 * file here, which keeps the page from shifting while they load.
 *
 * @since 1.0.0
 */
class Images implements Registrable {

	/**
	 * The hero section blocks.
	 */
	private const HEROES = [ 'tankless/sub-hero', 'tankless/video-hero', 'tankless/v2-hero', 'tankless/about-hero' ];

	/**
	 * How many section block blocks are being rendered around the current block.
	 *
	 * @var int
	 */
	private int $section_depth = 0;

	/**
	 * How many hero blocks are being rendered around the current block.
	 *
	 * @var int
	 */
	private int $hero_depth = 0;

	/**
	 * Whether rendering is inside the section that opens the page.
	 *
	 * @var bool
	 */
	private bool $in_opening = false;

	/**
	 * Whether the opening section has been rendered (only the first top-level section block opens the page).
	 *
	 * @var bool
	 */
	private bool $opening_done = false;

	/**
	 * Register hooks.
	 *
	 * @since 1.0.0
	 */
	public function register_hooks(): void {
		add_filter( 'render_block_data', [ $this, 'enter' ] );
		add_filter( 'render_block', [ $this, 'leave' ], 10, 2 );
		add_filter( 'render_block_core/image', [ $this, 'add_loading_hint' ], 20, 2 );
		add_filter( 'render_block_core/image', [ $this, 'add_dimensions' ], 21 );
	}

	/**
	 * Note that rendering entered an section block (fires before the block's inner blocks render).
	 *
	 * @since 1.2.1
	 *
	 * @param array<string, mixed> $parsed_block Parsed block.
	 *
	 * @return array<string, mixed> The block, unchanged.
	 */
	public function enter( array $parsed_block ): array {
		$this->count( (string) ( $parsed_block['blockName'] ?? '' ), 1 );

		return $parsed_block;
	}

	/**
	 * Note that rendering left an section block (fires after its inner blocks rendered).
	 *
	 * @since 1.2.1
	 *
	 * @param string               $content Rendered block HTML.
	 * @param array<string, mixed> $block   Parsed block.
	 *
	 * @return string The HTML, unchanged.
	 */
	public function leave( string $content, array $block ): string {
		$this->count( (string) ( $block['blockName'] ?? '' ), -1 );

		return $content;
	}

	/**
	 * Add `loading` to an image by the section it is in.
	 *
	 * @param string               $html  Block markup.
	 * @param array<string, mixed> $block Parsed block.
	 *
	 * @return string Block markup.
	 */
	public function add_loading_hint( string $html, array $block ): string {
		unset( $block ); // Part of the filter's signature; the section counters already know where the image is.

		if ( $this->section_depth < 1 ) {
			return $html;
		}

		$loading = $this->hero_depth > 0 || $this->in_opening ? 'eager' : 'lazy';

		return (string) preg_replace( '#<img\b(?![^>]*\bloading=)#', '<img loading="' . $loading . '"', $html, 1 );
	}

	/**
	 * Move the section counters for a block entering (+1) or leaving (-1).
	 *
	 * @param string $name  Block name.
	 * @param int    $delta 1 or -1.
	 */
	private function count( string $name, int $delta ): void {
		if ( ! str_starts_with( $name, 'tankless/' ) ) {
			return;
		}

		// Entering the first top-level section block: it opens the page.
		if ( $delta > 0 && 0 === $this->section_depth && ! $this->opening_done ) {
			$this->in_opening = true;
		}

		$this->section_depth = max( 0, $this->section_depth + $delta );

		// Leaving it.
		if ( $delta < 0 && 0 === $this->section_depth && $this->in_opening ) {
			$this->in_opening   = false;
			$this->opening_done = true;
		}

		if ( in_array( $name, self::HEROES, true ) ) {
			$this->hero_depth = max( 0, $this->hero_depth + $delta );
		}
	}

	/**
	 * Add `width` and `height` to an image that is a theme file.
	 *
	 * @param string $html Block markup.
	 *
	 * @return string Block markup.
	 */
	public function add_dimensions( string $html ): string {
		$tags = new \WP_HTML_Tag_Processor( $html );

		if ( ! $tags->next_tag( [ 'tag_name' => 'IMG' ] ) || null !== $tags->get_attribute( 'width' ) || null !== $tags->get_attribute( 'height' ) ) {
			return $html;
		}

		$path = (string) wp_parse_url( (string) $tags->get_attribute( 'src' ), PHP_URL_PATH );

		if ( ! preg_match( '#/assets/images/tankless/([a-z0-9._-]+)$#i', $path, $match ) ) {
			return $html;
		}

		$file = get_theme_file_path( 'assets/images/tankless/' . $match[1] );
		$size = is_file( $file ) ? wp_getimagesize( $file ) : false;

		if ( ! $size || ! $size[0] || ! $size[1] ) {
			return $html;
		}

		$tags->set_attribute( 'width', (string) $size[0] );
		$tags->set_attribute( 'height', (string) $size[1] );

		return $tags->get_updated_html();
	}
}
