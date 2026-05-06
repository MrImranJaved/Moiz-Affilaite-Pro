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
			return array();
		}

		// AWIN API integration logic.
		return array();
	}
}
