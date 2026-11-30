<?php
/**
 * The Tankless site: assets, menu locations and link helper.
 *
 * @package AK\Theme
 */

declare( strict_types = 1 );

namespace AK\Theme\Modules\Tankless;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class Site
 *
 * Loads `assets/tankless/` on the front end and in the editor, and registers the header and footer menu locations.
 * With no menu assigned to a location the header and footer print the links saved in their blocks.
 *
 * @since 1.3.0
 */
class Site implements Registrable {

	/**
	 * Satoshi, from Fontshare.
	 */
	private const FONT_URL = 'https://api.fontshare.com/v2/css?f[]=satoshi@400,401,500,700,701&display=swap';

	/**
	 * Register hooks.
	 *
	 * @since 1.3.0
	 */
	public function register_hooks(): void {
		add_action( 'after_setup_theme', [ $this, 'register_menus' ] );
		add_action( 'after_setup_theme', [ $this, 'editor_styles' ], 20 );
		add_action( 'init', [ $this, 'register_pattern_category' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ], 30 );
		add_action( 'wp_head', [ $this, 'color_mode_script' ], 1 );
		add_action( 'template_redirect', [ $this, 'redirect_legacy_blog_post' ], 1 );
		add_filter( 'render_block', [ $this, 'restore_editor_block_attributes' ], 10, 2 );
		add_filter( 'body_class', [ $this, 'body_classes' ] );
		add_filter( 'wp_robots', [ $this, 'robots_meta' ] );
	}

	/**
	 * Permalink of a page of the site, by slug. Before the page exists, the address it will have.
	 *
	 * @since 1.3.0
	 *
	 * @param string $slug Page slug; empty for the home page.
	 *
	 * @return string URL.
	 */
	public static function url( string $slug = '' ): string {
		if ( '' === $slug ) {
			return home_url( '/' );
		}

		if ( 'blog' === $slug ) {
			$posts_page = (int) get_option( 'page_for_posts' );

			if ( $posts_page ) {
				return (string) get_permalink( $posts_page );
			}
		}

		$page = get_page_by_path( $slug );

		if ( $page && 'publish' === $page->post_status ) {
			return (string) get_permalink( $page );
		}

		global $wp_rewrite;

		// `root` is "index.php/" on sites without URL rewriting.
		return home_url( user_trailingslashit( '/' . ( $wp_rewrite ? $wp_rewrite->root : '' ) . $slug ) );
	}

	/**
	 * URL of an image in assets/tankless/images/.
	 *
	 * @since 1.3.0
	 *
	 * @param string $file File name.
	 *
	 * @return string URL.
	 */
	public static function image( string $file ): string {
		return set_url_scheme(
			get_theme_file_uri( 'assets/tankless/images/' . $file ),
			wp_parse_url( home_url(), PHP_URL_SCHEME ) ?: 'https'
		);
	}

	/**
	 * Load a bundled static-site page fragment and resolve its local asset and page links.
	 *
	 * @param string $file Fragment filename within assets/tankless/homev2/.
	 *
	 * @return string Page markup.
	 */
	public static function reference_markup( string $file ): string {
		$markup = file_get_contents( get_theme_file_path( 'assets/tankless/homev2/' . $file ) );

		if ( false === $markup ) {
			throw new \RuntimeException( 'Unable to load the bundled static-site page markup.' );
		}

		return self::resolve_reference_markup( $markup );
	}

