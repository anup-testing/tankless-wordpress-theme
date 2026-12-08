<?php
/**
 * Title: Tankless Page: Contact Us
 * Slug: tankless/tk-page-contact
 * Description: The whole Contact Us page. Insert it into an empty page.
 * Categories: tankless-pages, tankless
 * Block Types: core/post-content
 * Post Types: page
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
<section class="wp-block-tankless-sub-hero alignfull hero hero--sub hero--plain" id="contact"><!-- wp:group {"className":"container contact-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group container contact-narrow"><!-- wp:group {"className":"breadcrumb","layout":{"type":"default"}} -->
<div class="wp-block-group breadcrumb"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( Site::url() ); ?>">Home</a><span>/</span><span>Contact Us</span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Contact Us</h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"form-card","layout":{"type":"default"}} -->
<div class="wp-block-group form-card"><!-- wp:shortcode -->
[tankless_quote_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/sub-hero -->

<!-- wp:tankless/contact-cards {"className":"section\u002d\u002dalt"} -->
<section class="wp-block-tankless-contact-cards alignfull section contact-section section--alt"><!-- wp:group {"className":"container contact-bento","layout":{"type":"default"}} -->
<div class="wp-block-group container contact-bento"><!-- wp:group {"className":"canada-card","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( Site::image( 'contact-skyline.webp' ) ); ?>","source":"file","title":"Toronto skyline"},"backgroundSize":"cover"}},"layout":{"type":"default"}} -->
<div class="wp-block-group canada-card"><!-- wp:spacer {"height":"44px","className":"maple-icon has-icon icon\u002d\u002dmaple"} -->
<div style="height:44px" aria-hidden="true" class="wp-block-spacer maple-icon has-icon icon--maple"></div>
<!-- /wp:spacer -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Proudly Canadian</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Canadian owned and operated.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-features","layout":{"type":"default"}} -->
<div class="wp-block-group contact-features"><!-- wp:group {"className":"card","layout":{"type":"default"}} -->
<div class="wp-block-group card"><!-- wp:spacer {"height":"48px","className":"icon-tile has-icon icon\u002d\u002dheadset"} -->
<div style="height:48px" aria-hidden="true" class="wp-block-spacer icon-tile has-icon icon--headset"></div>
<!-- /wp:spacer -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Ongoing Support</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our team is here to assist you 24/7/365 with any queries.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"card","layout":{"type":"default"}} -->
<div class="wp-block-group card"><!-- wp:spacer {"height":"48px","className":"icon-tile has-icon icon\u002d\u002dshield"} -->
<div style="height:48px" aria-hidden="true" class="wp-block-spacer icon-tile has-icon icon--shield"></div>
<!-- /wp:spacer -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Trustworthy Services</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We ensure a top-notch customer experience.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"card","layout":{"type":"default"}} -->
<div class="wp-block-group card"><!-- wp:spacer {"height":"48px","className":"icon-tile has-icon icon\u002d\u002ddollar"} -->
<div style="height:48px" aria-hidden="true" class="wp-block-spacer icon-tile has-icon icon--dollar"></div>
<!-- /wp:spacer -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Clear &amp; Honest Pricing</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Know exactly what you’re paying for: transparent pricing with zero hidden fees.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/contact-cards -->

<!-- wp:tankless/contact-cards -->
<section class="wp-block-tankless-contact-cards alignfull section contact-section"><!-- wp:group {"className":"container contact-cards","layout":{"type":"default"}} -->
<div class="wp-block-group container contact-cards"><!-- wp:group {"className":"card","layout":{"type":"default"}} -->
<div class="wp-block-group card"><!-- wp:spacer {"height":"48px","className":"icon-tile has-icon icon\u002d\u002dmail"} -->
<div style="height:48px" aria-hidden="true" class="wp-block-spacer icon-tile has-icon icon--mail"></div>
<!-- /wp:spacer -->

<!-- wp:paragraph -->
<p>Get a response in 2 hours</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="mailto:support@thetankless.ca">support@thetankless.ca</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"card","layout":{"type":"default"}} -->
<div class="wp-block-group card"><!-- wp:spacer {"height":"48px","className":"icon-tile has-icon icon\u002d\u002dchat"} -->
<div style="height:48px" aria-hidden="true" class="wp-block-spacer icon-tile has-icon icon--chat"></div>
<!-- /wp:spacer -->

<!-- wp:paragraph -->
<p>Please take a moment to fill out the form, and we promise to get back to you soon</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#contact">Contact Us</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/contact-cards -->
