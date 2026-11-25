<?php
/**
 * Title: Tankless Page: Blog
 * Slug: aktheme/blog-page
 * Description: The blog index: hero, the posts and the quote form.
 * Categories: ak-pages, tankless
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
<div class="wp-block-group"><!-- wp:paragraph {"className":"tk-breadcrumb"} -->
<p class="tk-breadcrumb"><a href="<?php echo esc_url( Site::url() ); ?>">Home</a> <span class="tk-sep">/</span> <span>Blog</span></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Tankless water heater guides</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"tk-hero-lead"} -->
<p class="tk-hero-lead">Sizing, installation, repair and ownership, explained plainly by the people who install them across Ontario.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tk-hero-unit"} -->
<figure class="wp-block-image size-full tk-hero-unit"><img src="<?php echo esc_url( Site::image( 'tankless-product.png' ) ); ?>" alt="The Tankless wall-mounted water heater"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:query {"queryId":32,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"tk-posts"} -->
<div class="wp-block-query tk-posts"><!-- wp:post-template {"className":"tk-post-grid tk-post-grid--archive"} -->
<!-- wp:group {"className":"tk-card tk-post-card","layout":{"type":"default"}} -->
<div class="wp-block-group tk-card tk-post-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"tk-post-card-media"} /-->

<!-- wp:group {"className":"tk-post-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group tk-post-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":2,"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>No guides yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
