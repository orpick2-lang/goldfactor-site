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
		get_template_part( 'flow' === gf( 'layout', get_the_ID() ) ? 'parts/flow' : 'parts/article' );
	}
}
get_footer();
