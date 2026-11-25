<?php
/**
 * Title: Tankless: Article
 * Slug: aktheme/tk-single
 * Description: The single post layout.
 * Categories: tankless
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */

use AK\Theme\Modules\Patterns\SyncedSections;
use AK\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tk-hero tk-hero\u002d\u002dsub","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-hero tk-hero--sub"><!-- wp:group {"className":"tk-container tk-hero-grid","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-hero-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"tk-breadcrumb"} -->
<p class="tk-breadcrumb"><a href="<?php echo esc_url( Site::url() ); ?>">Home</a> <span class="tk-sep">/</span> <a href="<?php echo esc_url( Site::url( 'blog' ) ); ?>">Blog</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-post-meta","layout":{"type":"flex"}} -->
<div class="wp-block-group tk-post-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"level":1} /-->
<!-- wp:post-excerpt {"className":"tk-hero-lead"} /--></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-hero-unit"} -->
<figure class="wp-block-image size-full tk-hero-unit"><img src="<?php echo esc_url( Site::image( 'tankless-product.png' ) ); ?>" alt="The Tankless wall-mounted water heater"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container tk-post-layout","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container tk-post-layout"><!-- wp:group {"tagName":"article","className":"tk-article","layout":{"type":"default"}} -->
<article class="wp-block-group tk-article"><!-- wp:post-featured-image {"className":"tk-post-cover"} /-->

<!-- wp:post-content {"className":"tk-prose","layout":{"type":"default"}} /--></article>
<!-- /wp:group -->
<!-- wp:group {"tagName":"aside","className":"tk-post-aside","layout":{"type":"default"}} -->
<aside class="wp-block-group tk-post-aside"><!-- wp:group {"className":"tk-toc","layout":{"type":"default"}} -->
<div class="wp-block-group tk-toc"></div>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-card tk-post-cta","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-post-cta"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Not sure what fits your home?</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Tell us about your home and we'll come back with a clear, no-pressure quote.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tk-btn tk-btn\u002d\u002dprimary"} -->
<div class="wp-block-button tk-btn tk-btn--primary"><a class="wp-block-button__link wp-element-button" href="#contact">Get a free consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></aside>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dalt","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--alt"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:heading -->
<h2 class="wp-block-heading">Keep reading</h2>
<!-- /wp:heading -->
<!-- wp:query {"queryId":33,"query":{"perPage":2,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"akRelated":true},"className":"tk-posts"} -->
<div class="wp-block-query tk-posts"><!-- wp:post-template {"className":"tk-post-grid tk-post-grid--two"} -->
<!-- wp:group {"className":"tk-card tk-post-card","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-post-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"tk-post-card-media"} /-->

<!-- wp:group {"className":"tk-post-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group tk-post-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>More guides are on the way.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
