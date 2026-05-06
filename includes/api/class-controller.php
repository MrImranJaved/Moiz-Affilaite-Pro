<?php
/**
 * REST API Controller.
 *
 * @package Moiz\AffiliatePro\API
 * @since 1.0.0
 */

namespace Moiz\AffiliatePro\API;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Controller Class.
 *
 * @package Moiz\AffiliatePro\API
 * @since 1.0.0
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

		register_rest_route(
			$this->namespace,
			'/pull-deals',
			array(
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'pull_deals' ),
				'permission_callback' => array( $this, 'permissions_check' ),
			)
		);
	}

	/**
	 * Pull deals from a network and sync to WooCommerce.
	 *
	 * @param \WP_REST_Request $request Request object.
	 * @return \WP_REST_Response
	 */
	public function pull_deals( $request ) {
		$params  = $request->get_json_params();
		$network = isset( $params['network'] ) ? $params['network'] : 'fmtc';

		// Instantiate the correct network class.
		$network_instance = null;
		$settings         = get_option( 'moiz_affiliate_settings', array() );

		if ( 'fmtc' === $network ) {
			$api_key          = isset( $settings['fmtc_api_key'] ) ? $settings['fmtc_api_key'] : '';
			$network_instance = new \Moiz\AffiliatePro\Integrations\FMTC( $api_key );
		} elseif ( 'awin' === $network ) {
			$api_key          = isset( $settings['awin_api_key'] ) ? $settings['awin_api_key'] : '';
			$network_instance = new \Moiz\AffiliatePro\Integrations\AWIN( $api_key );
		} elseif ( 'cj' === $network ) {
			$api_key          = isset( $settings['cj_api_key'] ) ? $settings['cj_api_key'] : '';
			$network_instance = new \Moiz\AffiliatePro\Integrations\CJ( $api_key );
		}

		if ( ! $network_instance ) {
			return new \WP_REST_Response( array( 'error' => 'Network not supported.' ), 400 );
		}

		$deals        = $network_instance->fetch_deals();
		$synced_count = 0;

		foreach ( $deals as $deal ) {
			$result = $network_instance->sync_to_woo( $deal );
			if ( ! is_wp_error( $result ) ) {
				++$synced_count;
			}
		}

		return new \WP_REST_Response(
			array(
				'success' => true,
				'message' => sprintf( __( 'Successfully synced %1$d deals from %2$s.', 'moiz-affiliate-pro' ), $synced_count, strtoupper( $network ) ),
			),
			200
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
