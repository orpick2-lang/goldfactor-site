<?php
/** Search as you type: one small list of the whole site, fetched when the search opens. */
defined( 'ABSPATH' ) || exit;

/** @return array rows of: title, address, kind (home, area, guide, page), place */
function gf_find_list() {
	$out = get_transient( 'gf_find' );
	if ( is_array( $out ) ) {
		return $out;
	}
	$out  = array();
	$rel  = function ( $u ) { return wp_make_link_relative( $u ); };
	$name = function ( $t ) { return html_entity_decode( wp_strip_all_tags( $t ), ENT_QUOTES, 'UTF-8' ); };
	$tax  = get_terms( array( 'taxonomy' => 'seniorliving', 'hide_empty' => true ) );
	foreach ( is_array( $tax ) ? $tax : array() as $t ) {
		$out[] = array( $name( $t->name ), $rel( get_term_link( $t ) ), 'area', '' );
	}
	$menu = array();
	foreach ( get_nav_menu_locations() as $m ) { // Of the pages, only those that the menus lead to.
		foreach ( (array) wp_get_nav_menu_items( $m ) as $i ) {
			$menu[ untrailingslashit( rawurldecode( $rel( $i->url ) ) ) ] = $i->title;
		}
	}
	foreach ( get_posts( array( 'post_type' => array( 'nursing', 'page', 'post' ), 'post_status' => 'publish', 'numberposts' => -1, 'has_password' => false ) ) as $p ) {
		$home = 'nursing' === $p->post_type;
		$url  = $rel( get_permalink( $p ) );
		if ( $home ? ( 'lux' === gf( 'badge', $p->ID ) || false !== stripos( $p->post_title, 'lux care' ) ) : ( ( 'page' === $p->post_type && ! isset( $menu[ untrailingslashit( rawurldecode( $url ) ) ] ) ) || '1' === get_post_meta( $p->ID, '_yoast_wpseo_meta-robots-noindex', true ) || (int) get_option( 'page_on_front' ) === $p->ID ) ) {
			continue; // Lux care homes are not listed by name; hidden pages stay hidden.
		}
		$t = get_the_title( $p );
		if ( ! $home && ! preg_match( '/\p{Hebrew}/u', $t ) ) { // A page with only a working title: the name it has in the menu.
			$t = $menu[ untrailingslashit( rawurldecode( $url ) ) ] ?? $t;
		}
		$out[] = array( $name( $t ), $url, $home ? 'home' : ( 'post' === $p->post_type || gf( 'author', $p->ID ) ? 'guide' : 'page' ), $home ? (string) gf( 'city_label', $p->ID ) : '' );
	}
	set_transient( 'gf_find', $out, DAY_IN_SECONDS );
	return $out;
}
add_action( 'template_redirect', function () {
	if ( isset( $_GET['gf-find'] ) ) { // phpcs:ignore
		header( 'X-Robots-Tag: noindex' );
		header( 'Cache-Control: public, max-age=3600' );
		wp_send_json( gf_find_list(), 200, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}
}, 0 );
foreach ( array( 'save_post', 'deleted_post', 'edited_term', 'created_term', 'delete_term' ) as $h ) {
	add_action( $h, function () { delete_transient( 'gf_find' ); } );
}
