<?php
defined( 'ABSPATH' ) || exit;
get_header();
$pid = (int) get_option( 'page_on_front' );
if ( gf_calm() ) {
	get_template_part( 'parts/home/calm', null, array( 'id' => $pid ) );
	get_footer();
	return;
}
foreach ( array( 'hero', 'cards', 'about', 'questions', 'reviews', 'services', 'families' ) as $part ) {
	get_template_part( "parts/home/$part", null, array( 'id' => $pid ) );
}
gf_form( 'fh', array( 'id' => 'form', 'class' => 'lead-a', 'mkt' => gf( 'fh_mkt1' ) ) );
foreach ( array( 'pillow', 'podcast', 'maria' ) as $part ) {
	get_template_part( "parts/home/$part", null, array( 'id' => $pid ) );
}
gf_form( 'fh', array( 'id' => 'form2', 'class' => 'lead-b' ) );
get_footer();
