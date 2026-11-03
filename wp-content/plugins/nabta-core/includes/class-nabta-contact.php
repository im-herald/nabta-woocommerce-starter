<?php
/**
 * Contact form: [nabta_contact]. Server-rendered, nonce + honeypot + minimum-time + per-IP rate limit,
 * delivered with wp_mail() to the brand contact address (falls back to the admin e-mail).
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Contact {

	private const NONCE   = 'nabta_contact';
	private const MIN_SEC = 4;

	/** @var array{type:string,text:string}|null */
	private static ?array $notice = null;
	/** @var array<string,string> */
	private static array $old = array();

	public static function init(): void {
		add_shortcode( 'nabta_contact', array( __CLASS__, 'render' ) );
		add_shortcode( 'nabta_contact_details', array( __CLASS__, 'details' ) );
		add_action( 'template_redirect', array( __CLASS__, 'handle' ) );
	}

	/**
	 * Contact details from brand settings; rows with no value are omitted (no "#" links, no placeholders).
	 */
	public static function details( $atts = array() ): string {
		$icon  = static fn( string $n ): string => (string) apply_filters( 'nabta_icon_html', '', $n, array() );
		$rows  = array();
		$phone = (string) nabta_brand( 'contact_phone', '' );
		$mail  = (string) nabta_brand( 'contact_email', '' );
		$wa    = (string) nabta_brand( 'whatsapp', '' );
		$addr  = (string) nabta_brand( 'address', '' );
		$hours = (string) nabta_brand( 'hours', '' );
		if ( '' !== $phone ) {
			$rows[] = '<li>' . $icon( 'phone' ) . '<span><strong>' . esc_html__( 'Phone', 'nabta-core' ) . '</strong><a href="tel:' . esc_attr( preg_replace( '/\s+/', '', $phone ) ) . '" dir="ltr">' . esc_html( $phone ) . '</a>' . ( nabta_brand( 'demo_mode', false ) ? ' <small>(' . esc_html__( 'demo number', 'nabta-core' ) . ')</small>' : '' ) . '</span></li>';
		}
		if ( '' !== $wa ) {
			$rows[] = '<li>' . $icon( 'whatsapp' ) . '<span><strong>' . esc_html__( 'WhatsApp', 'nabta-core' ) . '</strong><a href="https://wa.me/' . esc_attr( ltrim( $wa, '+' ) ) . '" rel="noopener" target="_blank" dir="ltr">' . esc_html( $wa ) . '</a></span></li>';
		}
		if ( is_email( $mail ) ) {
			$rows[] = '<li>' . $icon( 'mail' ) . '<span><strong>' . esc_html__( 'E-mail', 'nabta-core' ) . '</strong><a href="mailto:' . esc_attr( $mail ) . '" dir="ltr">' . esc_html( $mail ) . '</a></span></li>';
		}
		if ( '' !== $addr ) {
			$rows[] = '<li>' . $icon( 'pin' ) . '<span><strong>' . esc_html__( 'Address', 'nabta-core' ) . '</strong><span>' . esc_html( $addr ) . '</span></span></li>';
		}
		if ( '' !== $hours ) {
			$rows[] = '<li>' . $icon( 'clock' ) . '<span><strong>' . esc_html__( 'Working hours', 'nabta-core' ) . '</strong><span>' . esc_html( $hours ) . '</span></span></li>';
		}
		if ( ! $rows ) {
			return '';
		}
		return '<ul class="nabta-contact-details">' . implode( '', $rows ) . '</ul>';
	}

	public static function recipient(): string {
		$email = (string) nabta_brand( 'contact_email', '' );
		return is_email( $email ) ? $email : (string) get_option( 'admin_email' );
	}

	public static function handle(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified below.
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['nabta_contact_submit'] ) ) {
			return;
		}
		$post = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! wp_verify_nonce( (string) ( $post['_nabta_nonce'] ?? '' ), self::NONCE ) ) {
			self::$notice = array( 'type' => 'error', 'text' => __( 'The form expired. Please try again.', 'nabta-core' ) );
			return;
		}
		// Honeypot and minimum fill time.
		if ( '' !== trim( (string) ( $post['nabta_website'] ?? '' ) ) || ( time() - (int) ( $post['nabta_t'] ?? 0 ) ) < self::MIN_SEC ) {
			self::$notice = array( 'type' => 'success', 'text' => __( 'Thanks, your message was received.', 'nabta-core' ) );
			return;
		}
		$ip  = (string) ( $_SERVER['REMOTE_ADDR'] ?? '' );
		$key = 'nabta_contact_' . md5( $ip );
		if ( (int) get_transient( $key ) >= 5 ) {
			self::$notice = array( 'type' => 'error', 'text' => __( 'Too many messages in a short time. Please try again later.', 'nabta-core' ) );
			return;
		}

		$name    = sanitize_text_field( (string) ( $post['nabta_name'] ?? '' ) );
		$email   = sanitize_email( (string) ( $post['nabta_email'] ?? '' ) );
		$phone   = sanitize_text_field( (string) ( $post['nabta_phone'] ?? '' ) );
		$subject = sanitize_text_field( (string) ( $post['nabta_subject'] ?? '' ) );
		$message = sanitize_textarea_field( (string) ( $post['nabta_message'] ?? '' ) );
		self::$old = compact( 'name', 'email', 'phone', 'subject', 'message' );

		$errors = array();
		if ( mb_strlen( $name ) < 2 ) {
			$errors[] = __( 'Enter your name.', 'nabta-core' );
		}
		if ( ! is_email( $email ) ) {
			$errors[] = __( 'Enter a valid e-mail address.', 'nabta-core' );
		}
		if ( '' !== $phone && ! Nabta_Localization::is_valid_phone( $phone ) ) {
			$errors[] = __( 'Enter an Egyptian mobile number (11 digits starting with 010, 011, 012 or 015).', 'nabta-core' );
		}
		if ( mb_strlen( $message ) < 10 ) {
			$errors[] = __( 'Write a message of at least 10 characters.', 'nabta-core' );
		}
		if ( $errors ) {
			self::$notice = array( 'type' => 'error', 'text' => implode( ' ', $errors ) );
			return;
		}

		$body  = sprintf( "%s: %s\n%s: %s\n%s: %s\n%s: %s\n\n%s", __( 'Name', 'nabta-core' ), $name, __( 'E-mail', 'nabta-core' ), $email, __( 'Phone', 'nabta-core' ), $phone, __( 'Subject', 'nabta-core' ), $subject, $message );
		$title = sprintf( '[%s] %s', nabta_brand( 'name' ), '' !== $subject ? $subject : __( 'New contact message', 'nabta-core' ) );
		$sent  = wp_mail( self::recipient(), $title, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
		set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );

		if ( $sent ) {
			self::$notice = array( 'type' => 'success', 'text' => __( 'Thanks, your message was sent. We reply by e-mail or phone during working hours.', 'nabta-core' ) );
			self::$old    = array();
		} else {
			self::$notice = array( 'type' => 'error', 'text' => __( 'The message could not be sent. Please try again or contact us by phone.', 'nabta-core' ) );
		}
	}

	public static function render( $atts = array() ): string {
		$a   = shortcode_atts( array( 'title' => '' ), $atts, 'nabta_contact' );
		$old = self::$old;
		ob_start();
		?>
		<div class="nabta-contact">
			<?php if ( '' !== $a['title'] ) : ?>
				<h2 class="nabta-contact__title"><?php echo esc_html( $a['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( self::$notice ) : ?>
				<div class="nabta-notice nabta-notice--<?php echo esc_attr( self::$notice['type'] ); ?>" role="<?php echo 'error' === self::$notice['type'] ? 'alert' : 'status'; ?>"><?php echo esc_html( self::$notice['text'] ); ?></div>
			<?php endif; ?>
			<form class="nabta-form nabta-contact__form" method="post" action="<?php echo esc_url( get_permalink() ); ?>#nabta-contact" id="nabta-contact" novalidate>
				<?php wp_nonce_field( self::NONCE, '_nabta_nonce' ); ?>
				<input type="hidden" name="nabta_t" value="<?php echo esc_attr( (string) time() ); ?>">
				<p class="nabta-form__hp" aria-hidden="true"><label>Website <input type="text" name="nabta_website" tabindex="-1" autocomplete="off"></label></p>
				<div class="nabta-field-row">
					<p class="nabta-field"><label for="nabta_name"><?php esc_html_e( 'Name', 'nabta-core' ); ?> <span class="required" aria-hidden="true">*</span></label><input type="text" id="nabta_name" name="nabta_name" required autocomplete="name" value="<?php echo esc_attr( $old['name'] ?? '' ); ?>"></p>
					<p class="nabta-field"><label for="nabta_email"><?php esc_html_e( 'E-mail', 'nabta-core' ); ?> <span class="required" aria-hidden="true">*</span></label><input type="email" id="nabta_email" name="nabta_email" required autocomplete="email" dir="ltr" value="<?php echo esc_attr( $old['email'] ?? '' ); ?>"></p>
				</div>
				<div class="nabta-field-row">
					<p class="nabta-field"><label for="nabta_phone_c"><?php esc_html_e( 'Mobile number (optional)', 'nabta-core' ); ?></label><input type="tel" id="nabta_phone_c" name="nabta_phone" autocomplete="tel" inputmode="numeric" dir="ltr" placeholder="01xxxxxxxxx" value="<?php echo esc_attr( $old['phone'] ?? '' ); ?>"></p>
					<p class="nabta-field"><label for="nabta_subject"><?php esc_html_e( 'Subject', 'nabta-core' ); ?></label><input type="text" id="nabta_subject" name="nabta_subject" value="<?php echo esc_attr( $old['subject'] ?? '' ); ?>"></p>
				</div>
				<p class="nabta-field"><label for="nabta_message"><?php esc_html_e( 'Message', 'nabta-core' ); ?> <span class="required" aria-hidden="true">*</span></label><textarea id="nabta_message" name="nabta_message" rows="6" required><?php echo esc_textarea( $old['message'] ?? '' ); ?></textarea></p>
				<p class="nabta-form__actions"><button type="submit" name="nabta_contact_submit" value="1" class="button button--primary"><?php esc_html_e( 'Send message', 'nabta-core' ); ?></button></p>
			</form>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
