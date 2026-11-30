<?php
/**
 * Title: Tankless Footer
 * Slug: aktheme/tk-footer
 * Description: Brand, link columns, contact details, legal links and the light/dark switch.
 * Categories: footer, tankless
 * Block Types: core/template-part/footer
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */

use AK\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"tk-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tk-footer"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-footer-grid","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-grid"><!-- wp:group {"className":"tk-footer-brand","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-brand"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"tk-logo"} -->
<figure class="wp-block-image size-full tk-logo"><a href="<?php echo esc_url( Site::url() ); ?>"><img src="<?php echo esc_url( Site::image( 'the-tankless-logo.png' ) ); ?>" alt="The Tankless home"/></a></figure>
<!-- /wp:image -->
<!-- wp:paragraph -->
<p>Endless hot water, engineered on demand. Professionally installed across Ontario.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-col"><!-- wp:heading {"className":"tk-footer-h"} -->
<h2 class="wp-block-heading tk-footer-h">Services</h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"ak-menu-tk-services"} -->
<ul class="wp-block-list ak-menu-tk-services"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'installation' ) ); ?>">Tankless Installation</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'repair' ) ); ?>">Tankless Repair</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'maintenance' ) ); ?>">Zero Maintenance</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-col"><!-- wp:heading {"className":"tk-footer-h"} -->
<h2 class="wp-block-heading tk-footer-h">Company</h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"ak-menu-tk-company"} -->
<ul class="wp-block-list ak-menu-tk-company"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'about' ) ); ?>">About Us</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'blog' ) ); ?>">Blog</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'contact-us' ) ); ?>">Contact Us</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-col"><!-- wp:heading {"className":"tk-footer-h"} -->
<h2 class="wp-block-heading tk-footer-h">Get in touch</h2>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="mailto:support@thetankless.ca">support@thetankless.ca</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>301 Bradwick Drive, Vaughan, ON L4K 1K5</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>24/7/365 support</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-bottom","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-bottom"><!-- wp:shortcode -->
<p class="tk-copy">© [aktheme_year] The Tankless. All rights reserved.</p>
<!-- /wp:shortcode -->
<!-- wp:group {"className":"tk-footer-end","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-end"><!-- wp:list {"className":"ak-menu-tk-legal"} -->
<ul class="wp-block-list ak-menu-tk-legal"><!-- wp:list-item -->
<li><a href="https://thetankless.ca/privacy-policy/">Privacy Policy</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="https://thetankless.ca/terms-and-conditions/">Terms &amp; Conditions</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:html -->
<button type="button" class="tk-theme-toggle" data-theme-toggle aria-pressed="false" aria-label="Switch to light theme"><span class="tk-tt-track"><span class="tk-tt-thumb"></span></span><span class="tk-tt-label">Dark mode</span></button>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="tk-mobile-cta"><a href="#contact">Free Quote</a></div>
<button type="button" class="tk-to-top" aria-label="Back to top"></button>
<!-- /wp:html --></div>
<!-- /wp:group -->
