<?php
/**
 * Data for bin/editor-preview.js: the editor's scripts, styles and settings and one page's content, as JSON.
 *
 * @package Tankless\Theme
 */

// phpcs:ignoreFile -- Development tool.

defined( 'WP_CLI' ) || exit;

require_once ABSPATH . 'wp-admin/includes/admin.php';

$page = get_page_by_path( $args[0] ?? '', OBJECT, [ 'page', 'post', 'wp_block' ] );

if ( ! $page ) {
	WP_CLI::error( 'No such page.' );
}

set_current_screen( 'post' );
// The editor's own hooks (editor styles, block assets) run as they do on the editing screen.
do_action( 'enqueue_block_editor_assets' );

$context  = new WP_Block_Editor_Context( [ 'post' => $page ] );
$settings = get_block_editor_settings( [], $context );

$settings['__unstableResolvedAssets'] = _wp_get_iframed_editor_assets();

// Synced patterns need a signed-in REST request, so their content is placed inline.
$content = preg_replace_callback(
	'/<!-- wp:block \{"ref":(\d+)\} \/-->/',
	static fn ( array $match ) => (string) get_post_field( 'post_content', (int) $match[1] ),
	$page->post_content
);

/**
 * The Post Content block of the template that shows this page: the editor lays the page out like it.
 */
$slug = get_page_template_slug( $page );

if ( ! $slug ) {
	$slug = (int) get_option( 'page_on_front' ) === $page->ID ? 'front-page' : ( 'post' === $page->post_type ? 'single' : 'page' );
}

$find = static function ( array $blocks, bool $top ) use ( &$find ): ?array {
	foreach ( $blocks as $block ) {
		if ( 'core/post-content' === $block['blockName'] ) {
			return [ 'layout' => $block['attrs']['layout'] ?? (object) [], 'atRoot' => $top ];
		}

		$inner = 'core/pattern' === $block['blockName']
			? parse_blocks( WP_Block_Patterns_Registry::get_instance()->get_registered( $block['attrs']['slug'] )['content'] ?? '' )
			: $block['innerBlocks'];
		$found = $find( $inner, false );

		if ( $found ) {
			return $found;
		}
	}

	return null;
};
$template     = 'wp_block' === $page->post_type ? null : get_block_template( get_stylesheet() . '//' . $slug );
$post_content = $template ? $find( parse_blocks( $template->content ), true ) : null;

ob_start();
wp_scripts()->do_items( [ 'wp-polyfill', 'wp-blocks', 'wp-block-editor', 'wp-block-library', 'wp-format-library', 'wp-components', 'wp-data', 'wp-editor' ] );
$scripts = ob_get_clean();

$theme_scripts = [];

if ( wp_script_is( 'tankless-blocks-editor', 'enqueued' ) ) {
	$theme_scripts[] = wp_scripts()->registered['tankless-blocks-editor']->src;
}

foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
	if ( str_starts_with( $name, 'tankless/' ) ) {
		foreach ( $type->editor_script_handles as $handle ) {
			$theme_scripts[] = wp_scripts()->registered[ $handle ]->src;
		}
	}
}

echo wp_json_encode(
	[
		'home'     => home_url(),
		'scripts'  => $scripts . '<script>window.themeScripts = ' . wp_json_encode( $theme_scripts ) . ';</script>',
		'settings' => $settings,
		'content'  => $content,
		'postContent' => $post_content,
	]
);
