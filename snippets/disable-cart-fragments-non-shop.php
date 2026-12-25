<?php
/**
 * Disable WooCommerce Cart Fragments on non-e-commerce pages
 * to reduce mobile TBT and unnecessary admin-ajax / wc-ajax calls.
 *
 * @package NosaDijital_WooSnippets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		return;
	}
	wp_dequeue_script( 'wc-cart-fragments' );
}, 99 );
