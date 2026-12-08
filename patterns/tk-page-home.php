<?php
/**
 * Title: Tankless Page: Home
 * Slug: tankless/tk-page-home
 * Description: The primary Home page from the static reference site.
 * Categories: tankless-pages, tankless
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1440
 *
 * @package Tankless\Theme
 */

use Tankless\Theme\Modules\Patterns\SyncedSections;
use Tankless\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home_html = Site::reference_markup( 'index-content.html' );
$home_sections = preg_split(
	'/(<!-- TANKLESS_(?:REVIEWS|UPDATES) -->)/',
	$home_html,
	-1,
	PREG_SPLIT_DELIM_CAPTURE
);

if ( false === $home_sections ) {
	throw new RuntimeException( 'Unable to split the primary homepage sections.' );
}

foreach ( $home_sections as $section ) {
	if ( '<!-- TANKLESS_REVIEWS -->' === $section ) {
		echo SyncedSections::block( 'tk-reviews' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup.
		continue;
	}

	if ( '<!-- TANKLESS_UPDATES -->' === $section ) {
		echo SyncedSections::block( 'tk-updates' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup.
		continue;
	}

	if ( '' !== trim( $section ) ) {
		echo "\n<!-- wp:html -->\n" . $section . "\n<!-- /wp:html -->\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Bundled, authored source-site markup.
	}
}

echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup.
