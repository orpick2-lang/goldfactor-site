<?php
defined( 'ABSPATH' ) || exit;
get_header();
$pid = (int) get_option( 'page_on_front' );
foreach ( array( 'hero', 'cards', 'about', 'questions', 'reviews', 'services', 'families' ) as $part ) {
	get_template_part( "parts/home/$part", null, array( 'id' => $pid ) );
}
gf_form( 'fh', array( 'id' => 'form', 'class' => 'lead-a', 'image' => gf( 'form_image', $pid ), 'mkt' => gf( 'fh_mkt1' ) ) );
foreach ( array( 'pillow', 'podcast', 'maria' ) as $part ) {
	get_template_part( "parts/home/$part", null, array( 'id' => $pid ) );
}
gf_form( 'fh', array( 'id' => 'form2', 'class' => 'lead-b', 'image' => gf( 'form_image2', $pid ) ) );
get_footer();
