<?php
/**
 * Serialized block markup, exactly as the block editor saves it.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- One-off command line tool.

namespace Tankless\Theme\Bin;

/**
 * Builders for the few blocks the sections are made of.
 */
final class Markup {

	/**
	 * A block comment around its saved HTML.
	 */
	public static function block( string $name, array $attrs, string $html ): string {
		$name  = preg_replace( '#^core/#', '', $name );
		$attrs = array_filter( $attrs, static fn ( $value ) => null !== $value && '' !== $value );
		$json  = $attrs ? ' ' . serialize_block_attributes( $attrs ) : '';

		return "<!-- wp:$name$json -->\n$html\n<!-- /wp:$name -->";
	}

	private static function classes( string ...$names ): string {
		return implode( ' ', array_filter( array_map( 'trim', $names ) ) );
	}

	private static function id( string $anchor ): string {
		return '' === $anchor ? '' : ' id="' . esc_attr( $anchor ) . '"';
	}

	/**
	 * A tankless/* section block.
	 */
	public static function section( string $slug, string $base, string $extra, string $anchor, array $children, array $fixed = [] ): string {
		$class      = self::classes( "wp-block-tankless-$slug", 'alignfull', $base, $extra );
		$attributes = '';

		foreach ( $fixed as $name => $value ) {
			$attributes .= " $name=\"" . esc_attr( $value ) . '"';
		}

		return self::block(
			"tankless/$slug",
			[ 'className' => $extra ],
			'<section class="' . esc_attr( $class ) . '"' . $attributes . self::id( $anchor ) . '>' . implode( "\n\n", $children ) . '</section>'
		);
	}

	public static function group( string $class, array $children ): string {
		return self::block(
			'group',
			[ 'className' => $class, 'layout' => [ 'type' => 'default' ] ],
			'<div class="' . esc_attr( self::classes( 'wp-block-group', $class ) ) . '">' . implode( "\n\n", $children ) . '</div>'
		);
	}

	public static function heading( int $level, string $html, string $class = '' ): string {
		return self::block(
			'heading',
			[ 'level' => 2 === $level ? null : $level, 'className' => $class ],
			"<h$level class=\"" . esc_attr( self::classes( 'wp-block-heading', $class ) ) . "\">$html</h$level>"
		);
	}

	public static function paragraph( string $html, string $class = '' ): string {
		$attribute = '' === $class ? '' : ' class="' . esc_attr( $class ) . '"';

		return self::block( 'paragraph', [ 'className' => $class ], "<p$attribute>$html</p>" );
	}

	public static function image( string $src, string $alt, string $class = '' ): string {
		return self::block(
			'image',
			[ 'sizeSlug' => 'full', 'linkDestination' => 'none', 'className' => $class ],
			'<figure class="' . esc_attr( self::classes( 'wp-block-image', 'size-full', $class ) ) . '"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '"/></figure>'
		);
	}

	/**
	 * @param string[] $items Rich text of each item.
	 */
	public static function list( array $items, string $class = '', bool $ordered = false ): string {
		$children = array_map( static fn ( string $item ) => self::block( 'list-item', [], "<li>$item</li>" ), $items );

		$tag = $ordered ? 'ol' : 'ul';

		return self::block(
			'list',
			[ 'ordered' => $ordered ?: null, 'className' => $class ],
			"<$tag class=\"" . esc_attr( self::classes( 'wp-block-list', $class ) ) . '">' . implode( "\n\n", $children ) . "</$tag>"
		);
	}

	/**
	 * A looping, silent background video.
	 */
	public static function video( string $src, string $poster ): string {
		return self::block(
			'video',
			[],
			'<figure class="wp-block-video"><video loop muted poster="' . esc_url( $poster ) . '" preload="none" src="' . esc_url( $src ) . '" playsinline></video></figure>'
		);
	}

	/**
	 * Custom HTML, for the widgets core blocks cannot express.
	 */
	public static function html( string $html ): string {
		return self::block( 'html', [], $html );
	}

	/**
	 * An empty Spacer block that CSS draws an icon on.
	 */
	public static function icon( string $name, string $class = 'icon-tile', string $height = '56px' ): string {
		$class = self::classes( $class, 'has-icon', "icon--$name" );

		return self::block(
			'spacer',
			[ 'height' => $height, 'className' => $class ],
			'<div style="height:' . esc_attr( $height ) . '" aria-hidden="true" class="' . esc_attr( self::classes( 'wp-block-spacer', $class ) ) . '"></div>'
		);
	}

	/**
	 * @param array<int, array{href: string, text: string, class: string}> $buttons Buttons.
	 */
	public static function buttons( array $buttons, string $class = 'btn-row' ): string {
		$children = array_map(
			static fn ( array $button ) => self::block(
				'button',
				[ 'className' => $button['class'] ],
				'<div class="' . esc_attr( self::classes( 'wp-block-button', $button['class'] ) ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $button['href'] ) . '">' . $button['text'] . '</a></div>'
			),
			$buttons
		);

		return self::block(
			'buttons',
			[ 'className' => $class ],
			'<div class="' . esc_attr( self::classes( 'wp-block-buttons', $class ) ) . '">' . implode( "\n\n", $children ) . '</div>'
		);
	}

	/** A Quote block holding one paragraph. */
	public static function quote( string $html ): string {
		return self::block( 'quote', [], '<blockquote class="wp-block-quote">' . self::paragraph( $html ) . '</blockquote>' );
	}

	/**
	 * A Table block.
	 *
	 * @param array<string, array<int, array<int, string>>> $sections Rows of cell markup, under `thead` and `tbody`.
	 */
	public static function table( array $sections, string $class = '' ): string {
		$html = '';

		foreach ( $sections as $tag => $rows ) {
			$html .= "<$tag>" . implode( '', array_map( static fn ( array $cells ) => '<tr>' . implode( '', $cells ) . '</tr>', $rows ) ) . "</$tag>";
		}

		return self::block(
			'table',
			[ 'hasFixedLayout' => false, 'className' => $class ],
			'<figure class="' . esc_attr( self::classes( 'wp-block-table', $class ) ) . '"><table>' . $html . '</table></figure>'
		);
	}

	public static function details( string $summary, array $children, bool $open, string $class = '' ): string {
		return self::block(
			'details',
			[ 'showContent' => $open ?: null, 'className' => $class ],
			'<details class="' . esc_attr( self::classes( 'wp-block-details', $class ) ) . '"' . ( $open ? ' open' : '' ) . "><summary>$summary</summary>" . implode( "\n\n", $children ) . '</details>'
		);
	}
}
