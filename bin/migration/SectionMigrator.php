<?php
/**
 * Turns the imported Group sections of a page into tankless/* section blocks.
 *
 * @package AK\Theme
 */

// phpcs:ignoreFile -- One-off command line tool.

namespace AK\Theme\Bin;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Each top-level Group section is recognised by what it contains, read from its saved HTML and rebuilt.
 */
final class SectionMigrator {

	/** @var string[] */
	public array $log = [];

	/** Whether a section would lose text. */
	public bool $failed = false;

	private DOMDocument $document;

	private DOMXPath $xpath;

	public function migrate( string $content ): string {
		$output = [];

		foreach ( parse_blocks( $content ) as $block ) {
			if ( null === $block['blockName'] && '' === trim( $block['innerHTML'] ) ) {
				continue;
			}

			$serialized = serialize_block( $block );
			$classes    = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';

			if ( 'core/group' !== $block['blockName'] || 'section' !== ( $block['attrs']['tagName'] ?? '' ) ) {
				$output[] = $serialized;
				continue;
			}

			$section   = $this->load( $serialized );
			$converter = $this->converter( $section );

			if ( ! $converter ) {
				$this->log[] = 'left as it is (no block for it yet): ' . trim( $classes );
				$output[]    = $serialized;
				continue;
			}

			$new = $this->$converter( $section );
			$this->check_text( $converter, $serialized, $new );
			$this->log[] = "converted: $converter";
			$output[]    = $new;
		}

		return str_replace( 'assets/tankless/images/', 'assets/images/tankless/', implode( "\n\n", $output ) );
	}

	private function load( string $html ): DOMElement {
		$this->document = new DOMDocument();
		libxml_use_internal_errors( true );
		$this->document->loadHTML( '<?xml encoding="utf-8"?><div id="migration">' . preg_replace( '/<!--.*?-->/s', '', $html ) . '</div>', LIBXML_HTML_NODEFDTD );
		libxml_clear_errors();
		$this->xpath = new DOMXPath( $this->document );

		return $this->one( '//section' );
	}

	private function converter( DOMElement $section ): ?string {
		$rules = [
			'sub_hero'      => $this->is( $section, 'hero--sub' ) && ! $this->is( $section, 'about-hero' ),
			'process'       => (bool) $this->find( 'steps', $section ),
			'symptoms'      => (bool) $this->find( 'symptoms', $section ),
			'icon_cards'    => (bool) $this->find( 'check-card', $section ),
			'versus'        => (bool) $this->find( 'versus-grid', $section ),
			'services'      => (bool) $this->find( 'card-media', $section ),
			'home_setups'   => (bool) $this->xpath->query( './/*[@data-tabs]', $section )->length && (bool) $this->find( 'tab-panel', $section ),
			'testimonials'  => (bool) $this->find( 'testimonials', $section ),
			'faq'           => (bool) $this->find( 'faq-list', $section ),
			'split_feature' => (bool) $this->find( 'split', $section ) && ! $this->find( 'about-two', $section ),
		];

		return array_key_first( array_filter( $rules ) );
	}

	/* ---------- Sections ---------- */

	private function sub_hero( DOMElement $section ): string {
		$grid  = $this->find( 'hero-grid', $section );
		$copy  = [];
		$title = '';

		foreach ( $this->elements( $this->elements( $grid )[0] ) as $child ) {
			if ( $this->is( $child, 'breadcrumb' ) ) {
				$copy[] = Markup::group( 'breadcrumb', [ Markup::paragraph( $this->inner( $this->one( './/p', $child ) ) ) ] );
			} elseif ( 'h1' === $child->tagName ) {
				$copy[] = Markup::heading( 1, $this->inner( $child ) );
				$title  = $child->getAttribute( 'class' ) . ' ' . $child->getAttribute( 'style' );
				$title .= ' ' . implode( ' ', array_map( [ $this, 'decode' ], explode( ' ', $child->getAttribute( 'class' ) ) ) );
			} elseif ( 'p' === $child->tagName ) {
				$copy[] = Markup::paragraph( $this->inner( $child ), $this->is( $child, 'hero-lead' ) ? 'hero-lead' : '' );
			} elseif ( $this->is( $child, 'wp-block-buttons' ) ) {
				$links  = iterator_to_array( $this->xpath->query( './div/a', $child ), false );
				$copy[] = Markup::buttons( array_map( [ $this, 'button' ], $links ) );
			}
		}

		$children = [ Markup::group( '', $copy ) ];
		$unit     = $this->find( 'hero-unit', $section );

		if ( $unit ) {
			$children[] = $this->image( $unit, 'hero-unit' );
		}

		return Markup::section(
			'sub-hero',
			'hero hero--sub',
			str_contains( $title, 'max-width:900px' ) ? 'hero--wide-title' : '',
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container hero-grid', $children ) ]
		);
	}

