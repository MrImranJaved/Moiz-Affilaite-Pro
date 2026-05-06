<?php
/**
 * Plugin Name:       Moiz Affiliate Pro
 * Plugin URI:        https://moiz.pro/affiliate-pro
 * Description:       Convert WooCommerce into a high-performance affiliate engine with FMTC, AWIN, and CJ integrations.
 * Version:           1.0.0
 * Author:            Moiz
 * Author URI:        https://moiz.pro
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       moiz-affiliate-pro
 * Domain Path:       /languages
 *
 * @package           Moiz\AffiliatePro
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define Constants.
define( 'MOIZ_AFFILIATE_PRO_VERSION', '1.0.0' );
define( 'MOIZ_AFFILIATE_PRO_PATH', plugin_dir_path( __FILE__ ) );
define( 'MOIZ_AFFILIATE_PRO_URL', plugin_dir_url( __FILE__ ) );

/**
 * Autoload Classes.
 */
if ( file_exists( MOIZ_AFFILIATE_PRO_PATH . 'vendor/autoload.php' ) ) {
	require_once MOIZ_AFFILIATE_PRO_PATH . 'vendor/autoload.php';
}

/**
 * Initialize the Plugin.
 */
function moiz_affiliate_pro_init() {
	if ( class_exists( 'Moiz\\AffiliatePro\\Core\\Plugin' ) ) {
		\Moiz\AffiliatePro\Core\Plugin::instance();
	}
}
add_action( 'plugins_loaded', 'moiz_affiliate_pro_init' );