	/**
	 * Restore source HTML attributes stored as block CSS-class metadata by the page importer.
	 *
	 * @param string              $block_content Rendered block markup.
	 * @param array<string,mixed> $block         Parsed block.
	 *
	 * @return string
	 */
	public function restore_editor_block_attributes( string $block_content, array $block ): string {
		$block_name = $block['blockName'] ?? '';
		if ( ! in_array( $block_name, [ 'core/button', 'core/buttons', 'core/group', 'core/heading', 'core/image', 'core/list', 'core/list-item', 'core/paragraph' ], true ) ) {
			return $block_content;
		}

		$classes = preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
		if ( ! $classes ) {
			return $block_content;
		}

		$is_source_button = 'core/button' === $block_name && in_array( 'tkmeta-button', $classes, true );
		$source_classes = [];
		$attributes     = [];

		foreach ( $classes as $class ) {
			if ( 'tkmeta-button' === $class ) {
				continue;
			}

			if ( 0 !== strpos( $class, 'tkmeta-' ) ) {
				if ( $is_source_button ) {
					$source_classes[] = $class;
				}
				continue;
			}

			$encoded = substr( $class, 7 );
			$encoded = strtr( $encoded, '-_', '+/' );
			$encoded = base64_decode( $encoded . str_repeat( '=', ( 4 - strlen( $encoded ) % 4 ) % 4 ), true );
			if ( false === $encoded || false === strpos( $encoded, "\0" ) ) {
				continue;
			}

			[ $name, $value ] = explode( "\0", $encoded, 2 );
			if ( preg_match( '/^[a-z][a-z0-9:-]*$/i', $name ) ) {
				$attributes[ $name ] = $value;
			}
		}

		if ( ! $attributes && ! $is_source_button ) {
			return $block_content;
		}

		$tags = new \WP_HTML_Tag_Processor( $block_content );
		$target = match ( $block_name ) {
			'core/button' => 'A',
			'core/image'  => 'IMG',
			default       => null,
		};
		if ( ! $tags->next_tag() ) {
			return $block_content;
		}

		foreach ( $classes as $class ) {
			if ( 0 === strpos( $class, 'tkmeta-' ) ) {
				$tags->remove_class( $class );
			}
		}

		if ( $is_source_button ) {
			foreach ( $source_classes as $class ) {
				$tags->remove_class( $class );
			}
		}

		if ( $target && ! $tags->next_tag( $target ) ) {
			return $tags->get_updated_html();
		}

		if ( $is_source_button ) {
			foreach ( $source_classes as $class ) {
				$tags->add_class( $class );
			}
		}
		foreach ( $attributes as $name => $value ) {
			$tags->set_attribute( $name, $value );
		}

		return $tags->get_updated_html();
	}

	/**
	 * Load the main content of a bundled static-site page.
	 *
	 * @param string $file Source page filename.
	 *
	 * @return string Main page markup.
	 */
	public static function reference_page_markup( string $file ): string {
		$allowed_files = [
			'installation.html',
			'repair.html',
			'maintenance.html',
			'about.html',
			'blog.html',
		];
		if ( ! in_array( $file, $allowed_files, true ) ) {
			throw new \InvalidArgumentException( 'Unsupported static-site page.' );
		}

		$markup = file_get_contents( get_theme_file_path( 'assets/tankless/reference-pages/' . $file ) );
		if ( false === $markup ) {
			throw new \RuntimeException( 'Unable to load the bundled static-site page.' );
		}

		if ( 1 !== preg_match( '/<main\b[^>]*>(.*?)<\/main>/is', $markup, $matches ) ) {
			throw new \RuntimeException( 'Unable to extract the static-site page content.' );
		}

		$markup = $matches[1];

		if ( in_array( $file, [ 'installation.html', 'repair.html', 'maintenance.html', 'about.html' ], true ) ) {
			$tags = new \WP_HTML_Tag_Processor( $markup );
			$found_section = false;

			while ( $tags->next_tag( [ 'tag_name' => 'SECTION' ] ) ) {
				$tags->add_class( 'alignfull' );
				$found_section = true;
			}

			if ( ! $found_section ) {
				throw new \RuntimeException( 'Unable to find sections on the service page.' );
			}

			$markup = $tags->get_updated_html();
		}

		$markup = preg_replace(
			'/<div\b(?=[^>]*\bdata-component="contact")[^>]*>\s*<\/div>/is',
			'<!-- TANKLESS_CTA -->',
			$markup
		);
		if ( null === $markup ) {
			throw new \RuntimeException( 'Unable to replace the static-site contact section.' );
		}

		return self::resolve_reference_markup( $markup );
	}

