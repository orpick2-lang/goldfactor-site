<?php
defined( 'ABSPATH' ) || exit;
get_header();
$h1 = is_search() ? 'תוצאות חיפוש: ' . get_search_query() : ( is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : ( is_category() || is_tag() || is_tax() ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() ) ) );
?>
<section class="ihead"><span class="seal" aria-hidden="true"><?php readfile( GF_DIR . '/assets/img/hexline.svg' ); // phpcs:ignore ?></span><div class="wrap"><?php gf_crumbs(); ?><h1><?php echo esc_html( $h1 ); ?></h1></div></section>
<section class="sec mist"><div class="wrap">
<?php if ( have_posts() ) : ?>
	<div class="cards three"><?php while ( have_posts() ) { the_post(); get_template_part( 'parts/card', null, array( 'id' => get_the_ID() ) ); } ?></div>
	<?php the_posts_pagination( array( 'prev_text' => 'הקודם', 'next_text' => 'הבא' ) ); ?>
<?php else : ?>
	<p class="empty">לא נמצאו תוצאות.</p>
<?php endif; ?>
</div></section>
<?php get_footer();
