<?php
/**
 * Admin Menu Class.
 *
 * @package Moiz\AffiliatePro\Admin
 */

namespace Moiz\AffiliatePro\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menu Class.
 */
class Menu {

	/**
	 * Instance.
	 *
	 * @var Menu
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return Menu
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Register Admin Menu.
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Affiliate Pro', 'moiz-affiliate-pro' ),
			__( 'Affiliate Pro', 'moiz-affiliate-pro' ),
			'manage_options',
			'moiz-affiliate-pro',
			array( $this, 'render_page' ),
			'dashicons-chart-network',
			25
		);
	}

	/**
	 * Render the React Root.
	 */
	public function render_page() {
		echo '<div id="moiz-affiliate-pro-root"></div>';
	}

	/**
	 * Enqueue React Assets.
	 *
	 * @param string $hook The current admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		if ( 'toplevel_page_moiz-affiliate-pro' !== $hook ) {
			return;
		}

		$asset_file = MOIZ_AFFILIATE_PRO_PATH . 'build/index.asset.php';

		if ( file_exists( $asset_file ) ) {
			$assets = include $asset_file;

			wp_enqueue_script(
				'moiz-affiliate-pro-js',
				MOIZ_AFFILIATE_PRO_URL . 'build/index.js',
				$assets['dependencies'],
				$assets['version'],
				true
			);

			wp_enqueue_style(
				'moiz-affiliate-pro-css',
				MOIZ_AFFILIATE_PRO_URL . 'build/index.css',
				array(),
				$assets['version']
			);

			// Localize for API.
			wp_localize_script(
				'moiz-affiliate-pro-js',
				'moizAffiliateData',
				array(
					'root'  => esc_url_raw( rest_url( 'moiz-affiliate/v1' ) ),
					'nonce' => wp_create_nonce( 'wp_rest' ),
				)
			);
		}
	}
}
