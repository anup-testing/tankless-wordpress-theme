<?php
/**
 * Title: Tankless Page: Home V2
 * Slug: tankless/tk-page-homev2
 * Description: The alternate black-only Home V2 page from the static reference site.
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

$homev2_html = Site::reference_markup( 'main-content.html' );
$homev2_sections = preg_split(
	'/(<!-- TANKLESS_(?:REVIEWS|UPDATES) -->)/',
	$homev2_html,
	-1,
	PREG_SPLIT_DELIM_CAPTURE
);

if ( false === $homev2_sections ) {
	throw new RuntimeException( 'Unable to split the Home V2 sections.' );
}

foreach ( $homev2_sections as $section ) {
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