	private function process( DOMElement $section ): string {
		$steps = [];

		foreach ( $this->xpath->query( './*[self::li or self::div]', $this->find( 'steps', $section ) ) as $step ) {
			$steps[] = Markup::group(
				'step',
				[
					Markup::heading( 3, $this->inner( $this->one( './/h3', $step ) ) ),
					Markup::paragraph( $this->inner( $this->one( './/p', $step ) ) ),
				]
			);
		}

		$list     = $this->find( 'steps', $section );
		$variant  = str_contains( $list->getAttribute( 'class' ), 'steps--4' ) ? ' steps--4' : '';
		$children = [ $this->section_head( $section ), Markup::group( 'steps' . $variant, $steps ) ];

		$strip = $this->find( 'image-strip', $section );

		if ( $strip ) {
			$images = array_map(
				fn ( DOMElement $figure ) => $this->image( $figure, $this->join( 'photo-frame', $this->reveal( $figure ) ) ),
				$this->elements( $strip )
			);

			$children[] = Markup::group( 'grid grid-2 image-strip', $images );
		}

		foreach ( $this->xpath->query( './/a[contains(@class, "btn")]', $section ) as $link ) {
			$children[] = Markup::buttons( [ $this->button( $link ) ], 'btn-row btn-compact' );
		}

		return Markup::section( 'process', 'section process-section', $this->variants( $section ), $section->getAttribute( 'id' ), [ Markup::group( 'container', $children ) ] );
	}

	private function symptoms( DOMElement $section ): string {
		$panels = [];

		foreach ( $this->all( 'symptom-panel', $section ) as $panel ) {
			$content = [];

			foreach ( $this->elements( $panel ) as $child ) {
				if ( 'h3' === $child->tagName ) {
					$content[] = Markup::heading( 3, $this->inner( $child ) );
				} elseif ( 'p' === $child->tagName ) {
					$content[] = Markup::paragraph( $this->inner( $child ) );
				} elseif ( 'ul' === $child->tagName ) {
					$content[] = Markup::list( $this->items( $child ), 'cause-list' );
				} elseif ( 'a' === $child->tagName ) {
					$content[] = Markup::buttons( [ $this->button( $child ) ], 'btn-row btn-compact' );
				}
			}

			$panels[] = Markup::group( 'card symptom-panel tab-panel', $content );
		}

		return Markup::section(
			'symptoms',
			'section symptoms-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::group( 'symptoms reveal', [ Markup::group( 'symptom-panels', $panels ) ] ) ] ) ]
		);
	}

