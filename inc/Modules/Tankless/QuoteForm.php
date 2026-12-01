<?php
/**
 * The "free quote" contact form.
 *
 * @package AK\Theme
 */

declare( strict_types = 1 );

namespace AK\Theme\Modules\Tankless;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class QuoteForm
 *
 * `[tankless_quote_form]` prints the form. It posts to admin-post.php and is sent by email with wp_mail() to the site
 * admin address (filter `aktheme_quote_recipient`). The visitor sees the success message only when wp_mail() accepted
 * the message.
 *
 * @since 1.3.0
 */
class QuoteForm implements Registrable {

	private const ACTION = 'tankless_quote';

	/**
	 * Handle of the form's stylesheet.
	 */
	private const STYLE = 'tankless-quote-form';

	/**
	 * Register hooks.
	 *
	 * @since 1.3.0
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register_style' ] );
		add_shortcode( 'tankless_quote_form', [ $this, 'render' ] );
		add_action( 'admin_post_' . self::ACTION, [ $this, 'handle' ] );
		add_action( 'admin_post_nopriv_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * Register the stylesheet; render() asks for it.
	 */
	public function register_style(): void {
		$file = AKTHEME_PATH . '/assets/build/css/frontend/quote-form.css';

		wp_register_style(
			self::STYLE,
			get_theme_file_uri( 'assets/build/css/frontend/quote-form.css' ),
			[],
			file_exists( $file ) ? (string) filemtime( $file ) : null
		);
		wp_style_add_data( self::STYLE, 'path', $file );
	}

	/**
	 * Services offered in the form.
	 *
	 * @return array<string, string> Value => label.
	 */
	private function services(): array {
		return [
			'installation' => __( 'New installation / tank-to-tankless', 'aktheme' ),
			'replacement'  => __( 'Tankless replacement', 'aktheme' ),
			'repair'       => __( 'Repair or diagnosis', 'aktheme' ),
			'maintenance'  => __( 'Maintenance / descaling', 'aktheme' ),
			'other'        => __( 'Something else', 'aktheme' ),
		];
	}

	/**
	 * Form markup.
	 *
	 * @since 1.3.0
	 *
	 * @return string HTML.
	 */
	public function render(): string {
		wp_enqueue_style( self::STYLE );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status flag set by our redirect.
		$status = isset( $_GET['quote'] ) ? sanitize_key( wp_unslash( $_GET['quote'] ) ) : '';

		if ( 'sent' === $status ) {
			return '<div class="form-notice is-success" role="status"><h3>' . esc_html__( 'Thanks, request received', 'aktheme' ) . '</h3><p>' . esc_html__( 'A tankless advisor will be in touch with you shortly.', 'aktheme' ) . '</p></div>';
		}

		// The page's own service is preselected: /installation/ and /repair/.
		$current = (string) get_post_field( 'post_name', get_queried_object_id() );

		ob_start();
		?>
		<form class="quote-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<h3><?php esc_html_e( 'Request your free quote', 'aktheme' ); ?></h3>
			<?php if ( 'failed' === $status ) : ?>
				<p class="form-notice is-error" role="alert"><?php esc_html_e( 'Your request was not sent. Please try again, or email us directly.', 'aktheme' ); ?></p>
			<?php endif; ?>
			<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
			<?php wp_nonce_field( self::ACTION, 'tk_nonce' ); ?>
			<p class="form-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<div class="form-grid">
				<p class="field"><input id="tk-first" name="first_name" placeholder=" " required autocomplete="given-name"><label for="tk-first"><?php esc_html_e( 'First name', 'aktheme' ); ?></label></p>
				<p class="field"><input id="tk-last" name="last_name" placeholder=" " required autocomplete="family-name"><label for="tk-last"><?php esc_html_e( 'Last name', 'aktheme' ); ?></label></p>
				<p class="field"><input id="tk-email" type="email" name="email" placeholder=" " required autocomplete="email"><label for="tk-email"><?php esc_html_e( 'Email', 'aktheme' ); ?></label></p>
				<p class="field"><input id="tk-phone" type="tel" name="phone" placeholder=" " autocomplete="tel" pattern="[0-9\s\(\)\+\-]{10,}"><label for="tk-phone"><?php esc_html_e( 'Phone (optional)', 'aktheme' ); ?></label></p>
				<p class="field field--full">
					<select id="tk-service" name="service" required>
						<option value=""><?php esc_html_e( 'Choose a service', 'aktheme' ); ?></option>
						<?php foreach ( $this->services() as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $current, $value ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<label for="tk-service"><?php esc_html_e( 'What do you need?', 'aktheme' ); ?></label>
				</p>
				<p class="field field--full"><textarea id="tk-message" name="message" placeholder=" " required minlength="10" rows="5"></textarea><label for="tk-message"><?php esc_html_e( 'Tell us about your home or the issue', 'aktheme' ); ?></label></p>
			</div>
			<div class="form-foot">
				<small><?php esc_html_e( 'Our team is here to assist you 24/7/365.', 'aktheme' ); ?></small>
				<button type="submit"><?php esc_html_e( 'Send request', 'aktheme' ); ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
			</div>
		</form>
		<?php

		// One line, so wpautop() adds no paragraphs of its own.
		return trim( (string) preg_replace( '/\s*\n\s*/', ' ', (string) ob_get_clean() ) );
	}

	/**
	 * Validate and email a submission, then return to the page.
	 *
	 * @since 1.3.0
	 */
	public function handle(): void {
		$back = wp_get_referer();
		$back = $back ? $back : home_url( '/' );
		$sent = false;

		$nonce = isset( $_POST['tk_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['tk_nonce'] ) ) : '';

		if ( wp_verify_nonce( $nonce, self::ACTION ) && empty( $_POST['website'] ) ) {
			$first    = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
			$last     = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
			$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
			$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
			$service  = sanitize_key( wp_unslash( $_POST['service'] ?? '' ) );
			$message  = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
			$services = $this->services();

			if ( '' !== $first && '' !== $last && is_email( $email ) && isset( $services[ $service ] ) && strlen( $message ) >= 10 ) {
				$to   = (string) apply_filters( 'aktheme_quote_recipient', get_option( 'admin_email' ) );
				$body = "Name: $first $last\nEmail: $email\nPhone: $phone\nService: {$services[ $service ]}\n\n$message\n";
				// phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.wp_mail_wp_mail -- One message per submission.
				$sent = wp_mail( $to, "Quote request: {$services[ $service ]}", $body, [ 'Reply-To: ' . $email ] );
			}
		}

		wp_safe_redirect( add_query_arg( 'quote', $sent ? 'sent' : 'failed', $back ) . '#contact' );
		exit;
	}
}
