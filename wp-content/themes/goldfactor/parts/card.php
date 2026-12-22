<?php
/** One nursing home in a list. $args: id, eager, tag */
defined( 'ABSPATH' ) || exit;
$pid  = (int) $args['id'];
$tag = isset( $args['tag'] ) ? $args['tag'] : 'h2';
$img = array( 'alt' => get_the_title( $pid ), 'sizes' => '(max-width: 760px) 92vw, 480px' );
if ( ! empty( $args['eager'] ) ) {
	$img += array( 'loading' => 'eager', 'fetchpriority' => 'high' );
}
$city = gf( 'city_label', $pid );
?>
<article class="card"><a href="<?php echo esc_url( get_permalink( $pid ) ); ?>">
	<?php echo has_post_thumbnail( $pid ) ? get_the_post_thumbnail( $pid, 'gf-card', $img ) : '<span class="noimg"></span>'; // phpcs:ignore ?>
	<span class="card-b"><<?php echo tag_escape( $tag ); ?> class="card-t"><?php echo esc_html( str_replace( 'Lux care', "Lux\u{a0}care", get_the_title( $pid ) ) ); ?></<?php echo tag_escape( $tag ); ?>><?php
	$care = 'nursing' === get_post_type( $pid ) ? gf_care_of( $pid ) : array();
	if ( $care ) {
		echo '<span class="card-k">' . esc_html( implode( ', ', $care ) ) . '</span>';
	}
	if ( $city || gf( 'badge', $pid ) ) {
		echo '<span class="card-c">' . gf_icon( 'hex' ) . esc_html( $city ) . '</span>'; // phpcs:ignore
	}
	?></span>
</a></article>