	private function icon_cards( DOMElement $section ): string {
		$icons = [
			'M13 2 3 14h'  => 'power',
			'M9 8h6M9 12'  => 'breaker',
			'M12 2c3 4.5'  => 'gas',
			'M8 21h8'      => 'display',
			'M3 12h18M3'   => 'intake',
			'M10.3 3.9 1'  => 'warning',
		];
		$card = function ( DOMElement $element ) use ( $icons ): string {
			$tile   = $this->find( 'icon-tile', $element );
			$named  = $this->xpath->query( './/*[@data-icon]', $tile )->item( 0 );
			$icon   = $named instanceof DOMElement ? $named->getAttribute( 'data-icon' ) : '';
			$markup = $this->document->saveHTML( $tile );

			foreach ( $icons as $path => $name ) {
				$icon = '' === $icon && str_contains( $markup, $path ) ? $name : $icon;
			}

			if ( '' === $icon ) {
				throw new \RuntimeException( 'Unknown card icon.' );
			}

			$delays = [ '.05' => 'reveal--delay-1', '.1' => 'reveal--delay-2' ];
			$delay  = $delays[ $this->data( $element, 'data-delay' ) ?? '' ] ?? '';
			$class  = $this->join( 'card', $this->is( $element, 'warning-card' ) ? 'warning-card' : '', 'check-card', $this->reveal( $element ), $delay );

			return Markup::group( $class, [ Markup::icon( $icon ), Markup::group( '', $this->column( $this->elements( $element )[1] ) ) ] );
		};

		$grid     = $this->find( 'grid', $section );
		$children = [ $this->section_head( $section ), Markup::group( 'grid grid-3', array_map( $card, $this->elements( $grid ) ) ) ];
		$warning  = $this->find( 'warning-card', $section );

		if ( $warning ) {
			$children[] = $card( $warning );
		}

		return Markup::section( 'icon-cards', 'section icon-cards-section', $this->variants( $section ), $section->getAttribute( 'id' ), [ Markup::group( 'container', $children ) ] );
	}

