<?php
/**
 * Data for bin/verify-blocks.js: the editor's script tags and the block markup to check, as JSON.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- Development tool.

use Tankless\Theme\Modules\Blocks\Defaults;

defined( 'WP_CLI' ) || exit;

ob_start();
wp_scripts()->do_items( [ 'wp-polyfill', 'wp-blocks', 'wp-block-editor', 'wp-block-library', 'wp-format-library' ] );
$scripts = ob_get_clean();

$names = [];

foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
	if ( str_starts_with( $name, 'tankless/' ) ) {
		$names[] = $name;
	}
}

$theme_scripts = [];

foreach ( $names as $name ) {
	foreach ( WP_Block_Type_Registry::get_instance()->get_registered( $name )->editor_script_handles as $handle ) {
		$theme_scripts[] = wp_scripts()->registered[ $handle ]->src;
	}
}

$contents = [];

foreach ( ( new Defaults() )->all( $names ) as $name => $markup ) {
	if ( '' !== $markup ) {
		$contents[ "default: $name" ] = $markup;
	}
}

if ( 'all' === ( $args[0] ?? '' ) ) {
	foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
		if ( str_starts_with( $pattern['name'], 'tankless/' ) ) {
			$contents[ "pattern: {$pattern['name']}" ] = $pattern['content'];
		}
	}

	foreach ( get_posts( [ 'post_type' => [ 'page', 'post', 'wp_block' ], 'numberposts' => -1, 'post_status' => 'publish' ] ) as $post ) {
		$contents[ "$post->post_type: $post->post_name" ] = $post->post_content;
	}
}

echo wp_json_encode(
	[
		'home'     => home_url(),
		'scripts'  => $scripts . '<script>window.themeScripts = ' . wp_json_encode( $theme_scripts ) . ';</script>',
		'contents' => (object) $contents,
	]
);
