<?php
/**
 * Brand settings view. Variables: $b (brand array), $tab, $msg, $log.
 *
 * @var array $b
 * @var string $tab
 * @var string $msg
 * @var array|false $log
 */

defined( 'ABSPATH' ) || exit;

$tabs = array(
	'brand'    => __( 'Identity', 'nabta-core' ),
	'contact'  => __( 'Contact & social', 'nabta-core' ),
	'homepage' => __( 'Homepage sections', 'nabta-core' ),
	'shop'     => __( 'Shop rules', 'nabta-core' ),
	'tools'    => __( 'Tools', 'nabta-core' ),
);
$tab   = isset( $tabs[ $tab ] ) ? $tab : 'brand';
$base  = admin_url( 'admin.php?page=nabta-brand' );
$icons = array( 'truck', 'cash', 'chat', 'badge', 'package', 'returns', 'shield', 'clock', 'phone', 'star', 'gift', 'store', 'check', 'wallet', 'headphones', 'smartphone', 'laptop', 'cable', 'pin', 'tag' );
?>
<div class="wrap nabta-admin">
	<h1><?php esc_html_e( 'Nabta brand settings', 'nabta-core' ); ?></h1>
	<?php if ( 'saved' === $msg ) : ?><div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'nabta-core' ); ?></p></div><?php endif; ?>
	<?php if ( 'imported' === $msg ) : ?><div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Brand imported.', 'nabta-core' ); ?></p></div><?php endif; ?>
	<?php if ( 'import_error' === $msg ) : ?><div class="notice notice-error is-dismissible"><p><?php esc_html_e( 'The file is not a Nabta brand export.', 'nabta-core' ); ?></p></div><?php endif; ?>
	<?php if ( 'reset' === $msg ) : ?><div class="notice notice-warning is-dismissible"><p><?php esc_html_e( 'Brand reset to defaults.', 'nabta-core' ); ?></p></div><?php endif; ?>
	<?php if ( 'setup' === $msg ) : ?><div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Setup finished. The log is below.', 'nabta-core' ); ?></p></div><?php endif; ?>

	<nav class="nav-tab-wrapper">
		<?php foreach ( $tabs as $key => $label ) : ?>
			<a class="nav-tab <?php echo $key === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', $key, $base ) ); ?>"><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</nav>

	<?php if ( 'tools' !== $tab ) : ?>
	<form method="post" action="<?php echo esc_url( $base ); ?>">
		<?php wp_nonce_field( 'nabta_brand_save' ); ?>
		<input type="hidden" name="nabta_action" value="save">
		<input type="hidden" name="nabta_tab" value="<?php echo esc_attr( $tab ); ?>">

		<?php if ( 'brand' === $tab ) : ?>
			<table class="form-table" role="presentation">
				<?php Nabta_Admin::text( 'name', __( 'Store name', 'nabta-core' ), $b, 'text', __( 'Shown in the header, titles and e-mails. The site title is kept in sync by the setup command.', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'tagline', __( 'Tagline', 'nabta-core' ), $b ); ?>
				<?php Nabta_Admin::text( 'logo_id', __( 'Logo', 'nabta-core' ), $b, 'media', __( 'SVG or PNG with transparent background, at least 320 px wide. Leave empty to show the store name as a wordmark.', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'color_primary', __( 'Primary colour', 'nabta-core' ), $b, 'color', __( 'Buttons, links, active states. Keep at least 4.5:1 contrast against white.', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'color_primary_ink', __( 'Text on primary', 'nabta-core' ), $b, 'color' ); ?>
				<?php Nabta_Admin::text( 'color_accent', __( 'Sale accent', 'nabta-core' ), $b, 'color', __( 'Used only for discounts and badges.', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'color_accent_ink', __( 'Text on accent', 'nabta-core' ), $b, 'color' ); ?>
				<?php Nabta_Admin::checkbox( 'announcement_enabled', __( 'Announcement bar', 'nabta-core' ), __( 'Show the announcement bar above the header', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'announcement', __( 'Announcement text', 'nabta-core' ), $b, 'text', __( 'Only true statements: delivery coverage, payment method, working hours.', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'footer_about', __( 'Footer description', 'nabta-core' ), $b, 'textarea' ); ?>
				<?php Nabta_Admin::text( 'copyright', __( 'Copyright line', 'nabta-core' ), $b, 'text', __( 'Leave empty for "© year store name".', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::checkbox( 'demo_mode', __( 'Demo mode', 'nabta-core' ), __( 'Show the demo notice on the storefront and demo wording in the payment method', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'demo_notice', __( 'Demo notice text', 'nabta-core' ), $b, 'textarea' ); ?>
			</table>
		<?php elseif ( 'contact' === $tab ) : ?>
			<table class="form-table" role="presentation">
				<?php Nabta_Admin::text( 'contact_phone', __( 'Phone', 'nabta-core' ), $b, 'text', '', 'ltr' ); ?>
				<?php Nabta_Admin::text( 'whatsapp', __( 'WhatsApp number', 'nabta-core' ), $b, 'text', __( 'International format without spaces, e.g. 201000000000. Empty hides the WhatsApp links.', 'nabta-core' ), 'ltr' ); ?>
				<?php Nabta_Admin::text( 'contact_email', __( 'Contact e-mail', 'nabta-core' ), $b, 'email', __( 'Receives contact-form messages; also used as the WooCommerce sender address by the setup command.', 'nabta-core' ), 'ltr' ); ?>
				<?php Nabta_Admin::text( 'address', __( 'Address', 'nabta-core' ), $b ); ?>
				<?php Nabta_Admin::text( 'hours', __( 'Working hours', 'nabta-core' ), $b ); ?>
				<?php foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'tiktok' => 'TikTok', 'youtube' => 'YouTube' ) as $net => $label ) : ?>
					<?php Nabta_Admin::text( 'social.' . $net, $label, $b, 'url', '', 'ltr' ); ?>
				<?php endforeach; ?>
			</table>
		<?php elseif ( 'homepage' === $tab ) : ?>
			<h2><?php esc_html_e( 'Hero slides', 'nabta-core' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Up to three slides. Pick a product by its slug to pull its real name, price, image and sale end date; the other fields override what the product supplies. Leave all slides empty to show the best real deals automatically.', 'nabta-core' ); ?></p>
			<?php foreach ( $b['hero'] as $i => $slide ) : ?>
				<fieldset class="nabta-fieldset"><legend><?php echo esc_html( sprintf( __( 'Slide %d', 'nabta-core' ), $i + 1 ) ); ?></legend>
				<table class="form-table" role="presentation">
					<?php Nabta_Admin::text( "hero.$i.product", __( 'Product slug', 'nabta-core' ), $b, 'text', '', 'ltr' ); ?>
					<?php Nabta_Admin::text( "hero.$i.title", __( 'Title', 'nabta-core' ), $b ); ?>
					<?php Nabta_Admin::text( "hero.$i.text", __( 'Text', 'nabta-core' ), $b, 'textarea' ); ?>
					<?php Nabta_Admin::text( "hero.$i.label", __( 'Button label', 'nabta-core' ), $b ); ?>
					<?php Nabta_Admin::text( "hero.$i.url", __( 'Button link', 'nabta-core' ), $b, 'url', '', 'ltr' ); ?>
					<?php Nabta_Admin::text( "hero.$i.image", __( 'Image', 'nabta-core' ), $b, 'media' ); ?>
				</table></fieldset>
			<?php endforeach; ?>
			<h2><?php esc_html_e( 'Shopping facts strip', 'nabta-core' ); ?></h2>
			<?php foreach ( $b['trust'] as $i => $t ) : ?>
				<fieldset class="nabta-fieldset"><legend><?php echo esc_html( sprintf( __( 'Fact %d', 'nabta-core' ), $i + 1 ) ); ?></legend>
				<table class="form-table" role="presentation">
					<tr><th scope="row"><label for="trust-icon-<?php echo (int) $i; ?>"><?php esc_html_e( 'Icon', 'nabta-core' ); ?></label></th><td><select id="trust-icon-<?php echo (int) $i; ?>" name="brand[trust][<?php echo (int) $i; ?>][icon]"><?php foreach ( $icons as $ic ) : ?><option value="<?php echo esc_attr( $ic ); ?>" <?php selected( $t['icon'], $ic ); ?>><?php echo esc_html( $ic ); ?></option><?php endforeach; ?></select></td></tr>
					<?php Nabta_Admin::text( "trust.$i.title", __( 'Title', 'nabta-core' ), $b ); ?>
					<?php Nabta_Admin::text( "trust.$i.text", __( 'Text', 'nabta-core' ), $b, 'textarea' ); ?>
				</table></fieldset>
			<?php endforeach; ?>
			<h2><?php esc_html_e( '"Why us" block', 'nabta-core' ); ?></h2>
			<?php foreach ( $b['whyus'] as $i => $t ) : ?>
				<fieldset class="nabta-fieldset"><legend><?php echo esc_html( sprintf( __( 'Reason %d', 'nabta-core' ), $i + 1 ) ); ?></legend>
				<table class="form-table" role="presentation">
					<tr><th scope="row"><label for="whyus-icon-<?php echo (int) $i; ?>"><?php esc_html_e( 'Icon', 'nabta-core' ); ?></label></th><td><select id="whyus-icon-<?php echo (int) $i; ?>" name="brand[whyus][<?php echo (int) $i; ?>][icon]"><?php foreach ( $icons as $ic ) : ?><option value="<?php echo esc_attr( $ic ); ?>" <?php selected( $t['icon'], $ic ); ?>><?php echo esc_html( $ic ); ?></option><?php endforeach; ?></select></td></tr>
					<?php Nabta_Admin::text( "whyus.$i.title", __( 'Title', 'nabta-core' ), $b ); ?>
					<?php Nabta_Admin::text( "whyus.$i.text", __( 'Text', 'nabta-core' ), $b, 'textarea' ); ?>
				</table></fieldset>
			<?php endforeach; ?>
			<p class="description"><?php esc_html_e( 'Section order and the remaining sections (categories, deals, new arrivals, banner, brands, FAQ) are edited on the homepage itself as shortcodes.', 'nabta-core' ); ?></p>
		<?php elseif ( 'shop' === $tab ) : ?>
			<table class="form-table" role="presentation">
				<?php Nabta_Admin::checkbox( 'eg_only', __( 'Egypt only', 'nabta-core' ), __( 'Restrict selling and shipping to Egypt and validate Egyptian mobile numbers', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::checkbox( 'coupons', __( 'Coupons', 'nabta-core' ), __( 'Show coupon fields in the cart and checkout', 'nabta-core' ) ); ?>
				<?php Nabta_Admin::text( 'products_per_page', __( 'Products per page', 'nabta-core' ), $b, 'number' ); ?>
			</table>
			<h2><?php esc_html_e( 'Colour swatches', 'nabta-core' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Map colour attribute values (as written on the product) to swatch colours.', 'nabta-core' ); ?></p>
			<table class="widefat striped nabta-swatches" id="nabta-swatches">
				<thead><tr><th><?php esc_html_e( 'Attribute value', 'nabta-core' ); ?></th><th><?php esc_html_e( 'Colour', 'nabta-core' ); ?></th><th></th></tr></thead>
				<tbody>
				<?php foreach ( $b['swatches'] as $label => $hex ) : ?>
					<tr><td><input type="text" name="brand[swatch_label][]" value="<?php echo esc_attr( $label ); ?>"></td><td><input type="text" class="nabta-color" name="brand[swatch_color][]" value="<?php echo esc_attr( $hex ); ?>"></td><td><button type="button" class="button-link nabta-row-remove"><?php esc_html_e( 'Remove', 'nabta-core' ); ?></button></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p><button type="button" class="button" id="nabta-swatch-add"><?php esc_html_e( 'Add colour', 'nabta-core' ); ?></button></p>
		<?php endif; ?>

		<?php submit_button( __( 'Save settings', 'nabta-core' ) ); ?>
	</form>
	<?php else : ?>
		<div class="nabta-tools">
			<section class="card">
				<h2><?php esc_html_e( 'Brand file', 'nabta-core' ); ?></h2>
				<p><?php esc_html_e( 'Export the brand as JSON to reuse it on another install, or import a file produced here.', 'nabta-core' ); ?></p>
				<form method="post" action="<?php echo esc_url( $base ); ?>" style="display:inline-block"><?php wp_nonce_field( 'nabta_brand_save' ); ?><input type="hidden" name="nabta_action" value="export"><?php submit_button( __( 'Download brand.json', 'nabta-core' ), 'secondary', 'submit', false ); ?></form>
				<form method="post" action="<?php echo esc_url( $base ); ?>" enctype="multipart/form-data" style="display:inline-block;margin-inline-start:1em"><?php wp_nonce_field( 'nabta_brand_save' ); ?><input type="hidden" name="nabta_action" value="import"><input type="file" name="brand_file" accept="application/json" required> <?php submit_button( __( 'Import', 'nabta-core' ), 'secondary', 'submit', false ); ?></form>
			</section>
			<section class="card">
				<h2><?php esc_html_e( 'Setup', 'nabta-core' ); ?></h2>
				<p><?php esc_html_e( 'Runs the idempotent setup (language packs, store settings, shipping zone, pages, menus). Tick "demo data" to also create demo products, coupons and test customers. Same as `wp nabta setup`.', 'nabta-core' ); ?></p>
				<form method="post" action="<?php echo esc_url( $base ); ?>"><?php wp_nonce_field( 'nabta_brand_save' ); ?><input type="hidden" name="nabta_action" value="setup"><label><input type="checkbox" name="demo" value="1"> <?php esc_html_e( 'Include demo data', 'nabta-core' ); ?></label> <?php submit_button( __( 'Run setup', 'nabta-core' ), 'primary', 'submit', false ); ?></form>
				<?php if ( is_array( $log ) && $log ) : ?><pre class="nabta-log"><?php echo esc_html( implode( "\n", $log ) ); ?></pre><?php endif; ?>
			</section>
			<section class="card">
				<h2><?php esc_html_e( 'Client pack', 'nabta-core' ); ?></h2>
				<p><?php esc_html_e( 'The full sanitised export (brand, settings, pages, menus, catalogue, media) runs from the command line so the files land outside the web root:', 'nabta-core' ); ?></p>
				<pre>wp nabta export --out=/path/outside/webroot --with-media
wp nabta import --from=/path/to/pack</pre>
			</section>
			<?php if ( class_exists( 'WooChat' ) || defined( 'WOOCHAT_VERSION' ) || function_exists( 'woochat_agent_capability' ) ) : ?>
			<section class="card">
				<h2><?php esc_html_e( 'Support widget', 'nabta-core' ); ?></h2>
				<p><?php esc_html_e( 'The live-chat title and launcher colour follow the brand name and primary colour above. Greeting, offline text, working hours, position and quick replies live in the WooChat settings.', 'nabta-core' ); ?></p>
				<p><a class="button button-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=woochat-settings' ) ); ?>"><?php esc_html_e( 'Open WooChat settings', 'nabta-core' ); ?></a> <a class="button button-secondary" href="<?php echo esc_url( admin_url( 'admin.php?page=woochat-inbox' ) ); ?>"><?php esc_html_e( 'Open the inbox', 'nabta-core' ); ?></a></p>
			</section>
			<?php endif; ?>
			<section class="card">
				<h2><?php esc_html_e( 'Reset', 'nabta-core' ); ?></h2>
				<form method="post" action="<?php echo esc_url( $base ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Reset all brand settings to the defaults (site title and tagline, default colours, empty contact details)?', 'nabta-core' ) ); ?>');"><?php wp_nonce_field( 'nabta_brand_save' ); ?><input type="hidden" name="nabta_action" value="reset"><?php submit_button( __( 'Reset brand to defaults', 'nabta-core' ), 'delete', 'submit', false ); ?></form>
			</section>
		</div>
	<?php endif; ?>
</div>
