<?php
/** "Top 5" is no longer offered: its two pages lead to the home page, and it is not mentioned in other pages. */
defined( 'ABSPATH' ) || exit;

function gf_retired_pages() {
	return array( 'top-5', 'thankyou-top5' );
}

function gf_retire_text( $t ) {
	if ( ! $t || ! preg_match( '~top[- ]?5~i', $t ) ) {
		return $t;
	}
	$t = strtr( $t, array(
		'שבחרתם בשירות TOP 5'               => 'שבחרתם בשירות שלנו',
		'בתי אבות מומלצים Top 5'            => 'בתי אבות מומלצים',
		'מתוך Top 5 של דירוג'               => 'מתוך דירוג',
		'פרימיום - Top 5'                   => 'פרימיום',
		'בבניית Top 5 מותאם'                => 'בבניית רשימה מותאמת',
		'בניית Top 5 מותאם'                 => 'בניית רשימה מותאמת',
		'4) Top 5 וכלים'                    => '4) התאמה אישית וכלים',
		'שירות Top 5 מבוסס'                 => 'שירות ההתאמה מבוסס',
		'התאמות Top 5 לפי'                  => 'התאמות לפי',
		'Top 5 בתי אבות בהתאמה'             => 'בתי אבות בהתאמה',
		'בין Top 5 לבין'                    => 'בין התאמה אישית לבין',
		'Top 5 הוא תהליך התאמה אישי:'       => 'התאמה אישית היא תהליך:',
		'עם Top 5 אמיתי המבוסס'             => 'המבוסס',
		'עם Top 5 אמיתי'                    => 'עם התאמה אמיתית',
		'התאמה אישית לפי Top 5'             => 'התאמה אישית',
		'Top 5 מותאם אישית'                 => 'רשימה מותאמת אישית',
		' (Top 5)'                          => '',
	) );
	return $t;
}
add_filter( 'the_content', 'gf_retire_text', 1 );
add_filter( 'wp_insert_post_data', function ( $d ) {
	if ( in_array( $d['post_type'], array( 'page', 'post' ), true ) ) {
		$d['post_content'] = wp_slash( gf_retire_text( wp_unslash( $d['post_content'] ) ) );
	}
	return $d;
} );

add_action( 'template_redirect', function () {
	$p = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	if ( in_array( basename( $p ), gf_retired_pages(), true ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 0 );

/** Once: the pages become drafts, so they leave the site map and the search. */
add_action( 'admin_init', function () {
	if ( get_option( 'gf_retired_done' ) ) {
		return;
	}
	update_option( 'gf_retired_done', 1, false );
	foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => 'custom_permalink' ) ) as $p ) { // phpcs:ignore
		if ( in_array( trim( get_post_meta( $p->ID, 'custom_permalink', true ), '/' ), gf_retired_pages(), true ) ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
		}
	}
	foreach ( gf_retired_pages() as $s ) {
		$p = get_page_by_path( $s );
		if ( $p && 'publish' === $p->post_status ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
		}
	}
} );
