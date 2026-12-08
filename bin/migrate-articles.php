<?php
/**
 * Breaks the text of blog articles up with the blocks the article design styles (`src/blocks-shared/design/_article.scss`):
 *
 * - "The Tankless Solution:" and the paragraph after it become a callout card, in the first section only; the later
 *   answers lose the repeated label and stay plain paragraphs.
 * - An "advantage" box with three points follows the first paragraph.
 * - The FAQs become an accordion of Details blocks.
 * - "Final Thoughts" ends with a "Book a Consultation" button.
 *
 * Run from the theme folder. It only reports what it would do unless `write` is given:
 *
 *   wp eval-file bin/migrate-articles.php
 *   wp eval-file bin/migrate-articles.php write
 *   wp eval-file bin/migrate-articles.php how-do-tankless-water-heaters-work write   (one post, by slug)
 *
 * Every step is skipped when the article has its result already, so it is safe to run again. A revision of each post is
 * kept; export the database first all the same.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- One-off command line tool.

defined( 'WP_CLI' ) || exit;

$write = in_array( 'write', $args, true );
$slugs = array_values( array_diff( $args, [ 'write' ] ) );

/**
 * The visible text of a block's HTML.
 */
$text = static fn ( string $html ): string => trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) );

/**
 * Blocks from markup.
 *
 * @return array<int, array<string, mixed>>
 */
$blocks_of = static fn ( string $markup ): array => array_values(
	array_filter( parse_blocks( $markup ), static fn ( array $block ): bool => null !== $block['blockName'] )
);

$paragraph = static fn ( string $html, string $class = '' ): string => '<!-- wp:paragraph' . ( $class ? ' {"className":"' . $class . '"}' : '' ) . " -->\n<p" . ( $class ? ' class="' . $class . '"' : '' ) . ">$html</p>\n<!-- /wp:paragraph -->";

$heading = static fn ( string $html, int $level = 3, string $class = '' ): string => '<!-- wp:heading' . ( 2 === $level ? '' : ' {"level":' . $level . '}' ) . ( $class ? ' {"className":"' . $class . '"}' : '' ) . " -->\n<h$level class=\"wp-block-heading" . ( $class ? " $class" : '' ) . "\">$html</h$level>\n<!-- /wp:heading -->";

$callout = static function ( string $body ) use ( $heading ): string {
	return '<!-- wp:group {"className":"article-callout","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group article-callout">' . $heading( 'The Tankless Solution', 3 ) . "\n\n" . $body . '</div>' . "\n<!-- /wp:group -->";
};

$advantage = static function ( string $link ) use ( $paragraph, $heading ): string {
	$item = static fn ( string $key, string $label ): string => '<!-- wp:group {"className":"article-advantage__item article-advantage__item--' . $key . '","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group article-advantage__item article-advantage__item--' . $key . '">' . $paragraph( $label ) . '</div>' . "\n<!-- /wp:group -->";

	return '<!-- wp:group {"className":"article-advantage","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group article-advantage">'
		. $paragraph( 'The Tankless advantage', 'article-advantage__tag' ) . "\n\n"
		. $heading( 'Less Upkeep. More Comfort. Less Hassle.', 3, '' ) . "\n\n"
		. $paragraph( 'Enjoy dependable hot water without the routine maintenance associated with traditional tank water heaters.' ) . "\n\n"
		. '<!-- wp:group {"className":"article-advantage__items","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group article-advantage__items">'
		. $item( 'tune', 'No Annual Tune-Ups' ) . "\n\n" . $item( 'drain', 'No Tank Draining' ) . "\n\n" . $item( 'rod', 'No Anode Rod' )
		. '</div>' . "\n<!-- /wp:group -->\n\n"
		. $paragraph( 'Less maintenance. Fewer service visits. More peace of mind.', 'article-advantage__note' ) . "\n\n"
		. $paragraph( '<a href="' . esc_url( $link ) . '">How our scale protection works →</a>', 'article-advantage__link' )
		. '</div>' . "\n<!-- /wp:group -->";
};

$button = static function ( string $url ): string {
	return '<!-- wp:buttons -->' . "\n"
		. '<div class="wp-block-buttons"><!-- wp:button {"className":"btn btn--primary"} -->' . "\n"
		. '<div class="wp-block-button btn btn--primary"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">Book a Consultation</a></div>' . "\n"
		. '<!-- /wp:button --></div>' . "\n<!-- /wp:buttons -->";
};

$faq = static function ( array $pairs ): string {
	$items = array_map(
		static fn ( array $pair ): string => '<!-- wp:details {"className":"article-faq-item"} -->' . "\n"
			. '<details class="wp-block-details article-faq-item"><summary>' . $pair[0] . '</summary>' . $pair[1] . '</details>' . "\n<!-- /wp:details -->",
		$pairs
	);

	return '<!-- wp:group {"className":"article-faq","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group article-faq">' . implode( "\n\n", $items ) . '</div>' . "\n<!-- /wp:group -->";
};

