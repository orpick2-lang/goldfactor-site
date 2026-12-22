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
		echo '<section class="ihead slim"><div class="wrap">';
		gf_crumbs();
		the_title( '<h1>', '</h1>' );
		echo '</div></section><section class="sec"><div class="wrap prose">';
		the_content();
		wp_link_pages();
		echo '</div></section>';
	}
}
get_footer();
