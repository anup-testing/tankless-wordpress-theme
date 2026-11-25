<?php
/**
 * Title: CTA: Free Quote
 * Slug: aktheme/tk-cta
 * Description: The source of the synced pattern "CTA: Free Quote" (Patterns > My patterns), which the theme creates once; edit that one and it changes on every page.
 * Categories: tankless
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002ddark tk-cta","layout":{"type":"default"}} -->
<section id="contact" class="wp-block-group alignfull tk-section tk-section--dark tk-cta"><!-- wp:group {"className":"tk-container tk-contact-grid","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-contact-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Free consultation</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Ready to Go Tankless?</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"tk-hero-lead"} -->
<p class="tk-hero-lead">Tell us a little about your home and we'll come back with a clear, no-pressure quote.</p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"tk-contact-info"} -->
<ul class="wp-block-list tk-contact-info"><!-- wp:list-item {"className":"tk-i-mail"} -->
<li class="tk-i-mail">Email<br><a href="mailto:support@thetankless.ca">support@thetankless.ca</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"tk-i-pin"} -->
<li class="tk-i-pin">Head office<br>301 Bradwick Drive, Vaughan, ON L4K 1K5</li>
<!-- /wp:list-item -->
<!-- wp:list-item {"className":"tk-i-clock"} -->
<li class="tk-i-clock">Support<br>24/7/365 support</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-form-card","layout":{"type":"default"}} -->
<div class="wp-block-group tk-form-card"><!-- wp:shortcode -->
[tankless_quote_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
