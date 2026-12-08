<?php
/**
 * Title: Tankless Footer
 * Slug: tankless/tk-footer
 * Description: Brand, link columns, contact details, legal links and the light/dark switch, on a flat background.
 * Categories: footer, tankless
 * Block Types: core/template-part/footer
 * Viewport Width: 1440
 *
 * @package Tankless\Theme
 */

use Tankless\Theme\Modules\Tankless\Site;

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
<p>Endless hot water, engineered on demand. Installed across Ontario by licensed technicians.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-col"><!-- wp:heading {"level":2,"className":"tk-footer-h"} -->
<h2 class="wp-block-heading tk-footer-h">Services</h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"tankless-menu-tk-services"} -->
<ul class="wp-block-list tankless-menu-tk-services"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'installation' ) ); ?>">Tankless Installation</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'repair' ) ); ?>">Tankless Repair</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'maintenance' ) ); ?>">Scale Protection</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-col"><!-- wp:heading {"level":2,"className":"tk-footer-h"} -->
<h2 class="wp-block-heading tk-footer-h">Company</h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"tankless-menu-tk-company"} -->
<ul class="wp-block-list tankless-menu-tk-company"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'about' ) ); ?>">About Us</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'contact-us' ) ); ?>">Contact Us</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( Site::url( 'blog' ) ); ?>">Blog</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-col tk-footer-contact","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-col tk-footer-contact"><!-- wp:heading {"level":2,"className":"tk-footer-h"} -->
<h2 class="wp-block-heading tk-footer-h">Contact Us</h2>
<!-- /wp:heading -->
<!-- wp:html -->
<ul class="tk-contact-list"><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg><span>301 Bradwick Drive, Vaughan,<br>ON L4K 1K5, Canada</span></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg><a href="mailto:support@thetankless.ca">support@thetankless.ca</a></li><li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg><span>24/7/365 support</span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-footer-bottom","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-bottom"><!-- wp:shortcode -->
<p class="tk-copy">© [tankless_year] The Tankless. All rights reserved.</p>
<!-- /wp:shortcode -->
<!-- wp:group {"className":"tk-footer-end","layout":{"type":"default"}} -->
<div class="wp-block-group tk-footer-end"><!-- wp:list {"className":"tankless-menu-tk-legal"} -->
<ul class="wp-block-list tankless-menu-tk-legal"><!-- wp:list-item -->
<li><a href="https://thetankless.ca/privacy-policy/">Privacy</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="https://thetankless.ca/terms-and-conditions/">Terms</a></li>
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
