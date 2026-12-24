<?php
/**
 * "נעים להכיר" on the service pages: Maria first, then her interviews with their names.
 * The page itself stays ordinary blocks (a row of four films, then a picture beside text).
 */
defined( 'ABSPATH' ) || exit;

/** Film id => name, as written with the interviews on the home page. */
function gf_interview_names() {
	$r = array( '5sOAcKxA6iw' => 'רשת בטחון של גולד פקטור להתכנות מעבר לבית אבות' ); // the film's own name
	foreach ( gf_rows( 'interviews', (int) get_option( 'page_on_front' ) ) as $v ) {
		$r[ gf_yt_id( $v['video'] ) ] = $v['title'];
	}
	return $r;
}

add_filter( 'render_block_core/group', function ( $html, $b ) {
	$in = array_values( array_filter( isset( $b['innerBlocks'] ) ? $b['innerBlocks'] : array(), function ( $x ) { return ! empty( $x['blockName'] ); } ) );
	$c  = function ( $i ) use ( $in ) { return isset( $in[ $i ]['attrs']['className'] ) ? $in[ $i ]['attrs']['className'] : ''; };
	if ( 2 !== count( $in ) || false === strpos( $c( 0 ), 'gx-vids gx-4' ) || false === strpos( $c( 1 ), 'gx-split' ) ) {
		return $html;
	}
	$names = gf_interview_names();
	$films = '';
	foreach ( $in[0]['innerBlocks'] as $f ) {
		$u = isset( $f['attrs']['url'] ) ? $f['attrs']['url'] : '';
		$n = isset( $names[ gf_yt_id( $u ) ] ) ? $names[ gf_yt_id( $u ) ] : '';
		if ( $u ) {
			$films .= '<figure class="gx-vid">' . gf_video( $u, 0, $n, 'wide16' ) . ( $n ? '<figcaption>' . esc_html( $n ) . '</figcaption>' : '' ) . '</figure>';
		}
	}
	$front = (int) get_option( 'page_on_front' );
	$maria = gf( 'maria_image', $front ) ? gf_img( gf( 'maria_image', $front ), 'full', array( 'sizes' => '(max-width: 980px) 92vw, 400px' ) ) : ''; // the sharper print of the same picture
	$intro = render_block( $in[1] );
	$intro = $maria ? preg_replace( '~<img[^>]*/2024/11/maria[^>]*>~', str_replace( '$', '\\$', $maria ), $intro, 1 ) : $intro;
	return '<section class="wp-block-group gx meet"><div class="meet-a">' . $intro . '</div><div class="meet-f"><h3>ראיונות עם מריה כץ</h3><div class="gx-vids">' . $films . '</div></div></section>';
}, 9, 2 );
