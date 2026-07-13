<?php
/**
 * Plugin Name:       WC Fake Order Generator
 * Plugin URI:        https://hossein.uk
 * Description:       Generate realistic fake WooCommerce orders for local and staging development testing only.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Hossein
 * Author URI:        https://hossein.uk
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wc-fog
 * Domain Path:       /languages
 * WC requires at least: 5.0
 * WC tested up to:   9.0
 *
 * Disclaimer: This plugin is intended only for generating test orders in
 * development or staging environments. The author accepts no responsibility
 * for misuse on production sites or for any abuse by third parties.
 *
 * @package WC_Fake_Order_Generator
 * @author  Hossein <hi@hossein.uk>
 */

// Prevent direct file access.
defined( 'ABSPATH' ) || exit;

// Current plugin version used for asset cache busting.
define( 'WC_FOG_VERSION', '1.0.0' );

// Absolute path to the main plugin file.
define( 'WC_FOG_PLUGIN_FILE', __FILE__ );

// Absolute filesystem path to the plugin directory (with trailing slash).
define( 'WC_FOG_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

// Public URL to the plugin directory (with trailing slash).
define( 'WC_FOG_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Display an admin notice when WooCommerce is missing.
 *
 * @author Hossein <hi@hossein.uk>
 * @return void
 */
function wc_fog_woocommerce_missing_notice() {
	// Output a dismissible-style error notice for administrators.
	echo '<div class="notice notice-error"><p>';
	echo '<strong>' . esc_html__( 'WC Fake Order Generator', 'wc-fog' ) . '</strong> ';
	echo esc_html__( 'requires WooCommerce to be installed and activated.', 'wc-fog' );
	echo '</p></div>';
}

/**
 * Check whether WooCommerce is available before loading the plugin.
 *
 * @author Hossein <hi@hossein.uk>
 * @return bool True when WooCommerce is active, false otherwise.
 */
function wc_fog_check_dependencies() {
	// Stop early if the WooCommerce bootstrap class is not loaded.
	if ( ! class_exists( 'WooCommerce' ) ) {
		// Register the missing-dependency admin notice.
		add_action( 'admin_notices', 'wc_fog_woocommerce_missing_notice' );
		return false;
	}

	// Dependencies are satisfied.
	return true;
}

/**
 * Initialize the plugin after all plugins have loaded.
 *
 * @author Hossein <hi@hossein.uk>
 * @return void
 */
function wc_fog_init() {
	// Abort when WooCommerce is not available.
	if ( ! wc_fog_check_dependencies() ) {
		return;
	}

	// Load the fake data provider used for names, addresses, and helpers.
	require_once WC_FOG_PLUGIN_DIR . 'includes/class-fog-data-provider.php';

	// Load the core order generation engine.
	require_once WC_FOG_PLUGIN_DIR . 'includes/class-fog-generator.php';

	// Load the WordPress admin UI and AJAX handlers.
	require_once WC_FOG_PLUGIN_DIR . 'includes/class-fog-admin.php';

	// Boot the admin interface only in wp-admin requests.
	if ( is_admin() ) {
		FOG_Admin::instance();
	}
}
add_action( 'plugins_loaded', 'wc_fog_init' );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage (HPOS).
 *
 * @author Hossein <hi@hossein.uk>
 * @return void
 */
function wc_fog_declare_wc_feature_compatibility() {
	// Skip when the WooCommerce FeaturesUtil class is unavailable.
	if ( ! class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		return;
	}

	// Tell WooCommerce this plugin supports custom order tables (HPOS).
	\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
		'custom_order_tables',
		WC_FOG_PLUGIN_FILE,
		true
	);
}
add_action( 'before_woocommerce_init', 'wc_fog_declare_wc_feature_compatibility' );

/**
 * Run checks when the plugin is activated.
 *
 * @author Hossein <hi@hossein.uk>
 * @return void
 */
function wc_fog_activate() {
	// Require WooCommerce before allowing activation.
	if ( ! class_exists( 'WooCommerce' ) ) {
		// Deactivate this plugin immediately when WooCommerce is missing.
		deactivate_plugins( plugin_basename( __FILE__ ) );

		// Stop activation with a clear message for the site admin.
		wp_die(
			esc_html__( 'WC Fake Order Generator requires WooCommerce. Please install and activate WooCommerce first.', 'wc-fog' ),
			esc_html__( 'Plugin Activation Error', 'wc-fog' ),
			array( 'back_link' => true )
		);
	}
}
register_activation_hook( __FILE__, 'wc_fog_activate' );
