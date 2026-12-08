<?php
/**
 * Title: Tankless Page: Zero Maintenance
 * Slug: tankless/tk-page-maintenance
 * Description: The Zero Maintenance page from the static reference site.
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

$page_html = Site::reference_page_markup( 'maintenance.html' );
$sections  = explode( '<!-- TANKLESS_CTA -->', $page_html );

if ( 2 !== count( $sections ) ) {
	throw new RuntimeException( 'Unable to find the maintenance call-to-action marker.' );
}

foreach ( $sections as $index => $section ) {
	if ( '' !== trim( $section ) ) {
		echo "\n<!-- wp:html -->\n" . $section . "\n<!-- /wp:html -->\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Bundled, authored source-site markup.
	}

	if ( 0 === $index ) {
		echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup.
	}
}
