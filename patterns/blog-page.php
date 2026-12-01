<?php
/**
 * Title: Tankless Page: Blog
 * Slug: aktheme/blog-page
 * Description: The blog listing: hero, the posts and a quote form.
 * Categories: ak-pages, tankless
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */

use AK\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:tankless/sub-hero {"className":"hero\u002d\u002dplain"} -->
<section class="wp-block-tankless-sub-hero alignfull hero hero--sub hero--plain"><!-- wp:group {"className":"container post-hero hero-grid","layout":{"type":"default"}} -->
<div class="wp-block-group container post-hero hero-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"breadcrumb","layout":{"type":"default"}} -->
<div class="wp-block-group breadcrumb"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( Site::url() ); ?>"><?php esc_html_e( 'Home', 'aktheme' ); ?></a><span>/</span><span><?php esc_html_e( 'Blog', 'aktheme' ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Tankless water heater guides', 'aktheme' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero-lead"} -->
<p class="hero-lead"><?php esc_html_e( 'Sizing, installation, repair and ownership, explained plainly by the people who install them across Ontario.', 'aktheme' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-unit"} -->
<figure class="wp-block-image size-full hero-unit"><img src="<?php echo esc_url( Site::image( 'tankless-unit.png' ) ); ?>" alt="<?php esc_attr_e( 'The Tankless wall-mounted water heater', 'aktheme' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/sub-hero -->

<!-- wp:group {"tagName":"section","align":"full","className":"section section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull section section--white"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:pattern {"slug":"aktheme/tk-post-grid"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:tankless/quote-cta -->
<section class="wp-block-tankless-quote-cta alignfull section section--dark quote-cta" id="contact"><!-- wp:group {"className":"container contact-grid","layout":{"type":"default"}} -->
<div class="wp-block-group container contact-grid"><!-- wp:group {"className":"reveal reveal\u002d\u002dleft","layout":{"type":"default"}} -->
<div class="wp-block-group reveal reveal--left"><!-- wp:paragraph -->
<p><span class="eyebrow">Free consultation</span></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( "Have a question these guides don't answer?", 'aktheme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero-lead"} -->
<p class="hero-lead"><?php esc_html_e( 'Ask us. Our team is here to assist you 24/7/365.', 'aktheme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"contact-info","layout":{"type":"default"}} -->
<div class="wp-block-group contact-info"><!-- wp:group {"className":"contact-item","layout":{"type":"default"}} -->
<div class="wp-block-group contact-item"><!-- wp:spacer {"height":"22px","className":"contact-icon has-icon icon\u002d\u002dmail"} -->
<div style="height:22px" aria-hidden="true" class="wp-block-spacer contact-icon has-icon icon--mail"></div>
<!-- /wp:spacer -->

<!-- wp:paragraph -->
<p><small>Email</small><a href="mailto:support@thetankless.ca">support@thetankless.ca</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-item","layout":{"type":"default"}} -->
<div class="wp-block-group contact-item"><!-- wp:spacer {"height":"22px","className":"contact-icon has-icon icon\u002d\u002dpin"} -->
<div style="height:22px" aria-hidden="true" class="wp-block-spacer contact-icon has-icon icon--pin"></div>
<!-- /wp:spacer -->

<!-- wp:paragraph -->
<p><small>Head office</small>301 Bradwick Drive, Vaughan, ON L4K 1K5</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-item","layout":{"type":"default"}} -->
<div class="wp-block-group contact-item"><!-- wp:spacer {"height":"22px","className":"contact-icon has-icon icon\u002d\u002dclock"} -->
<div style="height:22px" aria-hidden="true" class="wp-block-spacer contact-icon has-icon icon--clock"></div>
<!-- /wp:spacer -->

<!-- wp:paragraph -->
<p><small>Support</small>24/7/365 support</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"form-card reveal reveal\u002d\u002dright","layout":{"type":"default"}} -->
<div class="wp-block-group form-card reveal reveal--right"><!-- wp:shortcode -->
[tankless_quote_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/quote-cta -->
