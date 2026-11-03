<?php
/**
 * Admin screen: Nabta → Brand (identity, colours, contact, homepage, demo) and Tools (export/import, setup).
 */

defined( 'ABSPATH' ) || exit;

final class Nabta_Admin {

	private const SLUG  = 'nabta-brand';
	private const NONCE = 'nabta_brand_save';

	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'handle' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( NABTA_CORE_FILE ), array( __CLASS__, 'action_links' ) );
	}

	public static function action_links( array $links ): array {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::SLUG ) ) . '">' . esc_html__( 'Brand settings', 'nabta-core' ) . '</a>' );
		return $links;
	}

	public static function menu(): void {
		add_menu_page( __( 'Nabta brand', 'nabta-core' ), __( 'Nabta', 'nabta-core' ), 'manage_options', self::SLUG, array( __CLASS__, 'render' ), 'dashicons-art', 58 );
	}

	public static function assets( string $hook ): void {
		if ( 'toplevel_page_' . self::SLUG !== $hook ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_media();
		wp_enqueue_script( 'nabta-admin', NABTA_CORE_URL . 'admin/admin.js', array( 'jquery', 'wp-color-picker' ), NABTA_CORE_VERSION, true );
		wp_enqueue_style( 'nabta-admin', NABTA_CORE_URL . 'admin/admin.css', array(), NABTA_CORE_VERSION );
	}

	public static function handle(): void {
		if ( ! isset( $_POST['nabta_action'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		check_admin_referer( self::NONCE );
		$action = sanitize_key( wp_unslash( (string) $_POST['nabta_action'] ) );
		$redirect = admin_url( 'admin.php?page=' . self::SLUG );

		if ( 'save' === $action ) {
			$in = isset( $_POST['brand'] ) ? (array) wp_unslash( $_POST['brand'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised in Nabta_Brand::sanitize().
			// Checkboxes missing from the form mean "off".
			foreach ( array( 'announcement_enabled', 'demo_mode', 'eg_only', 'coupons' ) as $k ) {
				$in[ $k ] = ! empty( $in[ $k ] );
			}
			// Swatches arrive as parallel label/colour arrays.
			if ( isset( $in['swatch_label'], $in['swatch_color'] ) && is_array( $in['swatch_label'] ) ) {
				$in['swatches'] = array();
				foreach ( $in['swatch_label'] as $i => $label ) {
					$in['swatches'][ (string) $label ] = (string) ( $in['swatch_color'][ $i ] ?? '' );
				}
				unset( $in['swatch_label'], $in['swatch_color'] );
			}
			Nabta_Brand::update( $in );
			wp_safe_redirect( add_query_arg( 'nabta_msg', 'saved', $redirect . '&tab=' . sanitize_key( (string) ( $_POST['nabta_tab'] ?? 'brand' ) ) ) );
			exit;
		}
		if ( 'export' === $action ) {
			nocache_headers();
			header( 'Content-Type: application/json; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename="nabta-brand-' . gmdate( 'Ymd-His' ) . '.json"' );
			echo Nabta_Brand::export_json(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON download.
			exit;
		}
		if ( 'import' === $action && ! empty( $_FILES['brand_file']['tmp_name'] ) ) {
			$json = file_get_contents( (string) $_FILES['brand_file']['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$r    = Nabta_Brand::import_json( (string) $json );
			wp_safe_redirect( add_query_arg( 'nabta_msg', is_wp_error( $r ) ? 'import_error' : 'imported', $redirect . '&tab=tools' ) );
			exit;
		}
		if ( 'setup' === $action ) {
			$log = Nabta_Setup::run( array( 'demo' => ! empty( $_POST['demo'] ) ) );
			set_transient( 'nabta_setup_log_' . get_current_user_id(), $log, 300 );
			wp_safe_redirect( add_query_arg( 'nabta_msg', 'setup', $redirect . '&tab=tools' ) );
			exit;
		}
		if ( 'reset' === $action ) {
			Nabta_Brand::reset();
			wp_safe_redirect( add_query_arg( 'nabta_msg', 'reset', $redirect ) );
			exit;
		}
	}

	public static function render(): void {
		$b   = Nabta_Brand::all();
		$tab = sanitize_key( (string) ( $_GET['tab'] ?? 'brand' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$msg = sanitize_key( (string) ( $_GET['nabta_msg'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$log = get_transient( 'nabta_setup_log_' . get_current_user_id() );
		require NABTA_CORE_DIR . 'admin/views/settings.php';
	}

	/* ---------- field helpers used by the view ---------- */

	public static function text( string $key, string $label, array $b, string $type = 'text', string $help = '', string $dir = '' ): void {
		$value = Nabta_Brand::get( $key, '' );
		$name  = 'brand[' . str_replace( '.', '][', $key ) . ']';
		$id    = 'nabta-' . str_replace( '.', '-', $key );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'textarea' === $type ) {
			echo '<textarea class="large-text" rows="3" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( (string) $value ) . '</textarea>';
		} elseif ( 'color' === $type ) {
			echo '<input type="text" class="nabta-color" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '" data-default-color="' . esc_attr( (string) $value ) . '">';
		} elseif ( 'media' === $type ) {
			$value = (int) $value;
			echo '<div class="nabta-media" data-target="' . esc_attr( $id ) . '"><input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '"><span class="nabta-media__preview">' . ( $value ? wp_get_attachment_image( $value, 'thumbnail' ) : '' ) . '</span> <button type="button" class="button nabta-media__pick">' . esc_html__( 'Choose image', 'nabta-core' ) . '</button> <button type="button" class="button-link nabta-media__clear">' . esc_html__( 'Remove', 'nabta-core' ) . '</button></div>';
		} elseif ( 'number' === $type ) {
			echo '<input type="number" min="4" max="48" class="small-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '">';
		} else {
			// Product slugs are stored URL-encoded (Arabic); show them readable. Lookups accept either form.
			$shown = str_ends_with( $key, '.product' ) ? urldecode( (string) $value ) : (string) $value;
			echo '<input type="' . esc_attr( $type ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $shown ) . '"' . ( $dir ? ' dir="' . esc_attr( $dir ) . '"' : '' ) . '>';
		}
		if ( '' !== $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}

	public static function checkbox( string $key, string $label, string $help = '' ): void {
		$value = (bool) Nabta_Brand::get( $key, false );
		$name  = 'brand[' . $key . ']';
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td><label><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( $value, true, false ) . '> ' . esc_html( $help ) . '</label></td></tr>';
	}
}
