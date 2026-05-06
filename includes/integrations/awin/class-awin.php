<?php
/**
 * AWIN Network implementation.
 *
 * @package Moiz\AffiliatePro\Integrations
 */

namespace Moiz\AffiliatePro\Integrations;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AWIN Class.
 */
class AWIN extends Network {

	/**
	 * Constructor.
	 *
	 * @param string $api_key API Key.
	 */
	public function __construct( $api_key = '' ) {
		parent::__construct( $api_key );
		$this->id   = 'awin';
		$this->name = 'AWIN';
	}

	/**
	 * Validate AWIN API Key.
	 *
	 * @return bool
	 */
	public function is_validated() {
		return ! empty( $this->api_key );
	}

	/**
	 * Fetch deals from AWIN.
	 */
	public function fetch_deals() {
		if ( ! $this->is_validated() ) {
			return $this->get_mock_deals();
		}

		// AWIN API integration logic.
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
				'network_id'    => 'awin_mock_1',
				'network'       => 'awin',
				'title'         => 'AWIN Special: 15% Cashback',
				'description'   => 'Shop through our AWIN link and get 15% cashback on all electronics.',
				'price'         => '0.00',
				'affiliate_url' => 'https://awin.com/mock-deal-1',
				'image_url'     => 'https://via.placeholder.com/300x300.png?text=AWIN+Deal+1',
			),
		);
	}
}
