<?php
/**
 * Applies the Home page copy corrections of the homepage audit (bin/migration/home-audit-copy.json) to the saved Home
 * page and its synced patterns (the reviews and the recent posts).
 *
 * Run from the theme folder. It only reports what it would do unless `write` is given:
 *
 *   wp eval-file bin/fix-home-audit.php
 *   wp eval-file bin/fix-home-audit.php write
 *
 * Every pair is an exact text and its replacement, so a text already replaced is skipped and the script is safe to run
 * again. A revision of each post is kept; export the database first all the same.
 *
 * Not in it, because they need answers from the business first: the warranty claims and their terms, the offer, the
 * hardness map labels, the reviews, the smart-home claim and the Premium model's "instant" hot water.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- One-off command line tool.

defined( 'WP_CLI' ) || exit;

$write = in_array( 'write', $args, true );
$pairs = json_decode( (string) file_get_contents( __DIR__ . '/migration/home-audit-copy.json' ), true );

if ( ! is_array( $pairs ) ) {
	WP_CLI::error( 'The list of corrections could not be read.' );
}

$targets = [
	[ 'page', 'home' ],
	[ 'wp_block', 'trusted-reviews' ],
	[ 'wp_block', 'recent-updates' ],
];

foreach ( $targets as [ $type, $slug ] ) {
	$posts = get_posts(
		[
			'post_type'   => $type,
			'name'        => $slug,
			'post_status' => 'any',
			'numberposts' => 1,
		]
	);

	if ( ! $posts ) {
		WP_CLI::warning( "$type $slug not found" );
		continue;
	}

	$content = $posts[0]->post_content;
	$changed = 0;

	foreach ( $pairs as [ $old, $new ] ) {
		if ( str_contains( $content, $old ) ) {
			$content = str_replace( $old, $new, $content );
			++$changed;
		}
	}

	WP_CLI::log( "$slug: $changed corrections" );

	if ( $write && $changed ) {
		wp_update_post( wp_slash( [ 'ID' => $posts[0]->ID, 'post_content' => $content ] ) );
	}
}

WP_CLI::success( $write ? 'Written.' : 'Dry run: add `write` to save.' );
