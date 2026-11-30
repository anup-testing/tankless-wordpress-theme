<?php
/**
 * Title: Tankless Page: Contact Us
 * Slug: aktheme/tk-page-contact
 * Description: The whole Contact Us page. Insert it into an empty page.
 * Categories: ak-pages, tankless
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */

use AK\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tk-hero tk-hero\u002d\u002dsub","layout":{"type":"default"}} -->
<section id="contact" class="wp-block-group alignfull tk-hero tk-hero--sub"><!-- wp:group {"className":"tk-container tk-contact-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-contact-narrow"><!-- wp:paragraph {"className":"tk-breadcrumb"} -->
<p class="tk-breadcrumb"><a href="<?php echo esc_url( Site::url() ); ?>">Home</a> <span class="tk-sep">/</span> <span>Contact Us</span></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Contact Us</h1>
<!-- /wp:heading -->
<!-- wp:group {"className":"tk-form-card","layout":{"type":"default"}} -->
<div class="wp-block-group tk-form-card"><!-- wp:shortcode -->
[tankless_quote_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dalt","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--alt"><!-- wp:group {"className":"tk-container tk-contact-bento","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-contact-bento"><!-- wp:group {"className":"tk-canada-card tk-ico tk-i-maple","style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( Site::image( 'contact-skyline.webp' ) ); ?>","source":"file","title":"Toronto skyline"},"backgroundSize":"cover"}},"layout":{"type":"default"}} -->
<div class="wp-block-group tk-canada-card tk-ico tk-i-maple"><!-- wp:heading -->
<h2 class="wp-block-heading">Proudly Canadian</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Canadian owned and operated.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-contact-features","layout":{"type":"default"}} -->
<div class="wp-block-group tk-contact-features"><!-- wp:group {"className":"tk-card tk-ico tk-i-headset","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-ico tk-i-headset"><!-- wp:heading -->
<h2 class="wp-block-heading">Ongoing Support</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Our team is here to assist you 24/7/365 with any queries.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-ico tk-i-shield","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-ico tk-i-shield"><!-- wp:heading -->
<h2 class="wp-block-heading">Trustworthy Services</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We ensure a top-notch customer experience.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-ico tk-i-predictable-costs","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-ico tk-i-predictable-costs"><!-- wp:heading -->
<h2 class="wp-block-heading">Clear &amp; Honest Pricing</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Know exactly what you’re paying for: transparent pricing with zero hidden fees.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section"><!-- wp:group {"className":"tk-container tk-contact-cards","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-contact-cards"><!-- wp:group {"className":"tk-card tk-ico tk-i-mail","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-ico tk-i-mail"><!-- wp:paragraph -->
<p>Get a response in 2 hours</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="mailto:support@thetankless.ca">support@thetankless.ca</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-ico tk-i-chat","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-ico tk-i-chat"><!-- wp:paragraph -->
<p>Please take a moment to fill out the form, and we promise to get back to you soon</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#contact">Contact Us</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
