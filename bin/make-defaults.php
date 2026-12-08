<?php
/**
 * Writes each block's default.html (the content of a newly inserted block) from the first section of that block on a
 * converted page. Blocks that already have one are left alone unless `force` is given.
 *
 *   wp eval-file bin/make-defaults.php installation repair [force]
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- Development tool.

defined( 'WP_CLI' ) || exit;

$force = in_array( 'force', $args, true );
$done  = [];

foreach ( array_diff( $args, [ 'force' ] ) as $slug ) {
	// A page, or a synced pattern.
	$page = get_page_by_path( $slug, OBJECT, [ 'page', 'wp_block' ] );

	if ( ! $page ) {
		WP_CLI::warning( "No page or synced pattern named '$slug'." );
		continue;
	}

	foreach ( parse_blocks( $page->post_content ) as $block ) {
		if ( ! str_starts_with( (string) $block['blockName'], 'tankless/' ) ) {
			continue;
		}

		$name  = substr( $block['blockName'], strlen( 'tankless/' ) );
		$found = glob( getcwd() . "/src/blocks/*/$name/block.json" );

		if ( ! $found || isset( $done[ $name ] ) ) {
			continue;
		}

		$done[ $name ] = true;
		$file          = dirname( $found[0] ) . '/default.html';

		if ( is_file( $file ) && ! $force ) {
			continue;
		}

		$inner = implode( "\n\n", array_map( 'serialize_block', $block['innerBlocks'] ) );
		$inner = str_replace( get_theme_file_uri( 'assets/images/tankless/' ), '{{URL:', $inner );
		$inner = preg_replace( '/\{\{URL:([a-z0-9._-]+)/i', '{{URL:$1}}', $inner );

		// Links to pages of the site become tokens, so a new block links to this site wherever it is installed.
		$inner = preg_replace_callback(
			'/href="' . preg_quote( home_url( '/' ), '/' ) . '([a-z0-9-]*)\/?"/',
			static fn ( array $match ) => 'href="{{PAGE:' . $match[1] . '}}"',
			$inner
		);

		file_put_contents( $file, $inner . "\n" );
		WP_CLI::log( "$name: " . strlen( $inner ) . ' bytes' );
	}
}
