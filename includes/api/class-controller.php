<?php
/**
 * REST API Controller.
 *
 * @package Moiz\AffiliatePro\API
 */

namespace Moiz\AffiliatePro\API;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Controller Class.
 */
class Controller {

	/**
	 * Namespace.
	 *
	 * @var string
	 */
	protected $namespace = 'moiz-affiliate/v1';

	/**
	 * Instance.
	 *
	 * @var Controller
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return Controller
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
	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register REST Routes.
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/settings',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_settings' ),
				'permission_callback' => array( $this, 'permissions_check' ),
			)
		);

		register_rest_route(
			$this->namespace,
			'/settings',
			array(
				'methods'             => \WP_REST_Server::EDITABLE,
				'callback'            => array( $this, 'save_settings' ),
				'permission_callback' => array( $this, 'permissions_check' ),
			)
		);
	}

	/**
	 * Check permissions.
	 *
	 * @return bool
	 */
	public function permissions_check() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Get settings.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_settings() {
		$settings = get_option( 'moiz_affiliate_settings', array() );
		return new \WP_REST_Response( $settings, 200 );
	}

	/**
	 * Save settings.
	 *
	 * @param \WP_REST_Request $request Request object.
	 * @return \WP_REST_Response
	 */
	public function save_settings( $request ) {
		$params = $request->get_json_params();
		update_option( 'moiz_affiliate_settings', $params );
		return new \WP_REST_Response( array( 'success' => true ), 200 );
	}
}
