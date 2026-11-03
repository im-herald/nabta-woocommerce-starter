<?php
/**
 * Customer account rules: registration collects first name, last name and phone; account menu wording.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Account {

	/**
	 * Registration fields that failed validation in this request; the form re-renders them in the invalid state.
	 *
	 * @var string[]
	 */
	private static array $invalid = array();

	public static function init(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		add_action( 'woocommerce_register_form_start', array( __CLASS__, 'register_fields' ) );
		// The My Account form: every message becomes its own notice (WooCommerce stops before creating the customer).
		add_filter( 'woocommerce_process_registration_errors', array( __CLASS__, 'validate_register_form' ), 10, 4 );
		// Safety net on the generic path (only reached from that form when the filter above passed).
		add_filter( 'woocommerce_registration_errors', array( __CLASS__, 'validate_register' ), 10, 3 );
		add_action( 'woocommerce_created_customer', array( __CLASS__, 'save_register' ) );
		add_filter( 'woocommerce_account_menu_items', array( __CLASS__, 'menu_items' ) );
		add_filter( 'woocommerce_min_password_strength', static fn() => 2 );
		add_filter( 'woocommerce_my_account_my_orders_actions', array( __CLASS__, 'order_actions' ), 10, 2 );
	}

	private static function posted( string $key ): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the registration nonce.
		return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( (string) $_POST[ $key ] ) ) : '';
	}

	/**
	 * Class suffix for a field row and aria attribute for its input after a failed validation in this request.
	 */
	private static function row_class( string $key ): string {
		return in_array( $key, self::$invalid, true ) ? ' woocommerce-invalid woocommerce-invalid-required-field' : '';
	}

	private static function input_attr( string $key ): string {
		return in_array( $key, self::$invalid, true ) ? ' aria-invalid="true"' : '';
	}

	public static function register_fields(): void {
		$first = self::posted( 'nabta_first_name' );
		$last  = self::posted( 'nabta_last_name' );
		$phone = self::posted( 'nabta_phone' );
		?>
		<div class="nabta-field-row">
			<p class="form-row form-row-first<?php echo esc_attr( self::row_class( 'nabta_first_name' ) ); ?>">
				<label for="nabta_first_name"><?php esc_html_e( 'First name', 'nabta-core' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="input-text" name="nabta_first_name" id="nabta_first_name" autocomplete="given-name" required value="<?php echo esc_attr( $first ); ?>"<?php echo self::input_attr( 'nabta_first_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string. ?>>
			</p>
			<p class="form-row form-row-last<?php echo esc_attr( self::row_class( 'nabta_last_name' ) ); ?>">
				<label for="nabta_last_name"><?php esc_html_e( 'Last name', 'nabta-core' ); ?> <span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="input-text" name="nabta_last_name" id="nabta_last_name" autocomplete="family-name" required value="<?php echo esc_attr( $last ); ?>"<?php echo self::input_attr( 'nabta_last_name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string. ?>>
			</p>
		</div>
		<p class="form-row form-row-wide<?php echo esc_attr( self::row_class( 'nabta_phone' ) ); ?>">
			<label for="nabta_phone"><?php esc_html_e( 'Mobile number', 'nabta-core' ); ?> <span class="required" aria-hidden="true">*</span></label>
			<input type="tel" class="input-text" name="nabta_phone" id="nabta_phone" autocomplete="tel" inputmode="numeric" required dir="ltr" placeholder="01xxxxxxxxx" value="<?php echo esc_attr( $phone ); ?>"<?php echo self::input_attr( 'nabta_phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static attribute string. ?>>
		</p>
		<?php
	}

	/**
	 * Shared rules for both registration filters. Only the storefront registration form carries these fields;
	 * programmatic creation (setup, admin, checkout) is untouched. Each rule adds its message once.
	 */
	private static function collect_errors( WP_Error $errors ): WP_Error {
		if ( ! isset( $_POST['register'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return $errors;
		}
		$first = self::posted( 'nabta_first_name' );
		$last  = self::posted( 'nabta_last_name' );
		$phone = self::posted( 'nabta_phone' );

		if ( '' === $first ) {
			self::$invalid[] = 'nabta_first_name';
		}
		if ( '' === $last ) {
			self::$invalid[] = 'nabta_last_name';
		}
		if ( ( '' === $first || '' === $last ) && '' === $errors->get_error_message( 'nabta_name' ) ) {
			$errors->add( 'nabta_name', __( 'Enter your first and last name.', 'nabta-core' ) );
		}
		if ( '' === $phone || ! Nabta_Localization::is_valid_phone( $phone ) ) {
			self::$invalid[] = 'nabta_phone';
			if ( '' === $errors->get_error_message( 'nabta_phone' ) ) {
				$errors->add( 'nabta_phone', __( 'Enter an Egyptian mobile number (11 digits starting with 010, 011, 012 or 015).', 'nabta-core' ) );
			}
		}
		self::$invalid = array_values( array_unique( self::$invalid ) );
		return $errors;
	}

	/**
	 * woocommerce_process_registration_errors (My Account form, before the customer is created).
	 *
	 * @param WP_Error $errors   Validation errors.
	 * @param string   $username Posted username.
	 * @param string   $password Posted password.
	 * @param string   $email    Posted e-mail.
	 */
	public static function validate_register_form( $errors, $username, $password, $email ): WP_Error {
		if ( ! $errors instanceof WP_Error ) {
			$errors = new WP_Error();
		}
		return self::collect_errors( $errors );
	}

	/**
	 * woocommerce_registration_errors (wc_create_new_customer).
	 */
	public static function validate_register( WP_Error $errors, $username, $email ): WP_Error {
		return self::collect_errors( $errors );
	}

	public static function save_register( int $customer_id ): void {
		$first = self::posted( 'nabta_first_name' );
		$last  = self::posted( 'nabta_last_name' );
		$phone = self::posted( 'nabta_phone' );
		if ( '' !== $first ) {
			update_user_meta( $customer_id, 'first_name', $first );
			update_user_meta( $customer_id, 'billing_first_name', $first );
			update_user_meta( $customer_id, 'shipping_first_name', $first );
		}
		if ( '' !== $last ) {
			update_user_meta( $customer_id, 'last_name', $last );
			update_user_meta( $customer_id, 'billing_last_name', $last );
			update_user_meta( $customer_id, 'shipping_last_name', $last );
		}
		if ( '' !== $phone ) {
			update_user_meta( $customer_id, 'billing_phone', $phone );
		}
		if ( '' !== $first ) {
			wp_update_user( array( 'ID' => $customer_id, 'display_name' => trim( $first . ' ' . $last ) ) );
		}
	}

	/**
	 * Account menu: keep core endpoints, drop "Downloads" (no downloadable products), keep order stable.
	 */
	public static function menu_items( array $items ): array {
		unset( $items['downloads'] );
		return $items;
	}

	public static function order_actions( array $actions, $order ): array {
		if ( isset( $actions['view'] ) ) {
			$actions['view']['name'] = __( 'View order', 'nabta-core' );
		}
		return $actions;
	}
}
