<?php
/**
 * Turns the imported Group sections of a page into tankless/* section blocks.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- One-off command line tool.

namespace Tankless\Theme\Bin;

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

		foreach ( parse_blocks( $this->expand( $content ) ) as $block ) {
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

			// The comparison is a new design with new wording; every other section keeps its text.
			if ( 'compare' !== $converter ) {
				$this->check_text( $converter, $serialized, $new );
			}
			$this->log[] = "converted: $converter";
			$output[]    = $new;
		}

		// Photos the old pages took from the live site become theme files.
		$uploads = 'https://thetankless.ca/wp-content/uploads/';
		$local   = array_map(
			static fn ( string $file ) => get_theme_file_uri( "assets/images/tankless/$file" ),
			[
				$uploads . '2026/04/img-1-2.webp'      => 'smart-premium.webp',
				$uploads . '2026/04/img-3.webp'        => 'smart-standard.webp',
				$uploads . '2026/11/cd0683c861fb384084634f4f0f01bed3194a7e1b.webp' => 'showcase-poster.webp',
				$uploads . '2025/11/testimonial-1.jpg' => 'testimonial-1.jpg',
				$uploads . '2025/11/testimonial-2.jpg' => 'testimonial-2.jpg',
				$uploads . '2025/11/testimonial-3.jpg' => 'testimonial-3.jpg',
			]
		);

		return strtr(
			str_replace( 'assets/tankless/images/', 'assets/images/tankless/', implode( "\n\n", $output ) ),
			$local
		);
	}

	/** The Contact page showed its pattern by reference; its blocks become the page's own. */
	private function expand( string $content ): string {
		$blocks = parse_blocks( $content );

		foreach ( $blocks as $index => $block ) {
			if ( 'core/pattern' === $block['blockName'] && 'tankless/tk-page-contact' === ( $block['attrs']['slug'] ?? '' ) ) {
				$pattern = \WP_Block_Patterns_Registry::get_instance()->get_registered( 'tankless/tk-page-contact' );

				if ( $pattern ) {
					$blocks[ $index ] = [ 'blockName' => null, 'attrs' => [], 'innerBlocks' => [], 'innerHTML' => '', 'innerContent' => [ $pattern['content'] ] ];
				}
			}
		}

		return serialize_blocks( $blocks );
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
			'about_hero'    => $this->is( $section, 'about-hero' ),
			'about_mission' => (bool) $this->find( 'about-mission', $section ),
			'difference'    => (bool) $this->find( 'about-two--top', $section ),
			'about_story'   => (bool) $this->find( 'about-two', $section ),
			'about_reviews' => (bool) $this->find( 'about-review', $section ),
			'task_table'    => $this->has( $section, './/table[contains(@class, "compare")]' ),
			'video_showcase' => (bool) $this->find( 'video-showcase', $section ),
			'cta_band'      => (bool) $this->find( 'cta-band', $section ),
			'feature_cards' => $this->has( $section, './div[contains(@class, "grid-2")]/div[contains(@class, "card")]/div[contains(@class, "icon-tile")]' ),
			'quote_cta'     => $this->is( $section, 'tk-cta' ),
			'contact_hero'  => (bool) $this->find( 'tk-contact-narrow', $section ),
			'contact_cards' => (bool) $this->find( 'tk-contact-bento', $section ) || (bool) $this->find( 'tk-contact-cards', $section ),
			'video_hero'    => $this->is( $section, 'vhero' ),
			'stats'         => (bool) $this->find( 'stats-inner', $section ),
			'hardness_map'  => (bool) $this->find( 'hardness-grid', $section ),
			'smart_models'  => (bool) $this->find( 'models', $section ),
			'calculator'    => (bool) $this->xpath->query( './/*[@data-calc]', $section )->length,
			'compare'       => (bool) $this->find( 'vs', $section ),
			'why_choose'    => (bool) $this->find( 'why-grid', $section ),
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
		$card = function ( DOMElement $element ): string {
			$icon  = $this->icon_name( $this->find( 'icon-tile', $element ) );
			$class = $this->join( 'card', $this->is( $element, 'warning-card' ) ? 'warning-card' : '', 'check-card', $this->reveal( $element ), $this->delay( $element ) );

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
		$grid  = $this->find( 'grid', $section );
		$cards = [];

		foreach ( $this->elements( $grid ) as $card ) {
			$content = [];

			foreach ( $this->elements( $card ) as $part ) {
				if ( $this->is( $part, 'card-media' ) ) {
					$content[] = Markup::group( 'card-media', [ $this->image( $this->one( './/figure', $part ), '' ) ] );
				} elseif ( 'h3' === $part->tagName ) {
					$content[] = Markup::heading( 3, $this->inner( $part ) );
				} elseif ( 'p' === $part->tagName ) {
					$content[] = Markup::paragraph( $this->without_icons( $this->inner( $part ) ) );
				}
			}

			preg_match_all( '/\bservice-card(?:--[a-z]+)?(?![\w-])/', $card->getAttribute( 'class' ), $variants );
			$cards[] = Markup::group( $this->join( 'card', implode( ' ', $variants[0] ), $this->reveal( $card ), $this->delay( $card ) ), $content );
		}

		preg_match( '/\bgrid-\d\b/', $grid->getAttribute( 'class' ), $columns );

		return Markup::section(
			'services',
			'section services-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::group( 'grid ' . ( $columns[0] ?? 'grid-2' ), $cards ) ] ) ]
		);
	}

	private function quote_cta( DOMElement $section ): string {
		[ $text, $form ] = $this->elements( $this->find( 'tk-contact-grid', $section ) );
		$copy            = [];
		$icons           = [ 'tk-i-mail' => 'mail', 'tk-i-pin' => 'pin', 'tk-i-clock' => 'clock' ];

		foreach ( $this->elements( $text ) as $child ) {
			if ( $this->is( $child, 'tk-eyebrow' ) ) {
				$copy[] = Markup::paragraph( '<span class="eyebrow">' . $this->inner( $child ) . '</span>' );
			} elseif ( 'h2' === $child->tagName ) {
				$copy[] = Markup::heading( 2, $this->inner( $child ) );
			} elseif ( 'p' === $child->tagName ) {
				$copy[] = Markup::paragraph( $this->inner( $child ), 'hero-lead' );
			} elseif ( 'ul' === $child->tagName ) {
				$details = [];

				foreach ( $this->xpath->query( './li', $child ) as $item ) {
					$icon = $icons[ $this->semantic( $item ) ] ?? 'pin';
					// "Label<br>value" becomes a small label above the value.
					$parts     = preg_split( '/<br\s*\/?>/', $this->inner( $item ), 2 );
					$line      = isset( $parts[1] ) ? '<small>' . trim( $parts[0] ) . '</small>' . trim( $parts[1] ) : $parts[0];
					$details[] = Markup::group( 'contact-item', [ Markup::icon( $icon, 'contact-icon', '22px' ), Markup::paragraph( $line ) ] );
				}

				$copy[] = Markup::group( 'contact-info', $details );
			}
		}

		return Markup::section(
			'quote-cta',
			'section section--dark quote-cta',
			'',
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container contact-grid',
					[
						Markup::group( 'reveal reveal--left', $copy ),
						Markup::group( 'form-card reveal reveal--right', [ Markup::block( 'shortcode', [], trim( $form->textContent ) ) ] ),
					]
				),
			]
		);
	}

	private function contact_hero( DOMElement $section ): string {
		$column = $this->find( 'tk-contact-narrow', $section );
		$copy   = [];

		foreach ( $this->elements( $column ) as $child ) {
			if ( $this->is( $child, 'tk-breadcrumb' ) ) {
				$trail  = preg_replace( '/<span class="tk-sep">\/<\/span>/', '<span>/</span>', $this->inner( $child ) );
				$copy[] = Markup::group( 'breadcrumb', [ Markup::paragraph( preg_replace( '/>\s+</', '><', $trail ) ) ] );
			} elseif ( 'h1' === $child->tagName ) {
				$copy[] = Markup::heading( 1, $this->inner( $child ) );
			} elseif ( $this->is( $child, 'tk-form-card' ) ) {
				$copy[] = Markup::group( 'form-card', [ Markup::block( 'shortcode', [], trim( $child->textContent ) ) ] );
			} else {
				$copy[] = Markup::paragraph( $this->inner( $child ), 'hero-lead' );
			}
		}

		return Markup::section( 'sub-hero', 'hero hero--sub', 'hero--plain', $section->getAttribute( 'id' ), [ Markup::group( 'container contact-narrow', $copy ) ] );
	}

	private function contact_cards( DOMElement $section ): string {
		$icons = [
			'tk-i-headset'           => 'headset',
			'tk-i-shield'            => 'shield',
			'tk-i-predictable-costs' => 'dollar',
			'tk-i-mail'              => 'mail',
			'tk-i-chat'              => 'chat',
		];
		$card  = function ( DOMElement $element ) use ( $icons ): string {
			$icon = '';

			foreach ( $icons as $class => $name ) {
				$icon = $this->is( $element, $class ) ? $name : $icon;
			}

			return Markup::group( 'card', array_merge( [ Markup::icon( $icon, 'icon-tile', '48px' ) ], $this->column( $element ) ) );
		};

		$grid = $this->find( 'tk-contact-cards', $section );

		if ( $grid ) {
			$children = Markup::group( 'container contact-cards', array_map( $card, $this->elements( $grid ) ) );

			return Markup::section( 'contact-cards', 'section contact-section', '', $section->getAttribute( 'id' ), [ $children ] );
		}

		$canada = $this->find( 'tk-canada-card', $section );
		$photo  = get_theme_file_uri( 'assets/images/tankless/contact-skyline.webp' );
		$title  = Markup::block(
			'group',
			[
				'className' => 'canada-card',
				'style'     => [
					'background' => [
						'backgroundImage' => [
							'url'    => $photo,
							'source' => 'file',
							'title'  => 'Toronto skyline',
						],
						'backgroundSize'  => 'cover',
					],
				],
				'layout'    => [ 'type' => 'default' ],
			],
			'<div class="wp-block-group canada-card">' . implode( "\n\n", array_merge( [ Markup::icon( 'maple', 'maple-icon', '44px' ) ], $this->column( $canada ) ) ) . '</div>'
		);
		$features = Markup::group( 'contact-features', array_map( $card, $this->elements( $this->find( 'tk-contact-features', $section ) ) ) );

		return Markup::section(
			'contact-cards',
			'section contact-section',
			'section--alt',
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container contact-bento', [ $title, $features ] ) ]
		);
	}

	private function video_hero( DOMElement $section ): string {
		$video = $this->one( './/video', $section );
		$copy  = [];

		foreach ( $this->elements( $this->find( 'vhero-copy', $section ) ) as $child ) {
			if ( 'h1' === $child->tagName ) {
				$copy[] = Markup::heading( 1, $this->inner( $child ) );
			} elseif ( 'p' === $child->tagName ) {
				$copy[] = Markup::paragraph( $this->inner( $child ), 'hero-lead' );
			} elseif ( $this->is( $child, 'wp-block-buttons' ) ) {
				$copy[] = Markup::buttons( array_map( [ $this, 'button' ], iterator_to_array( $this->xpath->query( './div/a', $child ), false ) ) );
			} elseif ( $this->is( $child, 'hero-trust' ) ) {
				$promises = array_map(
					fn ( DOMElement $item ) => Markup::group( '', [ Markup::paragraph( $this->without_icons( $this->inner( $this->one( './/p', $item ) ) ) ) ] ),
					$this->elements( $child )
				);
				$copy[]   = Markup::group( 'hero-trust', $promises );
			}
		}

		return Markup::section(
			'video-hero',
			'vhero',
			'',
			$section->getAttribute( 'id' ),
			[
				Markup::group( 'vhero-media', [ Markup::video( $this->one( './/source', $video )->getAttribute( 'src' ), $video->getAttribute( 'poster' ) ) ] ),
				Markup::group( 'container', [ Markup::group( 'vhero-copy', $copy ) ] ),
			]
		);
	}

	private function stats( DOMElement $section ): string {
		$inner = $this->find( 'stats-inner', $section );
		$stats = [];

		foreach ( $this->elements( $inner ) as $stat ) {
			$number = $this->inner( $this->one( './/p', $this->find( 'stat-num', $stat ) ) );
			$number = preg_replace( '/<span data-count="([\d.]+)">[^<]*<\/span>/', '<span class="count">$1</span>', $number );
			$parts  = [ Markup::paragraph( $number, 'stat-num' ) ];

			foreach ( $this->xpath->query( './p', $stat ) as $p ) {
				$parts[] = Markup::paragraph( $this->inner( $p ) );
			}

			$stats[] = Markup::group( 'stat', $parts );
		}

		return Markup::section(
			'stats',
			'stats stats--after',
			'',
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ Markup::group( $this->join( 'stats-inner', $this->reveal( $inner ) ), $stats ) ] ) ],
			[ 'aria-label' => 'Key facts' ]
		);
	}

	private function hardness_map( DOMElement $section ): string {
		[ $text, $side ] = $this->elements( $this->find( 'hardness-grid', $section ) );
		$copy            = [];

		foreach ( $this->elements( $text ) as $child ) {
			if ( 'h2' === $child->tagName ) {
				$copy[] = Markup::heading( 2, $this->inner( $child ) );
			} elseif ( 'p' === $child->tagName ) {
				$copy[] = Markup::paragraph( $this->inner( $child ), $this->semantic( $child ) );
			}
		}

		$regions = array_map(
			fn ( DOMElement $row ) => '<strong>' . $this->inner( $this->one( './dt', $row ) ) . '</strong> <em>' . $this->inner( $this->one( './dd', $row ) ) . '</em>',
			$this->elements( $this->one( './/dl', $text ) )
		);
		$copy[]  = Markup::list( $regions, 'hardness-list' );
		$map     = [];

		foreach ( $this->xpath->query( './/figure', $side ) as $figure ) {
			$map[] = $this->image( $figure, $this->is( $figure, 'map-light' ) ? 'map-light' : 'map-dark' );
		}

		$pins  = array_map( [ $this, 'outer' ], $this->all( 'pin', $side ) );
		$map[] = Markup::html( "<div class=\"pins\" aria-hidden=\"true\">\n" . implode( "\n", $pins ) . "\n</div>" );

		return Markup::section(
			'hardness-map',
			'section section--dark hardness',
			'',
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container hardness-grid',
					[ Markup::group( $this->reveal( $text ), $copy ), Markup::group( $this->reveal( $side ), [ Markup::group( 'hardness-map', $map ) ] ) ]
				),
			]
		);
	}

	private function smart_models( DOMElement $section ): string {
		$models = $this->find( 'models', $section );
		$cards  = [];

		foreach ( $this->elements( $models ) as $card ) {
			$body    = $this->find( 'model-body', $card );
			$cards[] = Markup::group(
				$this->join( 'model-card', $this->is( $card, 'model-card--premium' ) ? 'model-card--premium' : 'model-card--standard' ),
				[
					$this->image( $this->one( './/figure', $card ), '' ),
					Markup::group( 'model-body', [ Markup::heading( 3, $this->inner( $this->one( './/h3', $body ) ) ), Markup::list( $this->items( $this->one( './/ul', $body ) ) ) ] ),
				]
			);
		}

		return Markup::section(
			'smart-models',
			'section smart',
			'',
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ) ] ), Markup::group( $this->join( 'models', $this->reveal( $models ) ), $cards ) ]
		);
	}

	private function calculator( DOMElement $section ): string {
		$widget = $this->one( './/*[@data-calc]', $section );
		$widget->setAttribute( 'class', $this->join( 'calc', $this->reveal( $widget ) ) );
		$widget->removeAttribute( 'data-reveal' );
		$widget->removeAttribute( 'data-calc' );

		$arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
		$html  = preg_replace( '/<span data-icon="arrow">\s*<\/span>/', $arrow, $this->document->saveHTML( $widget ) );
		// The HTML parser lower-cases the SVG names that are case sensitive.
		$html = str_replace( [ 'viewbox=', 'lineargradient' ], [ 'viewBox=', 'linearGradient' ], $html );

		return Markup::section(
			'sizing-calculator',
			'section calculator-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::html( $html ) ] ) ]
		);
	}

	private function compare(): string {
		return self::comparison();
	}

	/**
	 * The comparison section. It was redesigned after the first conversion, so the old table is replaced by this
	 * content instead of being carried over.
	 */
	public static function comparison(): string {
		$points = static fn ( string $kind, array $items ) => Markup::list( $items, "vs-points vs-points--$kind" );
		$column = static fn ( string $side, string $label, array $lists, string $reveal ) => Markup::group(
			"vs-column vs-column--$side reveal reveal--$reveal",
			array_merge( [ Markup::heading( 3, $label, 'screen-reader-text' ) ], $lists )
		);

		$tank     = $column(
			'tank',
			'Traditional tank water heater',
			[
				$points(
					'cons',
					[
						'Wastes $200+ in energy every year',
						'Takes up 16+ sq. ft. of floor space',
						'Limited hot water—runs out in 20 min',
						'Shorter lifespan: 8–12 years',
						'Risk of tank failure and flooding',
					]
				),
				$points( 'pros', [ 'Lower initial purchase cost' ] ),
			],
			'left'
		);
		$picture  = Markup::image(
			get_theme_file_uri( 'assets/images/tankless/tank-vs-tankless.webp' ),
			'The Tankless wall-mounted unit in front of a traditional tank water heater, showing the difference in size',
			'vs-combined reveal reveal--zoom'
		);
		$tankless = $column(
			'tankless',
			'The Tankless',
			[
				$points(
					'pros',
					[
						'Save 30–50% on energy bills',
						'Compact wall-mount—saves space',
						'Unlimited hot water supply',
						'Long-lasting: 20+ years',
						'Smart home compatible',
					]
				),
			],
			'right'
		);

		return Markup::section(
			'compare',
			'section vs-section',
			'',
			'compare',
			[
				Markup::group(
					'container',
					[
						Markup::heading( 2, 'Why Choosing Tankless Over Traditional Tank Water Heaters Is The Smart Move', 'vs-title reveal' ),
						Markup::group( 'vs-compare', [ $tank, $picture, $tankless ] ),
					]
				),
			]
		);
	}

	private function why_choose( DOMElement $section ): string {
		$cards = [];

		foreach ( $this->elements( $this->find( 'why-grid', $section ) ) as $card ) {
			$content = [];

			foreach ( $this->elements( $card ) as $part ) {
				$icon = $this->xpath->query( './span[@data-icon]', $part )->item( 0 );

				if ( $icon instanceof DOMElement ) {
					$content[] = Markup::icon( $icon->getAttribute( 'data-icon' ), 'why-icon', '40px' );
				} elseif ( 'h3' === $part->tagName ) {
					$content[] = Markup::heading( 3, $this->inner( $part ) );
				} elseif ( 'ol' === $part->tagName ) {
					$content[] = Markup::list( $this->items( $part ), '', true );
				} elseif ( 'figure' === $part->tagName ) {
					$content[] = $this->image( $part, '' );
				} else {
					$content[] = Markup::paragraph( $this->inner( $part ) );
				}
			}

			preg_match( '/why-card--[a-z]+/', $card->getAttribute( 'class' ), $variant );
			$cards[] = Markup::group( $this->join( 'why-card', $variant[0] ?? '' ), $content );
		}

		return Markup::section(
			'why-choose',
			'section why',
			'',
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::group( 'why-grid', $cards ) ] ) ]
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
			if ( $this->find( 'benefit', $child ) ) {
				$columns[] = $this->benefits( $child );
			} elseif ( 'figure' === $child->tagName ) {
				$frame     = $this->is( $child, 'photo-frame' ) ? 'photo-frame' : $this->join( 'media-frame', $this->is( $child, 'media-frame--square' ) ? 'media-frame--square' : '' );
				$columns[] = $this->image( $child, $this->join( $frame, $this->reveal( $child ) ) );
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

	private function feature_cards( DOMElement $section ): string {
		$cards = [];

		foreach ( $this->elements( $this->find( 'grid', $section ) ) as $card ) {
			$tile = $this->elements( $card )[0];
			$text = [];

			foreach ( array_slice( $this->elements( $card ), 1 ) as $part ) {
				$text[] = 'h3' === $part->tagName ? Markup::heading( 3, $this->inner( $part ) ) : Markup::paragraph( $this->inner( $part ) );
			}

			$cards[] = Markup::group(
				$this->join( 'card', $this->reveal( $card ), $this->delay( $card ) ),
				array_merge( [ Markup::icon( $this->icon_name( $tile ), $this->tile( $tile ) ) ], $text )
			);
		}

		return Markup::section( 'icon-cards', 'section icon-cards-section', $this->variants( $section ), $section->getAttribute( 'id' ), [ Markup::group( 'container grid grid-2', $cards ) ] );
	}

	private function task_table( DOMElement $section ): string {
		$table = $this->one( './/table', $section );
		$rows  = [];

		foreach ( [ 'thead', 'tbody' ] as $part ) {
			foreach ( $this->xpath->query( "./$part/tr", $table ) as $row ) {
				$rows[ $part ][] = array_map(
					function ( DOMElement $cell ): string {
						$tag   = $cell->tagName;
						$scope = 'th' === $tag && $cell->hasAttribute( 'scope' ) ? ' scope="' . $cell->getAttribute( 'scope' ) . '"' : '';

						return "<$tag$scope>" . $this->inner( $cell ) . "</$tag>";
					},
					$this->elements( $row )
				);
			}
		}

		$class = $this->join( 'compare table-wrap', $this->reveal( $this->find( 'table-wrap', $section ) ) );

		return Markup::section(
			'task-table',
			'section task-table-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::table( $rows, $class ) ] ) ]
		);
	}

	private function video_showcase( DOMElement $section ): string {
		$box     = $this->find( 'video-showcase', $section );
		$video   = $this->one( './/video', $box );
		$caption = $this->find( 'video-caption', $box );
		$text    = '<strong>' . $this->inner( $this->one( './strong', $caption ) ) . '</strong><small>' . $this->inner( $this->one( './small', $caption ) ) . '</small>';

		return Markup::section(
			'video-showcase',
			'section video-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container',
					[
						$this->section_head( $section ),
						Markup::group(
							$this->join( 'video-showcase', $this->reveal( $box ) ),
							[
								Markup::video( $this->one( './/source', $video )->getAttribute( 'src' ), $video->getAttribute( 'poster' ) ),
								Markup::paragraph( $text, 'video-caption' ),
							]
						),
					]
				),
			]
		);
	}

	private function cta_band( DOMElement $section ): string {
		$band               = $this->find( 'cta-band', $section );
		[ $copy, $actions ] = $this->elements( $band );
		$links              = iterator_to_array( $this->xpath->query( './/a', $actions ), false );

		return Markup::section(
			'cta-band',
			'section cta-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container',
					[
						Markup::group(
							$this->join( 'cta-band', $this->reveal( $band ) ),
							[ Markup::group( 'cta-copy', $this->column( $copy ) ), Markup::buttons( array_map( [ $this, 'button' ], $links ) ) ]
						),
					]
				),
			]
		);
	}

	private function about_hero( DOMElement $section ): string {
		[ $title, $intro ] = $this->elements( $this->find( 'about-two', $section ) );
		[ $sub, $text ]    = $this->elements( $intro );
		$links             = iterator_to_array( $this->xpath->query( './/a', $this->find( 'about-actions', $section ) ), false );

		return Markup::section(
			'about-hero',
			'hero hero--sub about-hero',
			'',
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container',
					[
						Markup::group(
							'about-two',
							[
								Markup::heading( 1, $this->inner( $title ) ),
								Markup::group( '', [ Markup::heading( 2, $this->inner( $sub ), 'about-sub' ), Markup::paragraph( $this->inner( $text ) ) ] ),
							]
						),
						$this->image( $this->find( 'about-banner', $section ), 'about-banner' ),
						Markup::buttons( array_map( [ $this, 'button' ], $links ), 'about-actions btn-compact' ),
					]
				),
			]
		);
	}

	private function about_story( DOMElement $section ): string {
		[ $title, $text ] = $this->elements( $this->find( 'about-two', $section ) );

		return Markup::section(
			'about-story',
			'section about-story',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container about-two',
					[
						Markup::heading( 2, $this->inner( $title ), $this->reveal( $title ) ),
						Markup::paragraph( $this->inner( $text ), $this->join( $this->reveal( $text ), $this->delay( $text ) ) ),
					]
				),
			]
		);
	}

	private function about_mission( DOMElement $section ): string {
		$box   = $this->find( 'about-mission', $section );
		$parts = [];

		foreach ( $this->elements( $box ) as $child ) {
			if ( 'h2' === $child->tagName ) {
				$parts[] = Markup::heading( 2, $this->inner( $child ) );
			} elseif ( 'p' === $child->tagName ) {
				$parts[] = Markup::paragraph( $this->inner( $child ), $this->semantic( $child ) );
			} else {
				$pillars = array_map(
					fn ( DOMElement $item ) => Markup::group(
						'about-pillar',
						[
							Markup::icon( $this->icon_name( $this->find( 'icon-tile', $item ) ), 'icon-tile', '48px' ),
							Markup::heading( 3, $this->inner( $this->one( './/h3', $item ) ) ),
						]
					),
					$this->elements( $child )
				);
				$parts[] = Markup::group( 'about-pillars', $pillars );
			}
		}

		return Markup::section(
			'about-mission',
			'section about-mission-section',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ Markup::group( $this->join( 'about-mission', $this->reveal( $box ) ), $parts ) ] ) ]
		);
	}

	private function difference( DOMElement $section ): string {
		[ $left, $list ] = $this->elements( $this->find( 'about-two--top', $section ) );
		$items           = array_map(
			fn ( DOMElement $item ) => Markup::group(
				'about-usp',
				[
					$this->image( $this->one( './/figure', $item ), 'about-usp-icon' ),
					Markup::heading( 3, $this->inner( $this->one( './/h3', $item ) ) ),
					Markup::paragraph( $this->inner( $this->one( './/p', $item ) ) ),
				]
			),
			$this->elements( $list )
		);

		return Markup::section(
			'about-difference',
			'section about-difference',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[
				Markup::group(
					'container about-two about-two--top',
					[
						Markup::group(
							$this->reveal( $left ),
							[
								Markup::heading( 2, $this->inner( $this->one( './h2', $left ) ) ),
								$this->image( $this->one( './figure', $left ), 'about-photo' ),
							]
						),
						Markup::group( $this->join( 'about-usps', $this->reveal( $list ) ), $items ),
					]
				),
			]
		);
	}

	private function about_reviews( DOMElement $section ): string {
		$cards = [];

		foreach ( $this->all( 'about-review', $section ) as $review ) {
			$stars = count( $this->all( 'about-stars', $review ) ) ? $this->xpath->query( './/*[contains(@class, "about-stars")]//*[@data-icon="star"]', $review )->length : 0;
			$stars = $stars - $this->xpath->query( './/*[contains(@class, "is-empty")]//*[@data-icon="star"]', $review )->length;

			$cards[] = Markup::group(
				$this->join( 'card about-review', $this->reveal( $review ) ),
				[
					Markup::group(
						'about-author',
						[
							Markup::image( $this->one( './/img', $review )->getAttribute( 'src' ), '' ),
							Markup::paragraph( '<strong>' . $this->inner( $this->one( './/strong', $review ) ) . '</strong><small>' . $this->inner( $this->one( './/small', $review ) ) . '</small>' ),
						]
					),
					Markup::image( get_theme_file_uri( "assets/images/tankless/stars-$stars.svg" ), "$stars out of 5 stars", 'about-stars' ),
					Markup::quote( $this->inner( $this->one( './/blockquote', $review ) ) ),
				]
			);
		}

		return Markup::section(
			'about-reviews',
			'section about-reviews',
			$this->variants( $section ),
			$section->getAttribute( 'id' ),
			[ Markup::group( 'container', [ $this->section_head( $section ), Markup::group( 'grid grid-3', $cards ) ] ) ]
		);
	}

	/* ---------- Parts ---------- */

	/** The name of the icon in an icon tile: its placeholder's name, or the shape of its inline SVG. */
	private function icon_name( DOMElement $tile ): string {
		$named = $this->xpath->query( './/*[@data-icon]', $tile )->item( 0 );

		if ( $named instanceof DOMElement ) {
			return $named->getAttribute( 'data-icon' );
		}

		$shapes = [
			'M13 2 3 14h'  => 'power',
			'M9 8h6M9 12'  => 'breaker',
			'M12 2c3 4.5'  => 'gas',
			'M8 21h8'      => 'display',
			'M3 12h18M3'   => 'intake',
			'M10.3 3.9 1'  => 'warning',
			'M18.2 8.4a5'  => 'infinity',
			'M19.4 15a1.7' => 'settings',
			'M12 1v22'     => 'dollar',
			'M12 2.7s7'    => 'droplet',
			'M12 22s8-4'   => 'shield-plain',
		];
		$markup = $this->document->saveHTML( $tile );

		foreach ( $shapes as $path => $name ) {
			if ( str_contains( $markup, $path ) ) {
				return $name;
			}
		}

		throw new \RuntimeException( 'Unknown card icon.' );
	}

	/** The classes of an icon tile, with its colour variant. */
	private function tile( DOMElement $tile ): string {
		return $this->join( 'icon-tile', $this->is( $tile, 'icon-tile--water' ) ? 'icon-tile--water' : '' );
	}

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
			} elseif ( $this->is( $child, 'feature-tiles' ) ) {
				$blocks[] = $this->feature_tiles( $child );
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

	private function feature_tiles( DOMElement $list ): string {
		$tiles = array_map(
			function ( DOMElement $item ): string {
				[ $icon, $text ] = $this->elements( $item );

				return Markup::group(
					'feature-tile',
					[
						Markup::icon( $this->one( './/*[@data-icon]', $icon )->getAttribute( 'data-icon' ), 'icon-tile', '44px' ),
						Markup::group( '', $this->column( $text ) ),
					]
				);
			},
			$this->elements( $list )
		);

		return Markup::group( 'feature-tiles', $tiles );
	}

	/** A grid of short benefits, each an icon beside a heading and text. */
	private function benefits( DOMElement $grid ): string {
		$benefits = array_map(
			function ( DOMElement $benefit ): string {
				[ $tile, $text ] = $this->elements( $benefit );

				return Markup::group(
					'benefit',
					[ Markup::icon( $this->icon_name( $tile ), $this->tile( $tile ), '44px' ), Markup::group( '', $this->column( $text ) ) ]
				);
			},
			$this->elements( $grid )
		);

		return Markup::group( $this->join( 'grid grid-2', $this->reveal( $grid ) ), $benefits );
	}

	/** The class that delays a reveal, replacing the `data-delay` attribute. */
	private function delay( DOMElement $element ): string {
		$delays = [
			'.05' => 'reveal--delay-1',
			'.08' => 'reveal--delay-2',
			'.1'  => 'reveal--delay-2',
			'.2'  => 'reveal--delay-3',
		];

		return $delays[ $this->data( $element, 'data-delay' ) ?? '' ] ?? '';
	}

	/** An element's own classes, without those WordPress or the importer added. */
	private function semantic( DOMElement $element ): string {
		return trim( preg_replace( '/\b(wp-block-\S+|tkmeta-\S+)/', '', $element->getAttribute( 'class' ) ) );
	}

	/** Text without the icon placeholders; CSS draws the icons. */
	private function without_icons( string $html ): string {
		return trim( preg_replace( '/\s*<span data-icon="[a-z-]+">\s*<\/span>/', '', $html ) );
	}

	/** An element with its tag, without source indentation. */
	private function outer( DOMNode $element ): string {
		return trim( preg_replace( '/\n\s*/', "\n", $this->document->saveHTML( $element ) ) );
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
