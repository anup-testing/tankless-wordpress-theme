<?php
/**
 * Title: Tankless: Post list
 * Slug: tankless/tk-post-grid
 * Description: The posts of the current listing as cards; the newest one leads the first page.
 * Categories: tankless
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Tankless\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:query {"queryId":41,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"grid grid-2 post-grid blog-grid"} -->
<!-- wp:group {"tagName":"article","className":"card post-card","layout":{"type":"default"}} -->
<article class="wp-block-group card post-card"><!-- wp:post-featured-image {"isLink":true,"className":"post-card-media"} /-->

<!-- wp:group {"className":"post-card-body","layout":{"type":"default"}} -->
<div class="wp-block-group post-card-body"><!-- wp:group {"className":"post-meta","layout":{"type":"default"}} -->
<div class="wp-block-group post-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date {"format":"M j, Y"} /-->

<!-- wp:post-time-to-read {"displayAsRange":false} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true} /-->

<!-- wp:post-excerpt {"excerptLength":40} /-->

<!-- wp:read-more {"content":"<?php esc_html_e( 'Read the blog', 'tankless' ); ?>","className":"link-arrow"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show here yet.', 'tankless' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
