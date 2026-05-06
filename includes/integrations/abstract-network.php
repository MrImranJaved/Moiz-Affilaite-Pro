<?php
/**
 * Abstract Network class.
 *
 * @package Moiz\AffiliatePro\Integrations
 */

namespace Moiz\AffiliatePro\Integrations;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Base Network Integration.
 */
abstract class Network {

	/**
	 * Network ID.
	 *
	 * @var string
	 */
	protected $id;

	/**
	 * Network Name.
	 *
	 * @var string
	 */
	protected $name;

	/**
	 * Network API Key / ID.
	 *
	 * @var string
	 */
	protected $api_key;

	/**
	 * Constructor.
	 *
	 * @param string $api_key Optional API key for validation.
	 */
	public function __construct( $api_key = '' ) {
		$this->api_key = $api_key;
	}

	/**
	 * Get ID.
	 *
	 * @return string
	 */
	public function get_id() {
		return $this->id;
	}

	/**
	 * Validate the network credentials.
	 *
	 * @return bool
	 */
	abstract public function is_validated();

	/**
	 * Fetch products or deals from the network.
	 *
	 * Only runs if is_validated() returns true.
	 */
	abstract public function fetch_deals();

	/**
	 * Sync product to WooCommerce.
	 *
	 * @param array $data Product data.
	 */
	public function sync_to_woo( $data ) {
		return \Moiz\AffiliatePro\WooCommerce\Bridge::instance()->sync_product( $data );
	}

	/**
	 * Enqueue admin assets specific to this network.
	 */
	public function enqueue_admin_assets() {
		$path = MOIZ_AFFILIATE_PRO_PATH . 'includes/integrations/' . $this->id . '/';
		$url  = MOIZ_AFFILIATE_PRO_URL . 'includes/integrations/' . $this->id . '/';

		if ( file_exists( $path . $this->id . '-admin.css' ) ) {
			wp_enqueue_style( 'moiz-affiliate-' . $this->id . '-css', $url . $this->id . '-admin.css', array(), MOIZ_AFFILIATE_PRO_VERSION );
		}

		if ( file_exists( $path . $this->id . '-admin.js' ) ) {
			wp_enqueue_script( 'moiz-affiliate-' . $this->id . '-js', $url . $this->id . '-admin.js', array( 'jquery' ), MOIZ_AFFILIATE_PRO_VERSION, true );
		}
	}
}
