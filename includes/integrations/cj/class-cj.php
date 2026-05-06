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
			return array();
		}

		// CJ API integration logic.
		return array();
	}
}
