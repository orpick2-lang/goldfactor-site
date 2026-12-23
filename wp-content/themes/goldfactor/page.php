<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) {
	the_post();
	if ( gf_is_elementor( get_the_ID() ) ) {
		// Not migrated yet: the page keeps its own layout inside the new header and footer.
		echo '<div class="legacy">';
		the_content();
		echo '</div>';
	} else {
		$gf_kind = gf( 'layout', get_the_ID() );
		get_template_part( in_array( $gf_kind, array( 'flow', 'praise', 'contact' ), true ) ? "parts/$gf_kind" : 'parts/article' );
	}
}
get_footer();
