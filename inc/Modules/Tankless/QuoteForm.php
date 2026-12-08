<?php
/**
 * The "free quote" contact form.
 *
 * @package Tankless\Theme
 */

declare( strict_types = 1 );

namespace Tankless\Theme\Modules\Tankless;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class QuoteForm
 *
 * `[tankless_quote_form]` prints the form; `[tankless_quote_form variant="compact"]` prints the short one of the quote
 * section (name, phone, postal code and bathrooms). It posts to admin-post.php and is sent by email with wp_mail() to the site
 * admin address (filter `tankless_quote_recipient`). The visitor sees the success message only when wp_mail() accepted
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
		$file = TANKLESS_PATH . '/assets/build/css/frontend/quote-form.css';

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
			'installation' => __( 'New installation / tank-to-tankless', 'tankless' ),
			'replacement'  => __( 'Tankless replacement', 'tankless' ),
			'repair'       => __( 'Repair or diagnosis', 'tankless' ),
			'maintenance'  => __( 'Maintenance / descaling', 'tankless' ),
			'other'        => __( 'Something else', 'tankless' ),
		];
	}

	/**
	 * Home sizes offered in the compact form.
	 *
	 * @return array<string, string> Value => label.
	 */
	private function bathrooms(): array {
		return [
			'1-2' => __( '1–2 bathrooms', 'tankless' ),
			'3-4' => __( '3–4 bathrooms', 'tankless' ),
			'5+'  => __( '5 or more bathrooms', 'tankless' ),
		];
	}

	/**
	 * Form markup.
	 *
	 * @since 1.3.0
	 *
	 * @param array<string, string>|string $atts Shortcode attributes: `variant` is "compact" for the short form.
	 *
	 * @return string HTML.
	 */
	public function render( $atts = [] ): string {
		wp_enqueue_style( self::STYLE );

		$atts    = shortcode_atts( [ 'variant' => '' ], is_array( $atts ) ? $atts : [], 'tankless_quote_form' );
		$compact = 'compact' === $atts['variant'];

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only status flag set by our redirect.
		$status = isset( $_GET['quote'] ) ? sanitize_key( wp_unslash( $_GET['quote'] ) ) : '';

		if ( 'sent' === $status ) {
			return '<div class="form-notice is-success" role="status"><h3>' . esc_html__( 'Thanks, request received', 'tankless' ) . '</h3><p>' . esc_html__( 'A tankless advisor will be in touch with you shortly.', 'tankless' ) . '</p></div>';
		}

		if ( $compact ) {
			return $this->render_compact( $status, (string) get_post_field( 'post_name', get_queried_object_id() ) );
		}

		// The page's own service is preselected: /installation/ and /repair/.
		$current = (string) get_post_field( 'post_name', get_queried_object_id() );

		ob_start();
		?>
		<form class="quote-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<h3><?php esc_html_e( 'Request your free quote', 'tankless' ); ?></h3>
			<?php if ( 'failed' === $status ) : ?>
				<p class="form-notice is-error" role="alert"><?php esc_html_e( 'Your request was not sent. Please try again, or email us directly.', 'tankless' ); ?></p>
			<?php endif; ?>
			<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
			<?php wp_nonce_field( self::ACTION, 'tk_nonce' ); ?>
			<p class="form-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<div class="form-grid">
				<p class="field"><input id="tk-first" name="first_name" placeholder=" " required autocomplete="given-name"><label for="tk-first"><?php esc_html_e( 'First name', 'tankless' ); ?></label></p>
				<p class="field"><input id="tk-last" name="last_name" placeholder=" " required autocomplete="family-name"><label for="tk-last"><?php esc_html_e( 'Last name', 'tankless' ); ?></label></p>
				<p class="field"><input id="tk-email" type="email" name="email" placeholder=" " required autocomplete="email"><label for="tk-email"><?php esc_html_e( 'Email', 'tankless' ); ?></label></p>
				<p class="field"><input id="tk-phone" type="tel" name="phone" placeholder=" " autocomplete="tel" pattern="[0-9\s\(\)\+\-]{10,}"><label for="tk-phone"><?php esc_html_e( 'Phone (optional)', 'tankless' ); ?></label></p>
				<p class="field field--full">
					<select id="tk-service" name="service" required>
						<option value=""><?php esc_html_e( 'Choose a service', 'tankless' ); ?></option>
						<?php foreach ( $this->services() as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $current, $value ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<label for="tk-service"><?php esc_html_e( 'What do you need?', 'tankless' ); ?></label>
				</p>
				<p class="field field--full"><textarea id="tk-message" name="message" placeholder=" " required minlength="10"></textarea><label for="tk-message"><?php esc_html_e( 'Tell us about your home or the issue', 'tankless' ); ?></label></p>
			</div>
			<div class="form-foot">
				<small><?php esc_html_e( 'Our team is here to assist you 24/7/365.', 'tankless' ); ?></small>
				<button type="submit"><?php esc_html_e( 'Send request', 'tankless' ); ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
			</div>
		</form>
		<?php

		// One line, so wpautop() adds no paragraphs of its own.
		return trim( (string) preg_replace( '/\s*\n\s*/', ' ', (string) ob_get_clean() ) );
	}

	/**
	 * Markup of the compact form: the fields are named by their placeholder, with a hidden label for screen readers.
	 *
	 * @param string $status  The result of the last submission: "failed" or an empty string.
	 * @param string $current Slug of the page the form is on; /installation/ and /repair/ send their own service.
	 *
	 * @return string HTML.
	 */
	private function render_compact( string $status, string $current ): string {
		ob_start();
		?>
		<form class="quote-form quote-form--compact" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( 'failed' === $status ) : ?>
				<p class="form-notice is-error" role="alert"><?php esc_html_e( 'Your request was not sent. Please try again, or email us directly.', 'tankless' ); ?></p>
			<?php endif; ?>
			<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
			<input type="hidden" name="variant" value="compact">
			<?php if ( isset( $this->services()[ $current ] ) ) : ?>
				<input type="hidden" name="service" value="<?php echo esc_attr( $current ); ?>">
			<?php endif; ?>
			<?php wp_nonce_field( self::ACTION, 'tk_nonce' ); ?>
			<p class="form-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<div class="form-grid">
				<p class="field"><label class="screen-reader-text" for="tk-c-name"><?php esc_html_e( 'Full name', 'tankless' ); ?></label><input id="tk-c-name" name="full_name" placeholder="<?php esc_attr_e( 'Full name', 'tankless' ); ?>" required autocomplete="name"></p>
				<p class="field"><label class="screen-reader-text" for="tk-c-phone"><?php esc_html_e( 'Phone', 'tankless' ); ?></label><input id="tk-c-phone" type="tel" name="phone" placeholder="<?php esc_attr_e( 'Phone', 'tankless' ); ?>" required autocomplete="tel" pattern="[0-9\s\(\)\+\-]{10,}"></p>
				<p class="field"><label class="screen-reader-text" for="tk-c-postal"><?php esc_html_e( 'Postal code', 'tankless' ); ?></label><input id="tk-c-postal" name="postal_code" placeholder="<?php esc_attr_e( 'Postal code', 'tankless' ); ?>" required autocomplete="postal-code"></p>
				<p class="field"><label class="screen-reader-text" for="tk-c-bathrooms"><?php esc_html_e( 'Bathrooms', 'tankless' ); ?></label>
					<select id="tk-c-bathrooms" name="bathrooms">
						<?php foreach ( $this->bathrooms() as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			</div>
			<button type="submit"><?php esc_html_e( 'Get my quote', 'tankless' ); ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
			<small class="form-fine"><?php esc_html_e( 'No obligation. We never share your details.', 'tankless' ); ?></small>
		</form>
		<?php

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
			$sent = 'compact' === sanitize_key( wp_unslash( $_POST['variant'] ?? '' ) ) ? $this->send_compact() : $this->send_full();
		}

		wp_safe_redirect( add_query_arg( 'quote', $sent ? 'sent' : 'failed', $back ) . '#contact' );
		exit;
	}

	/**
	 * Email a submission of the full form.
	 *
	 * @return bool Whether wp_mail() accepted the message.
	 */
	private function send_full(): bool {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified by handle().
		$first    = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
		$last     = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
		$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$service  = sanitize_key( wp_unslash( $_POST['service'] ?? '' ) );
		$message  = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
		$services = $this->services();
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		if ( '' === $first || '' === $last || ! is_email( $email ) || ! isset( $services[ $service ] ) || strlen( $message ) < 10 ) {
			return false;
		}

		$to   = (string) apply_filters( 'tankless_quote_recipient', get_option( 'admin_email' ) );
		$body = "Name: $first $last\nEmail: $email\nPhone: $phone\nService: {$services[ $service ]}\n\n$message\n";

		// phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.wp_mail_wp_mail -- One message per submission.
		return wp_mail( $to, "Quote request: {$services[ $service ]}", $body, [ 'Reply-To: ' . $email ] );
	}

	/**
	 * Email a submission of the compact form.
	 *
	 * @return bool Whether wp_mail() accepted the message.
	 */
	private function send_compact(): bool {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified by handle().
		$name      = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
		$phone     = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$postal    = sanitize_text_field( wp_unslash( $_POST['postal_code'] ?? '' ) );
		$bathrooms = sanitize_text_field( wp_unslash( $_POST['bathrooms'] ?? '' ) );
		$kind      = sanitize_key( wp_unslash( $_POST['service'] ?? '' ) );
		$sizes     = $this->bathrooms();
		$services  = $this->services();
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		if ( '' === $name || strlen( preg_replace( '/\D/', '', $phone ) ?? '' ) < 10 || '' === $postal || ! isset( $sizes[ $bathrooms ] ) ) {
			return false;
		}

		$to   = (string) apply_filters( 'tankless_quote_recipient', get_option( 'admin_email' ) );
		$body = "Name: $name\nPhone: $phone\nPostal code: $postal\nBathrooms: {$sizes[ $bathrooms ]}\n" . ( isset( $services[ $kind ] ) ? "Service: {$services[ $kind ]}\n" : '' );

		// phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.wp_mail_wp_mail -- One message per submission.
		return wp_mail( $to, 'Quote request: ' . $name, $body );
	}
}
