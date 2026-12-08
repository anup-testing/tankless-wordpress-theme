<?php
/**
 * Title: Tankless Page: Blog
 * Slug: tankless/blog-page
 * Description: The blog listing: heading, the posts in three columns and a quote form.
 * Categories: tankless-pages, tankless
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
<!-- wp:group {"tagName":"section","align":"full","className":"section section\u002d\u002dwhite blog-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull section section--white blog-listing"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:group {"className":"blog-intro","layout":{"type":"default"}} -->
<div class="wp-block-group blog-intro"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Our Blog', 'tankless' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Our blogs are dedicated to providing valuable insights, expert advice, and practical tips to help you stay comfortable all year round. Here’s what you can expect:', 'tankless' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":42,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"blog-cards"} -->
<!-- wp:group {"tagName":"article","className":"blog-card","layout":{"type":"default"}} -->
<article class="wp-block-group blog-card"><!-- wp:post-featured-image {"isLink":true,"className":"post-card-media blog-card-media"} /-->

<!-- wp:group {"className":"blog-card-author","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group blog-card-author"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'By', 'before the author name', 'tankless' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true} /--></article>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show here yet.', 'tankless' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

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
