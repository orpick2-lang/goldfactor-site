<?php
/** One wording everywhere: "אמנת השירות של גולד פקטור". Older texts say "אמנת שירות גולד פקטור". */
defined( 'ABSPATH' ) || exit;

function gf_proof( $t ) {
	if ( is_string( $t ) ) { // The client's wording: the list grew, so no number is named.
		$t = str_replace( 'בפגישת ייעוץ נתמקד בחמישה תחומים מרכזיים', 'בפגישת הייעוץ נתמקד במספר תחומים מרכזיים', $t );
		if ( strpos( $t, 'reauth=1' ) ) { // A sign-in address that was once pasted as the link to Pillow.
			$t = preg_replace( '~href="[^"]*/pillow\?[^"]*reauth=1[^"]*"~', 'href="' . esc_url( home_url( '/pillow-booking/' ) ) . '"', $t );
		}
	}
	if ( ! is_string( $t ) || false === strpos( $t, 'אמנת שירות' ) ) {
		return $t;
	}
	return preg_replace(
		array( '~אמנת שירות(?: של)? גולד פקטור~u', '~>אמנת שירות<~u', '~תו איכות(</a>)? ואמנת שירות~u' ),
		array( 'אמנת השירות של גולד פקטור', '>אמנת השירות<', 'תו האיכות$1 ואמנת השירות' ),
		$t
	);
}
add_filter( 'the_content', 'gf_proof', 1 );
add_filter( 'the_content', 'gf_proof', 60 ); // words that a picture or a block adds
add_filter( 'wp_insert_post_data', function ( $d ) {
	if ( in_array( $d['post_type'], array( 'page', 'post', 'nursing' ), true ) ) {
		$d['post_content'] = wp_slash( gf_proof( wp_unslash( $d['post_content'] ) ) );
	}
	return $d;
}, 120 );
add_filter( 'wp_get_attachment_image_attributes', function ( $a ) {
	$a['alt'] = gf_proof( isset( $a['alt'] ) ? $a['alt'] : '' );
	return $a;
} );
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $gf_f ) {
	add_filter( $gf_f, 'gf_proof' );
}
