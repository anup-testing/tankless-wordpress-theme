<?php
/**
 * Title: CTA: Free Quote
 * Slug: tankless/tk-cta
 * Description: The source of the synced pattern "CTA: Free Quote" (Patterns > My patterns), which the theme creates once; edit that one and it changes on every page.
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
<!-- wp:tankless/quote-cta -->
<section class="wp-block-tankless-quote-cta alignfull section section--dark quote-cta" id="contact"><!-- wp:group {"className":"container quote-card reveal","layout":{"type":"default"}} -->
<div class="wp-block-group container quote-card reveal"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"quote-card__media"} -->
<figure class="wp-block-image size-full quote-card__media"><img src="<?php echo esc_url( Site::image( 'tankless-pedestal.webp' ) ); ?>" alt="The Tankless unit on a lit pedestal"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"quote-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group quote-card__body"><!-- wp:paragraph -->
<p><span class="eyebrow">Free quote</span></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Ready to lose the tank?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero-lead"} -->
<p class="hero-lead">Tell us a little about your home. A specialist will get back to you within one business day with a fixed-price quote.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[tankless_quote_form variant="compact"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/quote-cta -->
