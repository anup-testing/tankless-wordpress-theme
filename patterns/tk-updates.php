<?php
/**
 * Title: Recent Updates
 * Slug: aktheme/tk-updates
 * Description: The source of the synced pattern "Recent Updates" (Patterns > My patterns), which the theme creates once; edit that one and it changes on every page. Lists the three newest posts.
 * Categories: tankless
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package AK\Theme
 */

use AK\Theme\Modules\Tankless\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tk-section tk-section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-section tk-section--white"><!-- wp:group {"className":"tk-container","layout":{"type":"default"}} -->
<div class="wp-block-group tk-container"><!-- wp:group {"className":"tk-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group tk-section-head"><!-- wp:paragraph {"className":"tk-eyebrow"} -->
<p class="tk-eyebrow">Recent updates</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Recent Insights on The Tankless</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:query {"queryId":31,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"className":"tk-posts"} -->
<div class="wp-block-query tk-posts"><!-- wp:post-template {"className":"tk-post-grid"} -->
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
<p>No guides yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
<!-- wp:paragraph {"className":"tk-link-arrow tk-all-guides"} -->
<p class="tk-link-arrow tk-all-guides"><a href="<?php echo esc_url( Site::url( 'blog' ) ); ?>">All guides</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