	/**
	 * Resolve local image paths and static page links in source markup.
	 *
	 * @param string $markup Source page markup.
	 *
	 * @return string Resolved page markup.
	 */
	private static function resolve_reference_markup( string $markup ): string {
		$markup = preg_replace_callback(
			'/\b(src|poster)="assets\/([^"]+)"/',
			static function ( array $matches ): string {
				return $matches[1] . '="' . esc_url( self::image( $matches[2] ) ) . '"';
			},
			$markup
		);

		if ( null === $markup ) {
			throw new \RuntimeException( 'Unable to resolve static-site image paths.' );
		}

		$routes = [
			'index.html'        => '',
			'installation.html' => 'installation',
			'repair.html'       => 'repair',
			'maintenance.html'  => 'maintenance',
			'about.html'        => 'about',
			'blog.html'         => 'blog',
			'blog-post.html'    => 'blog-post',
		];

		$markup = preg_replace_callback(
			'/(?<![\w-])href="([^"]+\.html)([?#][^"]*)?"/',
			static function ( array $matches ) use ( $routes ): string {
				if ( ! isset( $routes[ $matches[1] ] ) ) {
					return $matches[0];
				}

				return 'href="' . esc_url( self::url( $routes[ $matches[1] ] ) . ( $matches[2] ?? '' ) ) . '"';
			},
			$markup
		);
		if ( null === $markup ) {
			throw new \RuntimeException( 'Unable to resolve static-site page links.' );
		}

		return $markup;
	}

	/**
	 * Menu locations used by the header and footer.
	 *
	 * @since 1.3.0
	 */
	public function register_menus(): void {
		register_nav_menus(
			[
				'tk-header'   => esc_html__( 'Tankless: Header', 'aktheme' ),
				'tk-services' => esc_html__( 'Tankless: Footer services', 'aktheme' ),
				'tk-company'  => esc_html__( 'Tankless: Footer company', 'aktheme' ),
				'tk-legal'    => esc_html__( 'Tankless: Footer legal links', 'aktheme' ),
			]
		);
	}

	/**
	 * Pattern category for the site's page patterns.
	 *
	 * @since 1.3.0
	 */
	public function register_pattern_category(): void {
		register_block_pattern_category( 'tankless', [ 'label' => __( 'The Tankless', 'aktheme' ) ] );
	}

	/**
	 * Show the site styles in the editors.
	 *
	 * @since 1.3.0
	 */
	public function editor_styles(): void {
		add_editor_style( [ self::FONT_URL, 'assets/tankless/tankless.css' ] );
	}

	/**
	 * Front-end styles and script.
	 *
	 * @since 1.3.0
	 */
	public function enqueue(): void {
		// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Remote font stylesheet.
		wp_enqueue_style( 'tankless-font', self::FONT_URL, [], null );
		wp_enqueue_style( 'tankless', get_theme_file_uri( 'assets/tankless/tankless.css' ), [ 'ak-base' ], $this->version( 'tankless.css' ) );
		wp_enqueue_script(
			'tankless',
			get_theme_file_uri( 'assets/tankless/tankless.js' ),
			[],
			$this->version( 'tankless.js' ),
			[
				'strategy'  => 'defer',
				'in_footer' => true,
			]
		);

		$is_homev2      = $this->is_homev2_page();
		$is_source_blog = is_home() || is_page( 'blog-post' );
		$is_source_page = is_page( [ 'installation', 'repair', 'maintenance', 'about' ] ) || $is_source_blog;

		if ( $is_source_blog ) {
			wp_enqueue_script(
				'tankless-source-blog',
				get_theme_file_uri( 'assets/tankless/homev2/blog.js' ),
				[],
				$this->version( 'homev2/blog.js' ),
				[
					'strategy'  => 'defer',
					'in_footer' => true,
				]
			);
			wp_add_inline_script(
				'tankless-source-blog',
				'window.TANKLESS_HOME_URL=' . wp_json_encode( self::url() ) . ';' .
					'window.TANKLESS_BLOG_URL=' . wp_json_encode( self::url( 'blog' ) ) . ';' .
					'window.TANKLESS_BLOG_POST_URL=' . wp_json_encode( self::url( 'blog-post' ) ) . ';' .
					'window.TANKLESS_POST_URLS=' . wp_json_encode( $this->published_post_urls() ) . ';',
				'before'
			);
		}

		if ( is_front_page() || $is_homev2 || $is_source_page ) {
			wp_enqueue_style(
				'tankless-source',
				get_theme_file_uri( 'assets/tankless/homev2/style.css' ),
				[ 'tankless' ],
				$this->version( 'homev2/style.css' )
			);
			wp_enqueue_script(
				'tankless-source-main',
				get_theme_file_uri( 'assets/tankless/homev2/main.js' ),
				$is_source_blog ? [ 'tankless-source-blog' ] : [],
				$this->version( 'homev2/main.js' ),
				[
					'strategy'  => 'defer',
					'in_footer' => true,
				]
			);
		}

		if ( ! $is_homev2 ) {
			return;
		}

		wp_enqueue_style(
			'tankless-homev2',
			get_theme_file_uri( 'assets/tankless/homev2/homev2.css' ),
			[ 'tankless-source' ],
			$this->version( 'homev2/homev2.css' )
		);
		// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts stylesheet.
		wp_enqueue_style( 'tankless-homev2-poppins', 'https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap', [], null );

		wp_enqueue_script(
			'tankless-homev2-interactions',
			get_theme_file_uri( 'assets/tankless/homev2/interactions.js' ),
			[ 'tankless-source-main' ],
			$this->version( 'homev2/interactions.js' ),
			[
				'strategy'  => 'defer',
				'in_footer' => true,
			]
		);
	}

