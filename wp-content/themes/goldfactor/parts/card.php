<?php
/** One item in a list. A nursing home: photo, name, quality seal, place. $args: id, eager, tag */
defined( 'ABSPATH' ) || exit;
$pid  = (int) $args['id'];
$tag  = isset( $args['tag'] ) ? $args['tag'] : 'h2';
$home = 'nursing' === get_post_type( $pid );
$img  = array( 'alt' => get_the_title( $pid ), 'sizes' => '(max-width: 760px) 92vw, 480px' );
if ( ! empty( $args['eager'] ) ) {
	$img += array( 'loading' => 'eager', 'fetchpriority' => 'high' );
}
$city = $home ? gf( 'city_label', $pid ) : '';
$seal = $home ? gf_seal( $pid ) : '';
?>
<article class="card<?php echo $home ? ' hm' : ''; ?>"><a href="<?php echo esc_url( get_permalink( $pid ) ); ?>">
	<span class="card-p"><?php echo ( $home ? has_post_thumbnail( $pid ) : gf_pic_id( $pid ) ) ? get_the_post_thumbnail( $pid, 'large', $img ) : ( $home ? '<span class="noimg"></span>' : '<span class="cover"><img src="' . esc_url( GF_URI . '/assets/img/ic/' . gf_topic_of( $pid ) . '-l.svg' ) . '" alt="" width="260" height="260" loading="lazy"></span>' ); // phpcs:ignore ?></span>
	<span class="card-b"><<?php echo tag_escape( $tag ); ?> class="card-t"><?php echo esc_html( str_replace( 'Lux care', "Lux\u{a0}care", get_the_title( $pid ) ) ); ?></<?php echo tag_escape( $tag ); ?>><?php
	if ( $seal || $city ) {
		echo '<span class="hm-f">' . ( $seal ? '<span class="hm-s">' . $seal . '</span>' : '' ) . '<span class="hm-c">' . esc_html( $city ) . '</span></span>'; // phpcs:ignore
	}
	?></span>
</a></article>
