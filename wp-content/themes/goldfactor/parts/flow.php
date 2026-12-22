<?php
/** Service and company pages: full-width areas, as they are arranged in the editor. */
defined( 'ABSPATH' ) || exit;
$pid = get_the_ID();
get_template_part( 'parts/page-head', null, array( 'h1' => gf( 'h1', $pid, esc_html( get_the_title() ) ), 'sub' => gf( 'sub', $pid ), 'lead' => gf( 'lead', $pid ), 'btns' => gf_rows( 'head_btns', $pid ), 'image' => gf( 'head_image', $pid, get_post_thumbnail_id( $pid ) ) ) );
$body = apply_filters( 'the_content', get_the_content() );
echo '<div class="flow">' . $body . '</div>'; // phpcs:ignore
if ( ! gf( 'no_form', $pid ) && false === strpos( $body, 'lead-form' ) ) {
	gf_form( 'fi', array( 'id' => 'form', 'class' => 'mist' ) );
}
