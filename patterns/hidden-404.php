<?php
/**
 * Title: Tankless: Page not found
 * Slug: tankless/hidden-404
 * Description: The 404 page.
 * Categories: tankless
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Tankless\Theme
 */

use Tankless\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:tankless/sub-hero {"className":"hero\u002d\u002dplain"} -->
<section class="wp-block-tankless-sub-hero alignfull hero hero--sub hero--plain"><!-- wp:group {"className":"container contact-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group container contact-narrow"><!-- wp:paragraph -->
<p><span class="eyebrow">404</span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Page not found', 'tankless' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero-lead"} -->
<p class="hero-lead"><?php esc_html_e( 'This page could not be found. Try a search, or go back to the home page.', 'tankless' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'tankless' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the blog', 'tankless' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'tankless' ); ?>"} /-->

<!-- wp:buttons {"className":"btn-row btn-compact"} -->
<div class="wp-block-buttons btn-row btn-compact"><!-- wp:button {"className":"btn btn\u002d\u002dprimary"} -->
<div class="wp-block-button btn btn--primary"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( Site::url() ); ?>"><?php esc_html_e( 'Back to the home page', 'tankless' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/sub-hero -->
