<?php
/**
 * Small helpers: franchise URLs and inline icons.
 */

/**
 * Link to the Franchise page (or a model page under it).
 * Falls back to the home page section until those pages are created.
 */
function chaatco_franchise_url( $slug = '' ) {
	if ( $slug ) {
		$child = get_page_by_path( 'franchise/' . $slug );
		if ( $child ) {
			return get_permalink( $child );
		}
	}
	$page = get_page_by_path( 'franchise' );
	if ( $page ) {
		return get_permalink( $page ) . ( $slug ? '#models' : '' );
	}
	return home_url( '/#franchise' );
}

/** Link that lands on the callback form. */
function chaatco_enquire_url() {
	$page = get_page_by_path( 'franchise' );
	return $page ? get_permalink( $page ) . '#enquire' : home_url( '/#contact' );
}

/** True when the current page is the Franchise page or one of its children. */
function chaatco_is_franchise_section() {
	if ( ! is_page() ) {
		return false;
	}
	$id = get_queried_object_id();
	return 'franchise' === get_post_field( 'post_name', $id ) || 'franchise' === get_post_field( 'post_name', wp_get_post_parent_id( $id ) );
}

/** Inline stroke icon. Paths are static and trusted. */
function chaatco_icon( $name, $size = 24 ) {
	$paths = array(
		'packet'   => '<path d="M5 3h14v4H5z"/><path d="M6 7l-1 14h14l-1-14"/><path d="M9 12h6"/>',
		'chef'     => '<path d="M7 14a4 4 0 1 1 1.5-7.7A4 4 0 0 1 16 6a4 4 0 0 1 1 8"/><path d="M7 14v6h10v-6"/><path d="M4 4l16 16"/>',
		'rocket'   => '<path d="M12 3c3 2 5 5 5 9l-2 3H9l-2-3c0-4 2-7 5-9z"/><circle cx="12" cy="10" r="1.6"/><path d="M9 15l-2 4 3-1M15 15l2 4-3-1"/>',
		'shield'   => '<path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
		'store'    => '<path d="M4 9l1-5h14l1 5"/><path d="M4 9a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0A2.7 2.7 0 0 0 20 9"/><path d="M5 12v8h14v-8"/><path d="M10 20v-4h4v4"/>',
		'cafe'     => '<path d="M5 8h12v6a5 5 0 0 1-5 5h-2a5 5 0 0 1-5-5V8z"/><path d="M17 10h2a2 2 0 0 1 0 4h-2"/><path d="M8 3v2M12 3v2"/>',
		'bag'      => '<path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
		'pin'      => '<path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'whatsapp' => '<path d="M4 20l1.3-4.2A8 8 0 1 1 8.4 18.8L4 20z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 .8a4 4 0 0 1-1.8-1.8l.8-1-1-2L9 9.5z"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'    => '<path d="M5 12l4 4 10-10"/>',
		'spark'    => '<path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2 2-6z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/** Link to the Our Products page (falls back to the home page section). */
function chaatco_products_url() {
	$page = get_page_by_path( 'products' );
	return $page ? get_permalink( $page ) : home_url( '/#products' );
}

/** Link to the About Us page (falls back to the home page section). */
function chaatco_about_url() {
	$page = get_page_by_path( 'about' );
	return $page ? get_permalink( $page ) : home_url( '/#about' );
}