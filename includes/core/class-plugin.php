<?php
/**
 * Main Plugin Class.
 *
 * @package Moiz\AffiliatePro\Core
 */

namespace Moiz\AffiliatePro\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin Class.
 */
class Plugin {

	/**
	 * Instance of the class.
	 *
	 * @var Plugin
	 */
	private static $instance = null;

	/**
	 * Get the instance of the class.
	 *
	 * @return Plugin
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
		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Include files.
	 */
	private function includes() {
		// Initialize REST API.
		\Moiz\AffiliatePro\API\Controller::instance();

		// Initialize WooCommerce Bridge.
		\Moiz\AffiliatePro\WooCommerce\Bridge::instance();
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		add_action( 'init', array( $this, 'on_init' ) );

		// Register Admin.
		if ( is_admin() ) {
			\Moiz\AffiliatePro\Admin\Menu::instance();
		}
	}

	/**
	 * On Init hook.
	 */
	public function on_init() {
		// Initial logic.
	}
}
