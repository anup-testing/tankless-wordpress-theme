<?php
/**
 * Title: Tankless Header
 * Slug: aktheme/tk-header
 * Description: Logo, main menu and Free Quote button.
 * Categories: header, tankless
 * Block Types: core/template-part/header
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */

use AK\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"tk-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tk-header"><!-- wp:group {"className":"tk-container tk-header-inner","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-header-inner"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"tk-logo"} -->
<figure class="wp-block-image size-full tk-logo"><a href="<?php echo esc_url( Site::url() ); ?>"><img src="<?php echo esc_url( Site::image( 'the-tankless-logo.png' ) ); ?>" alt="The Tankless home"/></a></figure>
<!-- /wp:image -->
<!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","ariaLabel":"Main","className":"tk-nav ak-menu-tk-header","layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"4px"}}} -->
<!-- wp:navigation-link {"label":"Home","url":"<?php echo esc_url( Site::url() ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Installation","url":"<?php echo esc_url( Site::url( 'installation' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Repair","url":"<?php echo esc_url( Site::url( 'repair' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Zero Maintenance","url":"<?php echo esc_url( Site::url( 'maintenance' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"About Us","url":"<?php echo esc_url( Site::url( 'about' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Blog","url":"<?php echo esc_url( Site::url( 'blog' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Contact","url":"#contact","kind":"custom"} /-->
<!-- /wp:navigation -->
<!-- wp:buttons {"className":"tk-header-cta"} -->
<div class="wp-block-buttons tk-header-cta"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary tk-btn\u002d\u002dsm tk-btn\u002d\u002darrow"} -->
<div class="wp-block-button tk-btn tk-btn--primary tk-btn--sm tk-btn--arrow"><a class="wp-block-button__link wp-element-button" href="#contact">Free Quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
