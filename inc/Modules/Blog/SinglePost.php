<?php
/**
 * The dynamic part of the single post template.
 *
 * @package AK\Theme
 */

declare( strict_types = 1 );

namespace AK\Theme\Modules\Blog;

use WP_Block;
use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class SinglePost
 *
 * A Query Loop whose `query` attribute has `"akRelated": true` ("Keep reading" on a blog article) lists posts from the
 * current post's categories, without the post itself (the latest posts when no other post shares a category).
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
}