	private function versus( DOMElement $section ): string {
		$columns = [];

		foreach ( $this->elements( $this->find( 'versus-grid', $section ) ) as $child ) {
			if ( 'figure' === $child->tagName ) {
				$columns[] = $this->image( $child, $this->join( 'versus-unit', $this->reveal( $child ) ) );
				continue;
			}

			$content = [];

			foreach ( $this->elements( $child ) as $part ) {
				if ( $this->is( $part, 'versus-head' ) ) {
					$icon      = $this->one( './/*[@data-icon]', $part )->getAttribute( 'data-icon' );
					$content[] = Markup::group(
						'versus-head',
						[ Markup::icon( $icon, 'versus-icon' ), Markup::heading( 3, $this->inner( $this->one( './/h3', $part ) ) ) ]
					);
				} elseif ( 'ul' === $part->tagName ) {
					$content[] = Markup::list( $this->items( $part ), 'versus-list' );
				} else {
					$link      = $this->xpath->query( './a', $part )->item( 0 );
					$content[] = $link
						? Markup::buttons( [ $this->button( $link, 'versus-btn' ) ], 'btn-compact' )
						: Markup::paragraph( $this->inner( $part ) );
				}
			}

			preg_match( '/versus-card--[a-z]+/', $child->getAttribute( 'class' ), $tone );
			$columns[] = Markup::group( $this->join( 'versus-card', $tone[0] ?? '', $this->reveal( $child ) ), $content );
		}

		return Markup::section(
			'replace-vs-repair',
			'section versus',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::group( 'versus-grid', $columns ) ] ) ]
		);
	}

	private function services( DOMElement $section ): string {
		$cards = [];

		foreach ( $this->elements( $this->find( 'grid', $section ) ) as $card ) {
			$content = [];

			foreach ( $this->elements( $card ) as $part ) {
				if ( $this->is( $part, 'card-media' ) ) {
					$content[] = Markup::group( 'card-media', [ $this->image( $this->one( './/figure', $part ), '' ) ] );
				} elseif ( 'h3' === $part->tagName ) {
					$content[] = Markup::heading( 3, $this->inner( $part ) );
				} elseif ( 'p' === $part->tagName ) {
					$content[] = Markup::paragraph( trim( preg_replace( '/\s*<span data-icon="arrow">\s*<\/span>/', '', $this->inner( $part ) ) ) );
				}
			}

			$cards[] = Markup::group( $this->join( 'card', $this->reveal( $card ) ), $content );
		}

		return Markup::section(
			'services',
			'section services-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::group( 'grid grid-2', $cards ) ] ) ]
		);
	}

	private function home_setups( DOMElement $section ): string {
		$panels = [];

		foreach ( $this->all( 'tab-panel', $section ) as $panel ) {
			$text = [ Markup::heading( 3, $this->inner( $this->one( './/h3', $panel ) ) ) ];

			foreach ( $this->xpath->query( './/p', $panel ) as $p ) {
				$text[] = Markup::paragraph( $this->inner( $p ) );
			}

			$columns = [ Markup::group( '', $text ) ];
			$list    = $this->find( 'check-list', $panel );

			if ( $list ) {
				$columns[] = Markup::list( $this->items( $list ), 'check-list' );
			}

			$panels[] = Markup::group( 'tab-panel card', [ Markup::group( 'split', $columns ) ] );
		}

		return Markup::section(
			'home-setups',
			'section tabs-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::group( 'tabs-group reveal', $panels ) ] ) ]
		);
	}

	private function testimonials( DOMElement $section ): string {
		$cards = [];

		foreach ( $this->reviews() as [ $name, $city, $photo, $quote ] ) {
			$avatar = $photo
				? Markup::image( get_theme_file_uri( "assets/images/tankless/$photo" ), '', 'avatar' )
				: Markup::paragraph( mb_substr( $name, 0, 1 ), 'avatar' );

			$cards[] = Markup::group(
				'card t-card',
				[
					Markup::image( get_theme_file_uri( 'assets/images/tankless/stars-5.svg' ), '5 out of 5 stars', 't-stars' ),
					Markup::paragraph( "“{$quote}”", 't-quote' ),
					Markup::group( 't-author', [ $avatar, Markup::paragraph( "<strong>$name</strong><small>$city, ON</small>", 't-name' ) ] ),
				]
			);
		}

		return Markup::section(
			'testimonials',
			'section testimonials-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container testimonials',
					[ $this->section_head( $section ), Markup::group( 't-viewport', [ Markup::group( 't-track', $cards ) ] ) ]
				),
			]
		);
	}

	/**
	 * The reviews the old script (assets/tankless/homev2/main.js) printed into the slider.
	 */
	private function reviews(): array {
		return [
			[ 'John', 'Toronto', 'testimonial-1.jpg', 'Hard water killed our old tank. With The Tankless, we\'ve had zero issues, and I love controlling it from my phone.' ],
			[ 'Jennifer', 'Kitchener', 'testimonial-3.jpg', 'We switched to The Tankless and instantly cut our bills. Plus, no more fights over hot water in the mornings!' ],
			[ 'Michael', 'Waterloo', 'testimonial-2.jpg', 'Finally, hot water that doesn\'t quit. No scaling, no stress, just comfort every day.' ],
			[ 'Amanda', 'Waterloo', '', 'We love not having to think about our hot water anymore. It works seamlessly with our daily routine, and the convenience has been worth the upgrade.' ],
			[ 'Robert', 'Hamilton', '', 'From installation to daily use, everything has been great. We love having dependable hot water without the hassle of a traditional water tank.' ],
		];
	}

	private function faq( DOMElement $section ): string {
		$aside = $this->find( 'faq-aside', $section );
		$items = [];

		foreach ( $this->all( 'faq-item', $section ) as $item ) {
			$question = $this->find( 'faq-q', $item ) ?? $this->one( './/button', $item );
			$answers  = [];

			foreach ( $this->xpath->query( './/p', $item ) as $p ) {
				$answers[] = Markup::paragraph( $this->inner( $p ) );
			}

			$items[] = Markup::details( esc_html( trim( $question->textContent ) ), $answers, $this->is( $item, 'is-open' ), 'faq-item' );
		}

		return Markup::section(
			'faq',
			'section faq-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container faq-wrap',
					[ Markup::group( $this->join( 'faq-aside', $this->reveal( $aside ) ), $this->column( $aside ) ), Markup::group( $this->join( 'faq-list', $this->reveal( $this->find( 'faq-list', $section ) ) ), $items ) ]
				),
			]
		);
	}

	private function split_feature( DOMElement $section ): string {
		$split   = $this->find( 'split', $section );
		$columns = [];

		foreach ( $this->elements( $split ) as $child ) {
			if ( 'figure' === $child->tagName ) {
				$columns[] = $this->image( $child, $this->join( $this->is( $child, 'photo-frame' ) ? 'photo-frame' : 'media-frame', $this->reveal( $child ) ) );
			} elseif ( in_array( $child->tagName, [ 'ul', 'ol' ], true ) ) {
				$kind      = $this->is( $child, 'q-list' ) ? 'q-list' : 'x-list';
				$columns[] = Markup::list( $this->items( $child ), $this->join( $kind, $this->reveal( $child ) ), 'ol' === $child->tagName );
			} else {
				$columns[] = Markup::group( $this->reveal( $child ), $this->column( $child ) );
			}
		}

		$reverse = $this->is( $split, 'split--reverse' ) ? ' split--reverse' : '';

		return Markup::section(
			'split-feature',
			'section split-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container split' . $reverse, $columns ) ]
		);
	}

	/* ---------- Parts ---------- */

	private function section_head( DOMElement $section ): string {
		$head = $this->find( 'section-head', $section );

		return Markup::group( $this->join( 'section-head', $this->is( $head, 'section-head--center' ) ? 'section-head--center' : '', $this->reveal( $head ) ), $this->column( $head ) );
	}

	/**
	 * The text blocks of one column, in order.
	 *
	 * @return string[]
	 */
	private function column( DOMElement $column ): array {
		$blocks = [];

		foreach ( $this->elements( $column ) as $child ) {
			if ( preg_match( '/^h([1-6])$/', $child->tagName, $level ) ) {
				$blocks[] = Markup::heading( (int) $level[1], $this->inner( $child ) );
			} elseif ( 'p' === $child->tagName ) {
				$link = $this->xpath->query( './a[contains(@class, "btn")]', $child )->item( 0 );

				$blocks[] = $link
					? Markup::buttons( [ $this->button( $link ) ], 'btn-row btn-compact' )
					: Markup::paragraph( $this->inner( $child ), $child->getAttribute( 'class' ) );
			} elseif ( 'ul' === $child->tagName ) {
				$class    = trim( preg_replace( '/\b(wp-block-list|tkmeta-\S+)/', '', $child->getAttribute( 'class' ) ) );
				$blocks[] = Markup::list( $this->items( $child ), $class );
			} else {
				array_push( $blocks, ...$this->column( $child ) );
			}
		}

		return $blocks;
	}

	/** List item text, without the paragraph the importer wrapped it in. */
	private function items( DOMElement $list ): array {
		$items = [];

		foreach ( $this->xpath->query( './li', $list ) as $li ) {
			$paragraph = $this->xpath->query( './p', $li )->item( 0 );
			$items[]   = $this->inner( $paragraph ?? $li );
		}

		return $items;
	}

	private function button( DOMElement $link, string $extra = '' ): array {
		$wrapper = $link->parentNode instanceof DOMElement ? $link->parentNode->getAttribute( 'class' ) : '';
		preg_match_all( '/\bbtn(?:--[a-z]+)?(?![\w-])/', $link->getAttribute( 'class' ) . ' ' . $wrapper, $classes );
		$classes = array_unique( $classes[0] ?: [ 'btn', 'btn--primary' ] );
		$text    = $this->inner( $link );

		if ( preg_match( '/<span data-icon="arrow">\s*<\/span>/', $text ) ) {
			$classes[] = 'btn--arrow';
			$text      = preg_replace( '/\s*<span data-icon="arrow">\s*<\/span>/', '', $text );
		}

		return [ 'href' => $link->getAttribute( 'href' ), 'text' => trim( $text ), 'class' => $this->join( implode( ' ', $classes ), $extra ) ];
	}

	private function image( DOMElement $figure, string $class ): string {
		$image = $this->one( './/img', $figure );

		return Markup::image( $image->getAttribute( 'src' ), $image->getAttribute( 'alt' ), $class );
	}

	/** Background and layout variants of a section. */
	private function variants( DOMElement $section ): string {
		preg_match_all( '/\bsection--[a-z]+\b/', $section->getAttribute( 'class' ), $found );

		return implode( ' ', $found[0] );
	}

	/** The `reveal` classes that replace the `data-reveal` attribute. */
	private function reveal( ?DOMElement $element ): string {
		$value = $element ? $this->data( $element, 'data-reveal' ) : null;

		if ( null === $value ) {
			return '';
		}

		return '' === $value ? 'reveal' : "reveal reveal--$value";
	}

	/** An attribute of the old markup: set on the element, or hidden in one of its `tkmeta-*` classes. */
	private function data( DOMElement $element, string $name ): ?string {
		if ( $element->hasAttribute( $name ) ) {
			return $element->getAttribute( $name );
		}

		foreach ( explode( ' ', $element->getAttribute( 'class' ) ) as $class ) {
			$decoded = $this->decode( $class );

			if ( str_starts_with( $decoded, "$name=" ) ) {
				return substr( $decoded, strlen( $name ) + 1 );
			}
		}

		return null;
	}

	/** A `tkmeta-*` class as `name=value`; an empty string for any other class. */
	private function decode( string $class ): string {
		if ( ! str_starts_with( $class, 'tkmeta-' ) ) {
			return '';
		}

		$decoded = (string) base64_decode( strtr( substr( $class, 7 ), '-_', '+/' ) );

		return str_replace( "\0", '=', $decoded );
	}

	/* ---------- DOM ---------- */

	private function join( string ...$classes ): string {
		return implode( ' ', array_filter( $classes ) );
	}

	private function is( ?DOMElement $element, string $class ): bool {
		return $element && in_array( $class, preg_split( '/\s+/', $element->getAttribute( 'class' ) ), true );
	}

	private function has( DOMElement $element, string $path ): bool {
		return (bool) $this->xpath->query( $path, $element )->length;
	}

	/** @return DOMElement[] */
	private function all( string $class, DOMNode $context ): array {
		return iterator_to_array( $this->xpath->query( './/*[contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")]', $context ), false );
	}

	private function find( string $class, DOMNode $context ): ?DOMElement {
		return $this->all( $class, $context )[0] ?? null;
	}

	private function one( string $path, ?DOMNode $context = null ): DOMElement {
		$node = $this->xpath->query( $path, $context )->item( 0 );

		if ( ! $node instanceof DOMElement ) {
			throw new \RuntimeException( "Expected element not found: $path" );
		}

		return $node;
	}

	/** @return DOMElement[] */
	private function elements( DOMElement $parent ): array {
		return array_values( array_filter( iterator_to_array( $parent->childNodes, false ), static fn ( DOMNode $node ) => $node instanceof DOMElement ) );
	}

	private function inner( DOMNode $element ): string {
		$html = '';

		foreach ( $element->childNodes as $child ) {
			$html .= $this->document->saveHTML( $child );
		}

		// Collapse source indentation.
		return trim( preg_replace( '/\s*\n\s*/', ' ', $html ) );
	}

	/** Every word of the old section must still be in the new one. */
	private function check_text( string $section, string $old, string $new ): void {
		$words   = static function ( string $html ): array {
			$text = wp_strip_all_tags( preg_replace( '/<!--.*?-->|<svg\b.*?<\/svg>/s', ' ', str_replace( '<', ' <', $html ) ) );

			return preg_split( '/[^\p{L}\p{N}]+/u', mb_strtolower( html_entity_decode( $text, ENT_QUOTES | ENT_HTML5 ) ), -1, PREG_SPLIT_NO_EMPTY );
		};
		$missing = array_diff( $words( $old ), $words( $new ) );

		if ( $missing ) {
			$this->failed = true;
			$this->log[]  = "$section would lose: " . implode( ' ', array_slice( $missing, 0, 20 ) );
		}
	}
}
