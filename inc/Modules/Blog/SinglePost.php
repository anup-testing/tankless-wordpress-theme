<?php
/**
 * The dynamic part of the single post template.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme\Modules\Blog;

use WP_Block;
use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class SinglePost
 *
 * The parts of the blog templates a block template can't express on its own:
 * - A Query Loop whose `query` attribute has `"akRelated": true` ("Keep reading" on a blog article) lists posts from
 *   the current post's categories, without the post itself (the latest posts when no other post shares a category).
 * - A post card whose post has no featured image shows the first image of its content instead.
 * - The reading time reads "7 min read".
 * - The post editor shows the article typography of the front end.
 *
 * @since 1.1.18
 */
class SinglePost implements Registrable {

	/**
	 * Register hooks.
	 *
	 * @since 1.1.18
	 */
	public function register_hooks(): void {
		add_filter( 'query_loop_block_query_vars', [ $this, 'related_query_vars' ], 10, 2 );
		add_filter( 'render_block_core/post-featured-image', [ $this, 'card_cover' ], 10, 3 );
		add_filter( 'render_block_core/post-time-to-read', [ $this, 'reading_time' ] );
		add_filter( 'block_editor_settings_all', [ $this, 'editor_typography' ], 10, 2 );
	}

	/**
	 * Query vars for the related-posts Query Loop.
	 *
	 * @since 1.1.18
	 *
	 * @param array<string, mixed> $query The query vars.
	 * @param WP_Block             $block The Post Template block.
	 *
	 * @return array<string, mixed> The query vars.
	 */
	public function related_query_vars( array $query, WP_Block $block ): array {
		if ( empty( $block->context['query']['akRelated'] ) ) {
			return $query;
		}

		$post_id = get_queried_object_id();

		if ( ! $post_id ) {
			return $query;
		}

		$query['post__not_in']        = [ $post_id ]; // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- one ID, three posts.
		$query['ignore_sticky_posts'] = true;
		$categories                   = wp_get_post_categories( $post_id );

		if ( ! is_array( $categories ) || [] === $categories ) {
			return $query;
		}

		$categories = array_map( 'intval', $categories );

		// Only when another post shares a category: a post alone in its categories shows the latest posts instead, so
		// the section isn't empty (and hidden) on a new blog.
		$others = get_posts(
			[
				'category__in'           => $categories,
				'post__not_in'           => [ $post_id ], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- one ID, one post.
				'numberposts'            => 1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		if ( [] !== $others ) {
			$query['category__in'] = $categories;
		}

		return $query;
	}

	/**
	 * The first image of the content as the card's cover, for a post without a featured image.
	 *
	 * @param string               $content  The rendered Featured Image block.
	 * @param array<string, mixed> $block    The parsed block.
	 * @param WP_Block             $instance The block.
	 *
	 * @return string Block markup.
	 */
	public function card_cover( string $content, array $block, WP_Block $instance ): string {
		$class = (string) ( $block['attrs']['className'] ?? '' );

		// The article's picture beside its title: sharp like the blog page's, and without a stand-in.
		if ( str_contains( $class, 'hero-cover' ) ) {
			return $this->card_image_sizes( $content, 1536 );
		}

		if ( ! str_contains( $class, 'post-card-media' ) ) {
			return $content;
		}

		if ( '' !== trim( $content ) ) {
			// The blog page's pictures carry small text, which only stays readable from a much larger copy.
			return $this->card_image_sizes( $content, str_contains( $class, 'blog-card-media' ) ? 1536 : 640 );
		}

		$post_id = (int) ( $instance->context['postId'] ?? 0 );
		$tags    = new \WP_HTML_Tag_Processor( (string) get_post_field( 'post_content', $post_id ) );

		if ( ! $post_id || ! $tags->next_tag( [ 'tag_name' => 'IMG' ] ) ) {
			return $content;
		}

		$source = (string) $tags->get_attribute( 'src' );

		if ( '' === $source ) {
			return $content;
		}

		// The picture repeats the title link beside it, so it is hidden from screen readers and the Tab key.
		return sprintf(
			'<figure class="wp-block-post-featured-image %1$s"><a href="%2$s" tabindex="-1" aria-hidden="true"><img src="%3$s" alt="" loading="lazy"/></a></figure>',
			esc_attr( $class ),
			esc_url( (string) get_permalink( $post_id ) ),
			esc_url( $source )
		);
	}

	/**
	 * Keep the small copies of a card's picture out of its srcset.
	 *
	 * WordPress tells the browser a lazy picture fills "auto" width, so a small card gets the 300 px copy, which looks
	 * pixelated on a zoomed or high-density screen. Offering only copies of the smallest wanted width and more, and
	 * saying the card is at most 640 px wide, lets the browser pick one that is sharp without fetching the biggest.
	 *
	 * @param string $content  The rendered Featured Image block.
	 * @param int    $smallest Width in pixels of the smallest copy to offer.
	 *
	 * @return string Block markup.
	 */
	private function card_image_sizes( string $content, int $smallest ): string {
		$tags = new \WP_HTML_Tag_Processor( $content );

		while ( $tags->next_tag( 'IMG' ) ) {
			$candidates = array_map( 'trim', explode( ',', (string) $tags->get_attribute( 'srcset' ) ) );
			$large      = array_filter(
				$candidates,
				static fn ( string $candidate ): bool => (int) preg_replace( '/^.*\s(\d+)w$/', '$1', $candidate ) >= $smallest
			);

			if ( $large ) {
				$tags->set_attribute( 'srcset', implode( ', ', $large ) );
			}

			$tags->set_attribute( 'sizes', '(max-width: 700px) 100vw, 640px' );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Show the reading time as "7 min read".
	 *
	 * @param string $content The rendered Time to Read block.
	 *
	 * @return string Block markup.
	 */
	public function reading_time( string $content ): string {
		return (string) preg_replace_callback(
			'/>\s*(\d+)\s+minutes?\s*</',
			/* translators: %s: number of minutes. */
			static fn ( array $found ): string => '>' . esc_html( sprintf( __( '%s min read', 'tankless' ), $found[1] ) ) . '<',
			$content
		);
	}

	/**
	 * Give the post editor the article typography.
	 *
	 * @param array<string, mixed>     $settings Editor settings.
	 * @param \WP_Block_Editor_Context $context  What is being edited.
	 *
	 * @return array<string, mixed> Editor settings.
	 */
	public function editor_typography( array $settings, \WP_Block_Editor_Context $context ): array {
		$file = TANKLESS_PATH . '/assets/build/css/editor/article.css';

		if ( 'post' !== ( $context->post->post_type ?? '' ) || ! is_readable( $file ) ) {
			return $settings;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents, WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContentsUnknown -- Local theme file.
		$settings['styles'][] = [ 'css' => (string) file_get_contents( $file ) ];

		return $settings;
	}
}
