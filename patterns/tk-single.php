<?php
/**
 * Title: Tankless: Article
 * Slug: tankless/tk-single
 * Description: The single post layout: hero, article with its table of contents, related posts and the free quote.
 * Categories: tankless
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Tankless\Theme
 */

use Tankless\Theme\Modules\Patterns\SyncedSections;
use Tankless\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:tankless/sub-hero {"className":"hero--plain"} -->
<section class="wp-block-tankless-sub-hero alignfull hero hero--sub hero--plain"><!-- wp:group {"className":"container post-hero hero-grid","layout":{"type":"default"}} -->
<div class="wp-block-group container post-hero hero-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"breadcrumb","layout":{"type":"default"}} -->
<div class="wp-block-group breadcrumb"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( Site::url() ); ?>"><?php esc_html_e( 'Home', 'tankless' ); ?></a><span>/</span><a href="<?php echo esc_url( Site::url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'tankless' ); ?></a><span>/</span></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":0,"isLink":false} /--></div>
<!-- /wp:group -->

<!-- wp:post-terms {"term":"category","className":"post-eyebrow"} /-->

<!-- wp:post-title {"level":1} /-->

<!-- wp:post-excerpt {"className":"hero-lead","excerptLength":100} /-->

<!-- wp:buttons {"className":"btn-row post-hero-actions"} -->
<div class="wp-block-buttons btn-row post-hero-actions"><!-- wp:button {"className":"btn btn--primary"} -->
<div class="wp-block-button btn btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Book a Consultation', 'tankless' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"btn btn--outline"} -->
<div class="wp-block-button btn btn--outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( Site::url( 'contact-us' ) ); ?>"><?php esc_html_e( 'Find Dealer Nearby', 'tankless' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"className":"post-meta post-meta--dark","layout":{"type":"default"}} -->
<div class="wp-block-group post-meta post-meta--dark"><!-- wp:post-date {"format":"M j, Y"} /-->

<!-- wp:post-time-to-read {"displayAsRange":false} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"className":"post-cover hero-cover"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/sub-hero -->

<!-- wp:group {"tagName":"section","align":"full","className":"section section--white post-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull section section--white post-section"><!-- wp:group {"className":"container post-layout","layout":{"type":"default"}} -->
<div class="wp-block-group container post-layout"><!-- wp:group {"tagName":"article","className":"prose","layout":{"type":"default"}} -->
<article class="wp-block-group prose"><!-- wp:post-content {"layout":{"type":"default"}} /--></article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"aside","className":"post-aside","layout":{"type":"default"}} -->
<aside class="wp-block-group post-aside"><!-- wp:group {"className":"toc","layout":{"type":"default"}} -->
<div class="wp-block-group toc"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"card post-cta","layout":{"type":"default"}} -->
<div class="wp-block-group card post-cta"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Free Consultations', 'tankless' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( "Endless hot water, engineered on demand. Professionally installed across Ontario.", 'tankless' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"btn-row btn-compact"} -->
<div class="wp-block-buttons btn-row btn-compact"><!-- wp:button {"className":"btn btn--primary btn--block"} -->
<div class="wp-block-button btn btn--primary btn--block"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Book a Consultation', 'tankless' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></aside>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"section section--alt","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull section section--alt"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:group {"className":"section-head","layout":{"type":"default"}} -->
<div class="wp-block-group section-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Keep reading', 'tankless' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":33,"query":{"perPage":2,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"akRelated":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"grid grid-2 post-grid"} -->
<!-- wp:group {"tagName":"article","className":"card post-card","layout":{"type":"default"}} -->
<article class="wp-block-group card post-card"><!-- wp:post-featured-image {"isLink":true,"className":"post-card-media"} /-->

<!-- wp:group {"className":"post-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group post-card-body"><!-- wp:group {"className":"post-meta","layout":{"type":"default"}} -->
<div class="wp-block-group post-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date {"format":"M j, Y"} /-->

<!-- wp:post-time-to-read {"displayAsRange":false} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":40} /-->

<!-- wp:read-more {"content":"<?php esc_html_e( 'Read the blog', 'tankless' ); ?>","className":"link-arrow"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'More blogs are on the way.', 'tankless' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
