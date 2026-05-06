<?php
/**
 * WooCommerce Bridge Class.
 *
 * @package Moiz\AffiliatePro\WooCommerce
 * @since 1.0.0
 */

namespace Moiz\AffiliatePro\WooCommerce;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bridge Class.
 *
 * @package Moiz\AffiliatePro\WooCommerce
 * @since 1.0.0
 */
class Bridge {

	/**
	 * Instance.
	 *
	 * @var Bridge
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return Bridge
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
		add_filter( 'woocommerce_product_add_to_cart_url', array( $this, 'redirect_affiliate_link' ), 10, 2 );
		add_filter( 'woocommerce_product_single_add_to_cart_text', array( $this, 'change_button_text' ), 10, 2 );
		add_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'change_button_text' ), 10, 2 );
	}

	/**
	 * Sync affiliate data to a WooCommerce product.
	 *
	 * @param array $data {
	 *     @type string $title        Product title.
	 *     @type string $description  Product description.
	 *     @type string $price        Product price.
	 *     @type string $network      Network ID (fmtc, awin, cj).
	 *     @type string $network_id   Network's product/deal ID.
	 *     @type string $affiliate_url The actual affiliate link.
	 *     @type string $image_url    Product image URL.
	 * }
	 * @return int|WP_Error Product ID on success, WP_Error on failure.
	 */
	public function sync_product( $data ) {
		if ( ! class_exists( 'WC_Product_External' ) ) {
			return new \WP_Error( 'woocommerce_missing', __( 'WooCommerce is not active.', 'moiz-affiliate-pro' ) );
		}

		// Check if product already exists by network ID.
		$existing_id = $this->get_product_by_network_id( $data['network'], $data['network_id'] );

		$product = $existing_id ? new \WC_Product_External( $existing_id ) : new \WC_Product_External();

		$product->set_name( $data['title'] );
		$product->set_description( $data['description'] );
		$product->set_regular_price( $data['price'] );
		$product->set_product_url( $data['affiliate_url'] );
		$product->set_button_text( sprintf( __( 'Buy on %1$s', 'moiz-affiliate-pro' ), strtoupper( $data['network'] ) ) );
		$product->set_status( 'publish' );

		// Save to get ID if new.
		$product_id = $product->save();

		if ( $product_id ) {
			update_post_meta( $product_id, '_moiz_network_id', $data['network_id'] );
			update_post_meta( $product_id, '_moiz_network_type', $data['network'] );

			// Handle image if provided.
			if ( ! empty( $data['image_url'] ) && ! has_post_thumbnail( $product_id ) ) {
				$this->attach_external_image( $product_id, $data['image_url'] );
			}
		}

		return $product_id;
	}

	/**
	 * Find product by network ID.
	 *
	 * @param string $network Network slug.
	 * @param string $id      Network ID.
	 * @return int|bool
	 */
	private function get_product_by_network_id( $network, $id ) {
		$args = array(
			'post_type'  => 'product',
			'meta_query' => array(
				array(
					'key'   => '_moiz_network_id',
					'value' => $id,
				),
				array(
					'key'   => '_moiz_network_type',
					'value' => $network,
				),
			),
			'fields'     => 'ids',
			'limit'      => 1,
		);

		$products = get_posts( $args );
		return ! empty( $products ) ? $products[0] : false;
	}

	/**
	 * Redirect to affiliate link on add to cart.
	 *
	 * @param string      $url     Default URL.
	 * @param \WC_Product $product Product object.
	 * @return string
	 */
	public function redirect_affiliate_link( $url, $product ) {
		if ( $product->is_type( 'external' ) ) {
			return $product->get_product_url();
		}
		return $url;
	}

	/**
	 * Change button text for affiliate products.
	 *
	 * @param string      $text    Default text.
	 * @param \WC_Product $product Product object.
	 * @return string
	 */
	public function change_button_text( $text, $product ) {
		if ( $product->is_type( 'external' ) ) {
			$network = get_post_meta( $product->get_id(), '_moiz_network_type', true );
			if ( $network ) {
				return sprintf( __( 'View Deal on %1$s', 'moiz-affiliate-pro' ), strtoupper( $network ) );
			}
		}
		return $text;
	}

	/**
	 * Attach external image to product.
	 *
	 * @param int    $product_id Product ID.
	 * @param string $url        Image URL.
	 */
	private function attach_external_image( $product_id, $url ) {
		// Image sideloading logic would go here.
		// For now, placeholder or basic implementation.
	}
}