	/**
	 * Map published post slugs to their editable WordPress post permalinks.
	 *
	 * @return array<string, string>
	 */
	private function published_post_urls(): array {
		$urls = [];

		foreach ( get_posts( [ 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1 ] ) as $post ) {
			$urls[ $post->post_name ] = (string) get_permalink( $post );
		}

		return $urls;
	}

	/**
	 * Keep old blog-post query URLs working by redirecting to the editable post.
	 */
	public function redirect_legacy_blog_post(): void {
		if ( ! is_page( 'blog-post' ) || ! isset( $_GET['post'] ) || ! is_string( $_GET['post'] ) ) {
			return;
		}

		$slug = sanitize_title( wp_unslash( $_GET['post'] ) );
		$post = get_page_by_path( $slug, OBJECT, 'post' );

		if ( ! $post || 'publish' !== $post->post_status ) {
			return;
		}

		wp_safe_redirect( get_permalink( $post ), 301 );
		exit;
	}

	/**
	 * Apply the saved light/dark choice before the page paints.
	 *
	 * @since 1.3.0
	 */
	public function color_mode_script(): void {
		if ( $this->is_homev2_page() ) {
			wp_print_inline_script_tag( 'document.documentElement.setAttribute("data-theme","dark");' );

			return;
		}

		wp_print_inline_script_tag( 'try{var t=localStorage.getItem("theme");document.documentElement.setAttribute("data-theme",t||"light")}catch(e){document.documentElement.setAttribute("data-theme","light")}' );
	}

	/**
	 * Add the source site's home-v2 body class for its scoped styles and scripts.
	 *
	 * @param string[] $classes Body classes.
	 *
	 * @return string[]
	 */
	public function body_classes( array $classes ): array {
		if ( $this->is_homev2_page() ) {
			$classes[] = 'hv2';
		}

		return $classes;
	}

	/**
	 * Keep the alternate homepage out of search results.
	 *
	 * @param array<string, bool> $robots Robots directives.
	 *
	 * @return array<string, bool>
	 */
	public function robots_meta( array $robots ): array {
		if ( $this->is_homev2_page() ) {
			$robots['noindex'] = true;
		}

		return $robots;
	}

	/**
	 * Whether the current request uses the separate Home V2 page.
	 */
	private function is_homev2_page(): bool {
		if ( is_page( 'homev2' ) ) {
			return true;
		}

		return is_page() && in_array(
			get_page_template_slug(),
			[ 'homev2', 'homev2.html', 'templates/homev2.html' ],
			true
		);
	}

	/**
	 * Cache key of an asset: its modification time.
	 *
	 * @param string $file File in assets/tankless/.
	 *
	 * @return string Version.
	 */
	private function version( string $file ): string {
		$path = get_theme_file_path( 'assets/tankless/' . $file );

		return is_file( $path ) ? (string) filemtime( $path ) : '1';
	}
}
