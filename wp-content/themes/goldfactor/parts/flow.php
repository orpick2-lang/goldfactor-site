<?php
/** Service and company pages: full-width areas, as they are arranged in the editor. */
defined( 'ABSPATH' ) || exit;
$pid = get_the_ID();
$svc = gf_service( $pid );
$is  = gf_is_service( $pid );
$img = gf( 'head_image', $pid ) ? gf( 'head_image', $pid ) : ( $svc ? $svc['image'] : ( gf( 'author', $pid ) ? 0 : gf_pic_id( $pid ) ) );
$body = apply_filters( 'the_content', get_the_content() );
$lead = gf( 'lead', $pid );
if ( ! $lead && strpos( $body, 'class="hub all"' ) ) { // The knowledge centre: its opening words go up to the head, instead of a second title that says the same.
	$body = preg_replace_callback( '~<h2[^>]*>[^<]*</h2>\s*<p[^>]*>(.*?)</p>\s*(?=(?:<p[^>]*>\s*)?<div class="hub all")~su', function ( $m ) use ( &$lead ) {
		$lead = $m[1];
		return '';
	}, $body, 1 );
}
get_template_part( 'parts/page-head', null, array( 'author' => gf( 'author', $pid ), 'face' => gf( 'author_image', $pid ), 'h1' => gf( 'h1', $pid, esc_html( get_the_title() ) ), 'sub' => gf( 'sub', $pid ), 'lead' => $lead, 'btns' => gf_rows( 'head_btns', $pid ), 'image' => $img, 'icon' => gf_topic_of( $pid ), 'scene' => gf( 'scene', $pid ), 'scene_m' => gf( 'scene_m', $pid ), 'film' => gf( 'film', $pid ), 'from' => gf( 'film_from', $pid ), 'to' => gf( 'film_to', $pid ), 'still' => gf( 'film_img', $pid ) ) );
echo '<div class="flow' . ( $is ? ' f-svc' . ( 1 < preg_match_all( '~<h2[^>]*>שלב ~u', $body ) ? ' f-twin' : '' ) : '' ) . ( gf( 'skin', $pid ) ? ' f-' . sanitize_key( gf( 'skin', $pid ) ) : '' ) . '">' . $body . '</div>'; // phpcs:ignore
if ( ! gf( 'no_form', $pid ) && false === strpos( $body, 'lead-form' ) ) {
	gf_form( 'fi', array( 'id' => 'form', 'class' => 'mist' ) );
}
if ( $svc ) {
	get_template_part( 'parts/services', null, array( 'not' => $svc['url'] ) );
}
