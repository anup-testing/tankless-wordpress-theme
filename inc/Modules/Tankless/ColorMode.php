<?php
/**
 * Dark and light mode, and the theme setting that controls it.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme\Modules\Tankless;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class ColorMode
 *
 * The site is dark unless a visitor chooses light with the switch in the footer; the browser remembers the choice.
 * Appearance → Theme Settings can turn the switch off, which keeps every page dark for everyone.
 *
 * @since 1.4.0
 */
class ColorMode implements Registrable {

	/**
	 * Option: whether visitors may switch to light mode.
	 */
	private const OPTION = 'tankless_allow_light_mode';

	/**
	 * Settings group and admin page slug.
	 */
	private const PAGE = 'tankless-settings';

	/**
	 * Register hooks.
	 *
	 * @since 1.4.0
	 */
	public function register_hooks(): void {
		add_action( 'admin_init', [ $this, 'register_setting' ] );
		add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
		add_action( 'wp_head', [ $this, 'print_script' ], 1 );
		add_filter( 'render_block_core/html', [ $this, 'remove_switch' ] );
		// After Blocks has enqueued the editor script.
		add_action( 'enqueue_block_editor_assets', [ $this, 'tell_editor' ], 20 );
	}

	/**
	 * Whether visitors may switch to light mode. Allowed until someone turns it off.
	 *
	 * @since 1.4.0
	 */
	public static function light_allowed(): bool {
		return (bool) get_option( self::OPTION, true );
	}

	/**
	 * Register the setting and its field.
	 */
	public function register_setting(): void {
		register_setting(
			self::PAGE,
			self::OPTION,
			[
				'type'              => 'boolean',
				'default'           => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
			]
		);

		add_settings_section( 'tankless-colour-mode', __( 'Dark and light mode', 'tankless' ), '__return_false', self::PAGE );
		add_settings_field(
			self::OPTION,
			__( 'Light mode', 'tankless' ),
			[ $this, 'render_field' ],
			self::PAGE,
			'tankless-colour-mode'
		);
	}

	/**
	 * Add Appearance → Theme Settings.
	 */
	public function add_settings_page(): void {
		add_theme_page(
			__( 'Theme Settings', 'tankless' ),
			__( 'Theme Settings', 'tankless' ),
			'manage_options',
			self::PAGE,
			[ $this, 'render_page' ]
		);
	}

	/**
	 * The settings page.
	 */
	public function render_page(): void {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<?php settings_errors(); ?>
			<form method="post" action="options.php">
				<?php
				settings_fields( self::PAGE );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * The checkbox.
	 */
	public function render_field(): void {
		?>
		<label>
			<input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>" value="1"<?php checked( self::light_allowed() ); ?>>
			<?php esc_html_e( 'Let visitors switch to light mode', 'tankless' ); ?>
		</label>
		<p class="description"><?php esc_html_e( 'The site opens in dark mode. Untick this to remove the switch from the footer and keep every page dark.', 'tankless' ); ?></p>
		<?php
	}

	/**
	 * Set the colour mode before the page paints.
	 *
	 * @since 1.4.0
	 */
	public function print_script(): void {
		// Elements with the `reveal` class are hidden only when this script runs, so they stay visible without it.
		$reveal = 'document.documentElement.classList.add("reveal-ready");';

		if ( ! self::light_allowed() || Site::is_homev2_page() ) {
			wp_print_inline_script_tag( $reveal . 'document.documentElement.setAttribute("data-theme","dark");' );

			return;
		}

		wp_print_inline_script_tag( $reveal . 'try{var t=localStorage.getItem("theme")}catch(e){}document.documentElement.setAttribute("data-theme","light"===t?"light":"dark")' );
	}

	/**
	 * Leave the switch out of the page when light mode is turned off.
	 *
	 * @since 1.4.0
	 *
	 * @param string $content HTML of a Custom HTML block.
	 *
	 * @return string HTML.
	 */
	public function remove_switch( string $content ): string {
		if ( self::light_allowed() || ! str_contains( $content, 'data-theme-toggle' ) ) {
			return $content;
		}

		return (string) preg_replace( '#<button\b[^>]*\bdata-theme-toggle\b[^>]*>.*?</button>#s', '', $content );
	}

	/**
	 * Keep the editor dark too when light mode is turned off (see src/blocks-shared/editor.js).
	 *
	 * @since 1.4.0
	 */
	public function tell_editor(): void {
		if ( ! self::light_allowed() ) {
			wp_add_inline_script( 'tankless-blocks-editor', 'window.tanklessDarkOnly = true;', 'before' );
		}
	}
}
