<?php
/** Transition only: delete this file once Elementor is removed. */
defined( 'ABSPATH' ) || exit;

/* The theme draws the header, footer, city and nursing-home pages, not Elementor's Theme Builder. */
add_action( 'elementor/theme/register_locations', function ( $m ) {
	if ( method_exists( $m, 'register_all_core_location' ) ) {
		$m->register_all_core_location();
	}
} );
add_filter( 'elementor/theme/need_override_location', '__return_false', 99 );
