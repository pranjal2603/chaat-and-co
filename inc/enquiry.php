<?php
/**
 * Demo franchise enquiry handler.
 * This intentionally collects nothing and sends no email or personal data.
 */

function chaatco_enquiry_redirect( $status, $return ) {
	$return = wp_validate_redirect( $return, home_url( '/' ) );
	$url    = add_query_arg( 'enquiry', $status, remove_query_arg( 'enquiry', $return ) );
	wp_safe_redirect( $url . '#enquire' );
	exit;
}

function chaatco_handle_franchise_enquiry() {
	$return = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : home_url( '/' );
	chaatco_enquiry_redirect( 'sent', $return );
}
add_action( 'admin_post_nopriv_chaatco_franchise_enquiry', 'chaatco_handle_franchise_enquiry' );
add_action( 'admin_post_chaatco_franchise_enquiry', 'chaatco_handle_franchise_enquiry' );

/** Message shown above the form after a submission. */
function chaatco_enquiry_message() {
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : '';
	$map    = array(
		'sent' => array( 'ok', 'Demo complete — thank you! No information was sent or stored.' ),
	);
	return isset( $map[ $status ] ) ? $map[ $status ] : null;
}