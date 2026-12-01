<?php
/**
 * Title: Tankless: Search results
 * Slug: aktheme/tk-search
 * Description: Search results as post cards.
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
<!-- wp:tankless/sub-hero {"className":"hero\u002d\u002dplain"} -->
<section class="wp-block-tankless-sub-hero alignfull hero hero--sub hero--plain"><!-- wp:group {"className":"container post-hero","layout":{"type":"default"}} -->
<div class="wp-block-group container post-hero"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"breadcrumb","layout":{"type":"default"}} -->
<div class="wp-block-group breadcrumb"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( Site::url() ); ?>"><?php esc_html_e( 'Home', 'aktheme' ); ?></a><span>/</span><a href="<?php echo esc_url( Site::url( 'blog' ) ); ?>"><?php esc_html_e( 'Blog', 'aktheme' ); ?></a><span>/</span><span><?php esc_html_e( 'Search', 'aktheme' ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query-title {"type":"search","level":1} /-->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'aktheme' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the guides', 'aktheme' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'aktheme' ); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:tankless/sub-hero -->

<!-- wp:group {"tagName":"section","align":"full","className":"section section\u002d\u002dwhite","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull section section--white"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:pattern {"slug":"aktheme/tk-post-grid"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<?php echo SyncedSections::block( 'tk-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Block markup. ?>
