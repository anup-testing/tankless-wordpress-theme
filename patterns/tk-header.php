<?php
/**
 * Title: Tankless Header
 * Slug: tankless/tk-header
 * Description: Logo and main menu.
 * Categories: header, tankless
 * Block Types: core/template-part/header
 * Viewport Width: 1440
 *
 * @package Tankless\Theme
 */

use Tankless\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"tk-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tk-header"><!-- wp:group {"className":"tk-container tk-header-inner","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-header-inner"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"tk-logo"} -->
<figure class="wp-block-image size-full tk-logo"><a href="<?php echo esc_url( Site::url() ); ?>"><img src="<?php echo esc_url( Site::image( 'the-tankless-logo.png' ) ); ?>" alt="The Tankless home"/></a></figure>
<!-- /wp:image -->
<!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","ariaLabel":"Main","className":"tk-nav tankless-menu-tk-header","layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"4px"}}} -->
<!-- wp:navigation-link {"label":"Installation","url":"<?php echo esc_url( Site::url( 'installation' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Repair","url":"<?php echo esc_url( Site::url( 'repair' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Scale Protection","url":"<?php echo esc_url( Site::url( 'maintenance' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"About Us","url":"<?php echo esc_url( Site::url( 'about' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Blog","url":"<?php echo esc_url( Site::url( 'blog' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Contact Us","url":"<?php echo esc_url( Site::url( 'contact-us' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->
	</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
