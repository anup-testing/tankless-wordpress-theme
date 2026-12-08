<?php
/**
 * One-time database update for the theme's rename from "aktheme" to "tankless".
 *
 * Back up the database first, then run from the WordPress folder (use the theme folder's current name in the path):
 *
 *     wp eval-file wp-content/themes/tankless/bin/rename-from-aktheme.php --skip-themes          (shows the changes)
 *     wp eval-file wp-content/themes/tankless/bin/rename-from-aktheme.php apply --skip-themes    (makes them)
 *
 * It updates the names stored by the code. Once the theme folder is wp-content/themes/tankless it also moves the folder
 * addresses, Site Editor data and theme settings, and activates it. Running it again changes nothing.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- One-off command line tool.

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

global $wpdb;

$apply = 'apply' === ( $args[0] ?? '' );

$moved = is_file( get_theme_root() . '/tankless/style.css' );

$report = static function ( string $what, int $count ) use ( $apply ): void {
	WP_CLI::log( sprintf( '%-8s %3d  %s', $apply ? 'changed' : 'to change', $count, $what ) );
};

// References to theme patterns and menu classes saved in content, revisions included.
$replacements = [
	'"slug":"aktheme/'  => '"slug":"tankless/',
	'"slug":"aktheme\/' => '"slug":"tankless\/',
	'ak-menu-'          => 'tankless-menu-',
	'[aktheme_year]'    => '[tankless_year]',
];

// Addresses of theme files.
if ( $moved ) {
	$replacements += [
		'themes/aktheme/'   => 'themes/tankless/',
		'themes\/aktheme\/' => 'themes\/tankless\/',
		'"theme":"aktheme"' => '"theme":"tankless"',
	];
}

foreach ( $replacements as $from => $to ) {
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_content LIKE %s", '%' . $wpdb->esc_like( $from ) . '%' ) );

	if ( $apply ) {
		foreach ( $ids as $id ) {
			// Direct update: saving through WordPress would filter the markup and add revisions.
			$wpdb->query( $wpdb->prepare( "UPDATE $wpdb->posts SET post_content = REPLACE(post_content, %s, %s) WHERE ID = %d", $from, $to, $id ) );
			clean_post_cache( (int) $id );
		}
	}

	$report( "posts containing $from", count( $ids ) );
}

// The old page importer (Home V2) also keeps image addresses as base64 inside "tkmeta-" class names, where the
// replacements above cannot see them. In block comments a "-" may be written as -.
if ( $moved ) {
	$count = 0;

	foreach ( $wpdb->get_results( "SELECT ID, post_content FROM $wpdb->posts WHERE post_content LIKE '%tkmeta-%'" ) as $row ) {
		$content = preg_replace_callback(
			'/tkmeta-((?:[A-Za-z0-9_-]|\\\\u002d)+)/',
			static function ( array $found ): string {
				$token = str_replace( '-', '-', $found[1] );
				$value = (string) base64_decode( strtr( $token, '-_', '+/' ) );

				if ( ! str_contains( $value, 'themes/aktheme/' ) ) {
					return $found[0];
				}

				$value = str_replace( 'themes/aktheme/', 'themes/tankless/', $value );

				return 'tkmeta-' . rtrim( strtr( base64_encode( $value ), '+/', '-_' ), '=' );
			},
			$row->post_content
		);

		if ( null !== $content && $content !== $row->post_content ) {
			++$count;

			if ( $apply ) {
				$wpdb->update( $wpdb->posts, [ 'post_content' => $content ], [ 'ID' => $row->ID ] );
				clean_post_cache( (int) $row->ID );
			}
		}
	}

	$report( 'posts with hidden theme addresses', $count );
}

$terms =[ [ 'wp_pattern_category', 'ak-shared', 'tankless-shared', 'Tankless: Shared Sections (reusable)' ] ];

// Site Editor data is tied to the theme folder by a term and by the global styles post name.
if ( $moved ) {
	$terms[] = [ 'wp_theme', 'aktheme', 'tankless', 'tankless' ];

	$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->posts WHERE post_name = 'wp-global-styles-aktheme'" );
	if ( $apply ) {
		$wpdb->update( $wpdb->posts, [ 'post_name' => 'wp-global-styles-tankless' ], [ 'post_name' => 'wp-global-styles-aktheme' ] );
	}
	$report( 'global styles post', $count );
}

foreach ( $terms as [ $taxonomy, $old, $new, $name ] ) {
	$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT t.term_id FROM $wpdb->terms t JOIN $wpdb->term_taxonomy tt USING (term_id) WHERE tt.taxonomy = %s AND t.slug = %s", $taxonomy, $old ) );

	if ( $id && $apply ) {
		$wpdb->update(
			$wpdb->terms,
			[
				'slug' => $new,
				'name' => $name,
			],
			[ 'term_id' => $id ]
		);
		clean_term_cache( $id, $taxonomy );
	}

	$report( "term $old", $id ? 1 : 0 );
}

$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $wpdb->postmeta WHERE meta_key = '_aktheme_section'" );
if ( $apply ) {
	$wpdb->update( $wpdb->postmeta, [ 'meta_key' => '_tankless_section' ], [ 'meta_key' => '_aktheme_section' ] ); // phpcs:ignore WordPress.DB.SlowDBQuery -- One-time update.
}
$report( 'synced section markers', $count );

// The 1200x630 image size, so existing thumbnails are not generated again.
$count = 0;
foreach ( $wpdb->get_col( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_wp_attachment_metadata' AND meta_value LIKE '%ak-featured%'" ) as $id ) {
	$data = wp_get_attachment_metadata( (int) $id, true );

	if ( isset( $data['sizes']['ak-featured'] ) ) {
		++$count;

		if ( $apply ) {
			$data['sizes']['tankless-featured'] = $data['sizes']['ak-featured'];
			unset( $data['sizes']['ak-featured'] );
			wp_update_attachment_metadata( (int) $id, $data );
		}
	}
}
$report( 'image size records', $count );

$options = [
	'aktheme_synced_sections'         => 'tankless_synced_sections',
	'aktheme_synced_sections_version' => 'tankless_synced_sections_version',
	'aktheme_menus_seeded'            => 'tankless_menus_seeded',
	'aktheme_allow_light_mode'        => 'tankless_allow_light_mode',
];

if ( $moved ) {
	$options['theme_mods_aktheme'] = 'theme_mods_tankless';
}

foreach ( $options as $old => $new ) {
	$exists = (bool) $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM $wpdb->options WHERE option_name = %s", $old ) );

	if ( $exists && $apply ) {
		// The old row holds the site's data, so it replaces anything already stored under the new name.
		$wpdb->delete( $wpdb->options, [ 'option_name' => $new ] );
		$wpdb->update( $wpdb->options, [ 'option_name' => $new ], [ 'option_name' => $old ] );
	}

	$report( "option $old", (int) $exists );
}

// Activate the renamed theme. Written directly so WordPress keeps the menus and settings moved above.
foreach ( $moved ? [ 'template', 'stylesheet' ] : [] as $option ) {
	$active = 'aktheme' === get_option( $option );

	if ( $active && $apply ) {
		update_option( $option, 'tankless' );
	}

	$report( "active $option", (int) $active );
}

if ( $apply ) {
	delete_site_transient( 'theme_roots' );
	delete_site_transient( 'update_themes' );
	// Pattern slugs are cached per theme.
	foreach ( wp_get_themes() as $theme ) {
		$theme->delete_pattern_cache();
	}

	wp_clean_themes_cache();
	wp_cache_flush();
	WP_CLI::success( 'Done. Clear any page cache.' );
} else {
	WP_CLI::log( 'Nothing was changed. Add "apply" to make these changes.' );
}

if ( ! $moved ) {
	WP_CLI::warning( 'The theme folder is still not "tankless". Rename it, then run this again.' );
}
