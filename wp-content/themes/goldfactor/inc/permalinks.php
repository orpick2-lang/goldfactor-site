<?php
/**
 * Keeps the addresses that were set with the "Custom Permalinks" plugin (/faq, /podcast, /maria-katz ...).
 * While the plugin is active it does the work; without it the same field is used here, so no address changes.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	if ( class_exists( 'Custom_Permalinks' ) || defined( 'CUSTOM_PERMALINKS_FILE' ) ) {
		return;
	}
	$link = function ( $url, $post ) {
		$id = is_object( $post ) ? $post->ID : (int) $post;
		$c  = get_post_meta( $id, 'custom_permalink', true );
		return $c && (int) get_option( 'page_on_front' ) !== $id ? home_url( '/' . ltrim( $c, '/' ) ) : $url;
	};
	add_filter( 'post_link', $link, 20, 2 );
	add_filter( 'page_link', $link, 20, 2 );
	add_filter( 'post_type_link', $link, 20, 2 );

	add_filter( 'request', function ( $q ) {
		if ( is_admin() || empty( $_SERVER['REQUEST_URI'] ) ) {
			return $q;
		}
		$path = trim( (string) wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ), '/' ); // phpcs:ignore
		$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		$path = $base && 0 === strpos( $path, "$base/" ) ? substr( $path, strlen( $base ) + 1 ) : $path;
		$paged = 0;
		if ( preg_match( '~^(.+?)/page/(\d+)$~', $path, $m ) ) {
			$path  = $m[1];
			$paged = (int) $m[2];
		}
		if ( '' === $path ) {
			return $q;
		}
		global $wpdb;
		$d    = rawurldecode( $path );
		$e    = implode( '/', array_map( 'rawurlencode', explode( '/', $d ) ) );
		$all  = array_values( array_unique( array( $path, "$path/", $d, "$d/", $e, "$e/", strtolower( $e ), strtolower( $e ) . '/' ) ) );
		$in   = implode( ',', array_fill( 0, count( $all ), '%s' ) );
		$row  = $wpdb->get_row( $wpdb->prepare( "SELECT p.ID, p.post_type FROM $wpdb->postmeta m JOIN $wpdb->posts p ON p.ID = m.post_id WHERE m.meta_key = 'custom_permalink' AND m.meta_value IN ($in) AND p.post_status = 'publish' LIMIT 1", $all ) ); // phpcs:ignore
		if ( ! $row ) {
			return $q;
		}
		add_filter( 'redirect_canonical', '__return_false' );
		return 'page' === $row->post_type ? array( 'page_id' => (int) $row->ID ) + ( $paged ? array( 'paged' => $paged ) : array() ) : array( 'p' => (int) $row->ID, 'post_type' => $row->post_type );
	} );
}, 101 );
