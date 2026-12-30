<?php
/**
 * Template Name: דירוג בתי אבות
 */
defined( 'ABSPATH' ) || exit;
get_header();
$pid = get_queried_object_id();
$q  = gf_rating_query();
get_template_part( 'parts/inner-head', null, array( 'h1' => gf( 'h1', $pid, get_the_title( $pid ) ), 'intro' => gf( 'intro', $pid ) ) );
?>
<section class="list homes"><div class="wrap">
	<?php get_template_part( 'parts/filter', null, gf_picked() ); ?>
	<div class="list-m">
	<?php if ( $q->have_posts() ) : ?>
		<?php gf_count( $q->found_posts ); ?>
		<div class="cards">
		<?php
		$n = 0;
		while ( $q->have_posts() ) {
			$q->the_post();
			get_template_part( 'parts/card', null, array( 'id' => get_the_ID(), 'eager' => 0 === $n++ ) );
		}
		wp_reset_postdata();
		?>
		</div>
	<?php else : ?>
		<p class="empty">לא נמצאו בתי אבות לפי הבחירה הזאת. אפשר לשנות את הסינון, או <a href="#form">להשאיר פרטים</a>.</p>
	<?php endif; ?>
	<?php
	$p     = gf_picked();
	$links = paginate_links( array(
		'base'      => trailingslashit( get_permalink( $pid ) ) . 'page/%#%/',
		'format'    => '',
		'current'   => max( 1, (int) get_query_var( 'paged' ) ),
		'total'     => $q->max_num_pages,
		'add_args'  => array_filter( array( 'care' => $p['care'], 'area' => $p['area'] ) ),
		'prev_text' => 'הקודם',
		'next_text' => 'הבא',
	) );
	if ( $links ) {
		echo '<nav class="navigation pagination" aria-label="עמודים"><div class="nav-links">' . $links . '</div></nav>'; // phpcs:ignore
	}
	?>
	</div>
</div></section>
<?php
get_template_part( 'parts/join' );
get_template_part( 'parts/inner-end' );
if ( gf( 'more', $pid ) ) {
	echo '<section class="sec mist"><div class="wrap art">' . apply_filters( 'the_content', gf( 'more', $pid ) ) . '</div></section>'; // phpcs:ignore
}
get_footer();
