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
		if ( ! $this->is_validated() ) {
			return new \WP_Error( 'invalid_key', __( 'FMTC API Key is not validated.', 'moiz-affiliate-pro' ) );
		}

		// FMTC API integration logic.
		// Example: wp_remote_get( 'https://api.fmtc.co/v2/...' );
		return array(); // Return fetched deals.
	}
}
