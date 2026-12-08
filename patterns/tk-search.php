<?php
/**
 * Title: Tankless: Search results
 * Slug: tankless/tk-search
 * Description: Search results as post cards.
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
<!-- wp:tankless/sub-hero {"className":"hero\u002d\u002dplain"} -->
<section class="wp-block-tankless-sub-hero alignfull hero hero--sub hero--plain"><!-- wp:group {"className":"container post-hero","layout":{"type":"default"}} -->
<div class="wp-block-group container post-hero"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"breadcrumb","layout":{"type":"default"}} -->
<div class="wp-block-group breadcrumb"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( Site::url() ); ?>"><?php esc_html_e( 'Home', 'tankless' ); ?></a><span>/</span><a href="<?php echo esc_url( Site::url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'tankless' ); ?></a><span>/</span><span><?php esc_html_e( 'Search', 'tankless' ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query-title {"type":"search","level":1} /-->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'tankless' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the blog', 'tankless' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'tankless' ); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/sub-hero -->

<!-- wp:group {"tagName":"section","align":"full","className":"section section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull section section--white"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:pattern {"slug":"tankless/tk-post-grid"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