$maintenance = get_page_by_path( 'maintenance' );
$maintenance_url = $maintenance ? wp_make_link_relative( (string) get_permalink( $maintenance ) ) : '/';
$contact         = get_page_by_path( 'contact-us' );
$contact_url     = $contact ? wp_make_link_relative( (string) get_permalink( $contact ) ) : '/';

$posts = get_posts(
	[
		'post_type'      => 'post',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'name'           => 1 === count( $slugs ) ? $slugs[0] : '',
	]
);

foreach ( $posts as $post ) {
	if ( $slugs && ! in_array( $post->post_name, $slugs, true ) ) {
		continue;
	}

	$blocks  = $blocks_of( $post->post_content );
	$content = $post->post_content;
	$out     = [];
	$done    = [];
	$count   = count( $blocks );

	for ( $i = 0; $i < $count; $i++ ) {
		$block = $blocks[ $i ];
		$name  = $block['blockName'];
		$html  = $block['innerHTML'] ?? '';
		$label = $text( $html );

		// The first paragraph is followed by the advantage box.
		if ( ! $out && ! str_contains( $content, 'article-advantage' ) ) {
			$out[]  = serialize_block( $block );
			$out[]  = $advantage( $maintenance_url );
			$done[] = 'advantage';
			continue;
		}

		// "The Tankless Solution:" and its paragraph.
		if ( 'core/paragraph' === $name && preg_match( '/^The Tankless Solution:?$/i', $label ) && isset( $blocks[ $i + 1 ] ) && 'core/paragraph' === $blocks[ $i + 1 ]['blockName'] ) {
			// Only the first answer gets the box; the others are plain paragraphs, so the box isn't repeated.
			$boxed  = in_array( 'callout', $done, true ) || str_contains( $content, 'article-callout' );
			$out[]  = $boxed ? serialize_block( $blocks[ $i + 1 ] ) : $callout( serialize_block( $blocks[ $i + 1 ] ) );
			$done[] = $boxed ? 'plain answer' : 'callout';
			++$i;
			continue;
		}

		// The FAQs: question headings with their answers.
		if ( 'core/heading' === $name && preg_match( '/^(FAQs?|Frequently Asked Questions)$/i', $label ) ) {
			$pairs = [];
			$j     = $i + 1;

			while ( isset( $blocks[ $j ] ) && 'core/heading' === $blocks[ $j ]['blockName'] && 3 === ( $blocks[ $j ]['attrs']['level'] ?? 2 ) ) {
				$question = $text( $blocks[ $j ]['innerHTML'] );
				$answer   = [];
				++$j;

				while ( isset( $blocks[ $j ] ) && 'core/paragraph' === $blocks[ $j ]['blockName'] ) {
					$answer[] = serialize_block( $blocks[ $j ] );
					++$j;
				}

				$pairs[] = [ esc_html( $question ), implode( "\n\n", $answer ) ];
			}

			if ( $pairs ) {
				$block['innerHTML']       = '<h2 class="wp-block-heading">Frequently Asked Questions</h2>';
				$block['innerContent']    = [ $block['innerHTML'] ];
				$out[]                    = serialize_block( $block );
				$out[]                    = $faq( $pairs );
				$done[]                   = 'faq';
				$i                        = $j - 1;
				continue;
			}
		}

		$out[] = serialize_block( $block );

		// "Final Thoughts" ends with a button after its last paragraph.
		if ( 'core/heading' === $name && preg_match( '/^Final Thoughts$/i', $label ) && ! str_contains( $content, 'Book a Consultation' ) ) {
			$j = $i + 1;

			while ( isset( $blocks[ $j ] ) && 'core/paragraph' === $blocks[ $j ]['blockName'] ) {
				$out[] = serialize_block( $blocks[ $j ] );
				++$j;
			}

			$out[]  = $button( $contact_url );
			$done[] = 'button';
			$i      = $j - 1;
		}
	}

	if ( ! $done ) {
		WP_CLI::log( "$post->post_name: nothing to do" );
		continue;
	}

	$summary = [];

	foreach ( array_count_values( $done ) as $step => $times ) {
		$summary[] = "{$step} x{$times}";
	}

	WP_CLI::log( "{$post->post_name}: " . implode( ', ', $summary ) );

	if ( $write ) {
		wp_update_post(
			wp_slash(
				[
					'ID'           => $post->ID,
					'post_content' => implode( "\n\n", $out ),
				]
			)
		);
	}
}

WP_CLI::success( $write ? 'Written.' : 'Dry run: add `write` to save.' );
