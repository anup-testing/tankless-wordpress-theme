<?php
/**
 * Rebuilds page sections as `tankless/*` section blocks, keeping the text that is in the database now.
 *
 * Run from the theme folder. It only reports what it would do unless `write` is given:
 *
 *   wp eval-file bin/migrate-content.php installation
 *   wp eval-file bin/migrate-content.php installation write
 *   wp eval-file bin/migrate-content.php cta-free-quote write            (a synced pattern)
 *   wp eval-file bin/migrate-content.php how-do-tankless-water-heaters-work write   (a blog post)
 *   wp eval-file bin/migrate-content.php installation out=/tmp/preview   (writes the result to <dir>/<slug>.html)
 *
 * Sections already converted are left as they are, so it is safe to run again. A revision of each page is kept; export
 * the database first all the same.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- One-off command line tool.

use Tankless\Theme\Bin\SectionMigrator;

defined( 'WP_CLI' ) || exit;

require __DIR__ . '/migration/Markup.php';
require __DIR__ . '/migration/SectionMigrator.php';

$write = in_array( 'write', $args, true );
$out   = '';
$slugs = [];

foreach ( array_diff( $args, [ 'write' ] ) as $arg ) {
	if ( str_starts_with( $arg, 'out=' ) ) {
		$out = substr( $arg, 4 );
	} else {
		$slugs[] = $arg;
	}
}

if ( ! $slugs ) {
	WP_CLI::error( 'Name at least one page, e.g. `wp eval-file bin/migrate-content.php installation`.' );
}

// The command line has no user, so without this saving would strip markup an administrator may use.
kses_remove_filters();

foreach ( $slugs as $slug ) {
	// A page, a synced pattern (such as `cta-free-quote`) or a blog post.
	$page = get_page_by_path( $slug, OBJECT, [ 'page', 'wp_block', 'post' ] );

	if ( ! $page ) {
		WP_CLI::warning( "No page or synced pattern named '$slug'." );
		continue;
	}

	$migrator = new SectionMigrator();
	// A blog post keeps its blocks; only the class of its cover image is renamed to the design's.
	$content = 'post' === $page->post_type
		? str_replace( 'tk-post-cover', 'post-cover', $page->post_content )
		: $migrator->migrate( $page->post_content );

	foreach ( $migrator->log as $line ) {
		WP_CLI::log( "$slug: $line" );
	}

	if ( $out ) {
		wp_mkdir_p( $out );
		file_put_contents( "$out/$slug.html", $content );
	}

	if ( $content === $page->post_content ) {
		WP_CLI::log( "$slug: nothing to change." );
		continue;
	}

	if ( $migrator->failed ) {
		WP_CLI::warning( "$slug: not saved, because some text would be lost (see above)." );
		continue;
	}

	if ( ! $write ) {
		WP_CLI::log( "$slug: dry run, not saved." );
		continue;
	}

	if ( post_type_supports( $page->post_type, 'revisions' ) ) {
		wp_save_post_revision( $page->ID );
	}
	$result = wp_update_post( wp_slash( [ 'ID' => $page->ID, 'post_content' => $content ] ), true );

	if ( is_wp_error( $result ) ) {
		WP_CLI::error( "$slug: " . $result->get_error_message() );
	}

	WP_CLI::success( "$slug: saved." );
}
