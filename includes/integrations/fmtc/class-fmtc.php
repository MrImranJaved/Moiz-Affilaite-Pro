<?php
/**
 * FMTC Network implementation.
 *
 * @package Moiz\AffiliatePro\Integrations
 */

namespace Moiz\AffiliatePro\Integrations;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * FMTC Class.
 */
class FMTC extends Network {

	/**
	 * Constructor.
	 *
	 * @param string $api_key API Key.
	 */
	public function __construct( $api_key = '' ) {
		parent::__construct( $api_key );
		$this->id   = 'fmtc';
		$this->name = 'FMTC';
	}

	/**
	 * Validate FMTC API Key.
	 *
	 * @return bool
	 */
	public function is_validated() {
		return ! empty( $this->api_key );
	}

	/**
	 * Fetch deals from FMTC API.
	 */
	public function fetch_deals() {
		// If no key, return mock data for testing.
		if ( ! $this->is_validated() ) {
			return $this->get_mock_deals();
		}

		// Real FMTC API logic would go here.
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
				'network_id'    => 'mock_1',
				'network'       => 'fmtc',
				'title'         => 'Summer Sale: 20% Off All Items',
				'description'   => 'Get a massive discount on our summer collection using this FMTC exclusive deal.',
				'price'         => '0.00',
				'affiliate_url' => 'https://fmtc.co/mock-deal-1',
				'image_url'     => 'https://via.placeholder.com/300x300.png?text=FMTC+Deal+1',
			),
			array(
				'network_id'    => 'mock_2',
				'network'       => 'fmtc',
				'title'         => 'BOGO: Buy One Get One Free',
				'description'   => 'Limited time offer! Buy any accessory and get another one absolutely free.',
				'price'         => '19.99',
				'affiliate_url' => 'https://fmtc.co/mock-deal-2',
				'image_url'     => 'https://via.placeholder.com/300x300.png?text=FMTC+Deal+2',
			),
		);
	}
}
