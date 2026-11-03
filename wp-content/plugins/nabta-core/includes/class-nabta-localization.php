<?php
/**
 * Egyptian localisation: governorates (verbatim list, identical to WooCommerce core), currency symbol,
 * allowed countries, address locale and phone validation.
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Localization {

	public static function init(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		add_filter( 'woocommerce_states', array( __CLASS__, 'states' ) );
		add_filter( 'woocommerce_currency_symbol', array( __CLASS__, 'currency_symbol' ), 10, 2 );
		add_filter( 'woocommerce_countries_allowed_countries', array( __CLASS__, 'allowed_countries' ) );
		add_filter( 'woocommerce_countries_shipping_countries', array( __CLASS__, 'allowed_countries' ) );
		add_filter( 'woocommerce_get_country_locale', array( __CLASS__, 'country_locale' ) );
		add_filter( 'woocommerce_get_country_locale_default', array( __CLASS__, 'locale_default' ) );
		add_action( 'woocommerce_after_checkout_validation', array( __CLASS__, 'validate_phone' ), 10, 2 );
		add_filter( 'woocommerce_checkout_fields', array( __CLASS__, 'country_field_defaults' ), 60 );
		add_filter( 'woocommerce_product_tabs', array( __CLASS__, 'tab_titles' ), 50 );
	}

	/**
	 * The 27 governorates. Codes match WooCommerce core (includes/i18n/states.php, EG) so saved addresses stay valid.
	 */
	public static function governorates(): array {
		return array(
			'EGALX' => 'الإسكندرية',
			'EGASN' => 'أسوان',
			'EGAST' => 'أسيوط',
			'EGBA'  => 'البحر الأحمر',
			'EGBH'  => 'البحيرة',
			'EGBNS' => 'بني سويف',
			'EGC'   => 'القاهرة',
			'EGDK'  => 'الدقهلية',
			'EGDT'  => 'دمياط',
			'EGFYM' => 'الفيوم',
			'EGGH'  => 'الغربية',
			'EGGZ'  => 'الجيزة',
			'EGIS'  => 'الإسماعيلية',
			'EGJS'  => 'جنوب سيناء',
			'EGKB'  => 'القليوبية',
			'EGKFS' => 'كفر الشيخ',
			'EGKN'  => 'قنا',
			'EGLX'  => 'الأقصر',
			'EGMN'  => 'المنيا',
			'EGMNF' => 'المنوفية',
			'EGMT'  => 'مطروح',
			'EGPTS' => 'بورسعيد',
			'EGSHG' => 'سوهاج',
			'EGSHR' => 'الشرقية',
			'EGSIN' => 'شمال سيناء',
			'EGSUZ' => 'السويس',
			'EGWAD' => 'الوادي الجديد',
		);
	}

	public static function states( array $states ): array {
		if ( 0 === strpos( determine_locale(), 'ar' ) || empty( $states['EG'] ) ) {
			$states['EG'] = self::governorates();
		}
		return $states;
	}

	public static function currency_symbol( $symbol, $currency ) {
		if ( 'EGP' === $currency && 0 === strpos( determine_locale(), 'ar' ) ) {
			return 'ج.م';
		}
		return $symbol;
	}

	public static function allowed_countries( array $countries ): array {
		if ( nabta_brand( 'eg_only', true ) && isset( $countries['EG'] ) ) {
			return array( 'EG' => $countries['EG'] );
		}
		return $countries;
	}

	/**
	 * Egyptian address form: governorate select labelled as such, city required, postcode optional, no company.
	 */
	public static function country_locale( array $locale ): array {
		$locale['EG'] = array_merge(
			$locale['EG'] ?? array(),
			array(
				'state'    => array(
					'label'    => __( 'Governorate', 'nabta-core' ),
					'required' => true,
					'priority' => 70,
				),
				'city'     => array(
					'label'    => __( 'City / area', 'nabta-core' ),
					'required' => true,
					'priority' => 80,
				),
				'postcode' => array(
					'label'    => __( 'Postcode (optional)', 'nabta-core' ),
					'required' => false,
					'hidden'   => false,
					'priority' => 90,
				),
			)
		);
		return $locale;
	}

	public static function locale_default( array $default ): array {
		return $default;
	}

	public static function country_field_defaults( array $fields ): array {
		foreach ( array( 'billing', 'shipping' ) as $g ) {
			if ( isset( $fields[ $g ][ $g . '_country' ] ) && nabta_brand( 'eg_only', true ) ) {
				$fields[ $g ][ $g . '_country' ]['default'] = 'EG';
			}
		}
		return $fields;
	}

	/**
	 * Egyptian mobile numbers: 11 digits starting with 010/011/012/015, optionally prefixed with +20 or 0020.
	 */
	public static function is_valid_phone( string $phone ): bool {
		$digits = preg_replace( '/[^0-9+]/', '', $phone );
		$digits = preg_replace( '/^(\+20|0020)/', '0', $digits );
		return (bool) preg_match( '/^01[0125][0-9]{8}$/', $digits );
	}

	public static function validate_phone( array $data, WP_Error $errors ): void {
		if ( ! nabta_brand( 'eg_only', true ) ) {
			return;
		}
		$phone = (string) ( $data['billing_phone'] ?? '' );
		if ( '' !== $phone && ! self::is_valid_phone( $phone ) ) {
			$errors->add( 'billing_phone_format', __( 'Enter an Egyptian mobile number (11 digits starting with 010, 011, 012 or 015).', 'nabta-core' ), array( 'id' => 'billing_phone' ) );
		}
	}

	public static function tab_titles( array $tabs ): array {
		if ( isset( $tabs['additional_information'] ) ) {
			$tabs['additional_information']['title'] = __( 'Specifications', 'nabta-core' );
		}
		if ( isset( $tabs['reviews'] ) ) {
			global $product;
			$n = $product instanceof WC_Product ? $product->get_review_count() : 0;
			/* translators: %d: number of reviews */
			$tabs['reviews']['title'] = $n ? sprintf( __( 'Reviews (%d)', 'nabta-core' ), $n ) : __( 'Reviews', 'nabta-core' );
		}
		return $tabs;
	}
}
