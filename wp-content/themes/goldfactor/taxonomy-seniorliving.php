<?php
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
$ctx  = 'term:' . $term->term_id;
$gf_more = gf( 'more', $ctx, term_description( $term ) );
get_template_part( 'parts/inner-head', null, array( 'h1' => gf( 'h1', $ctx, $term->name ), 'intro' => gf( 'intro', $ctx ), 'ctx' => $ctx ) );
?>
<section class="list"><div class="wrap">
	<?php get_template_part( 'parts/filter', null, array( 'care' => $term->slug, 'area' => array( $term->slug ) ) ); ?>
	<div class="list-m"><?php gf_count( $GLOBALS['wp_query']->found_posts ); ?><div class="cards">
	<?php
	$n = 0;
	while ( have_posts() ) {
		the_post();
		get_template_part( 'parts/card', null, array( 'id' => get_the_ID(), 'eager' => 0 === $n++ ) );
	}
	?>
	</div><?php the_posts_pagination( array( 'prev_text' => 'הקודם', 'next_text' => 'הבא' ) ); ?></div>
</div></section>
<?php
get_template_part( 'parts/join' );
get_template_part( 'parts/inner-end' );
if ( $gf_more ) {
	echo '<section class="read"><div class="wrap"><div class="prose">' . gf_bare_videos( gf_rich( $gf_more ) ) . '</div></div></section>'; // phpcs:ignore
}
get_footer();
