<?php
/**
 * Add Turkish B2B Billing Tax Office & Tax/Identity Number fields
 * to WooCommerce Classic Checkout (HPOS compatible).
 *
 * @package NosaDijital_WooSnippets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'woocommerce_billing_fields', function ( $fields ) {
	$fields['billing_tax_office'] = array(
		'label'       => 'Vergi Dairesi',
		'placeholder' => 'Örn. Çankaya Vergi Dairesi',
		'required'    => false,
		'class'       => array( 'form-row-first' ),
		'priority'    => 115,
	);

	$fields['billing_tax_number'] = array(
		'label'       => 'Vergi No / T.C. Kimlik No',
		'placeholder' => '10 veya 11 haneli numara',
		'required'    => false,
		'class'       => array( 'form-row-last' ),
		'clear'       => true,
		'priority'    => 116,
	);

	return $fields;
} );

add_action( 'woocommerce_checkout_create_order', function ( $order, $data ) {
	if ( ! empty( $_POST['billing_tax_office'] ) ) {
		$order->update_meta_data( '_billing_tax_office', sanitize_text_field( wp_unslash( $_POST['billing_tax_office'] ) ) );
	}
	if ( ! empty( $_POST['billing_tax_number'] ) ) {
		$digits = preg_replace( '/\D+/', '', wp_unslash( $_POST['billing_tax_number'] ) );
		$order->update_meta_data( '_billing_tax_number', sanitize_text_field( $digits ) );
	}
}, 10, 2 );

add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	$office = $order->get_meta( '_billing_tax_office' );
	$number = $order->get_meta( '_billing_tax_number' );
	if ( $office ) {
		echo '<p><strong>Vergi Dairesi:</strong> ' . esc_html( $office ) . '</p>';
	}
	if ( $number ) {
		echo '<p><strong>Vergi / T.C. No:</strong> ' . esc_html( $number ) . '</p>';
	}
} );
