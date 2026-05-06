<?php
/**
 * CJ Network implementation.
 *
 * @package Moiz\AffiliatePro\Integrations
 */

namespace Moiz\AffiliatePro\Integrations;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CJ Class.
 */
class CJ extends Network {

	/**
	 * Constructor.
	 *
	 * @param string $api_key API Key.
	 */
	public function __construct( $api_key = '' ) {
		parent::__construct( $api_key );
		$this->id   = 'cj';
		$this->name = 'Commission Junction (CJ)';
	}

	/**
	 * Validate CJ API Key.
	 *
	 * @return bool
	 */
	public function is_validated() {
		return ! empty( $this->api_key );
	}

	/**
	 * Fetch deals from CJ.
	 */
	public function fetch_deals() {
		if ( ! $this->is_validated() ) {
			return $this->get_mock_deals();
		}

		// CJ API integration logic.
		return array();
	}

	/**
	 * Generate mock deals for development.
	 *
	 * @return array
	 */
	private function get_mock_deals() {
		return array(
			array(
				'network_id'    => 'cj_mock_1',
				'network'       => 'cj',
				'title'         => 'CJ Deal: $50 Credit on Signup',
				'description'   => 'Join our network through CJ and receive an instant $50 credit to your account.',
				'price'         => '50.00',
				'affiliate_url' => 'https://cj.com/mock-deal-1',
				'image_url'     => 'https://via.placeholder.com/300x300.png?text=CJ+Deal+1',
			),
		);
	}
}
