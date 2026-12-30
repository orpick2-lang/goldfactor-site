<?php
/** A nursing home in a list: its photos (more of them load only when asked for), name, place, quality seal, kinds of care. $args: id, eager, tag */
defined( 'ABSPATH' ) || exit;
$pid   = (int) $args['id'];
$tag   = tag_escape( isset( $args['tag'] ) ? $args['tag'] : 'h2' );
$name  = get_the_title( $pid );
$place = gf_place_of( $pid );
$seal  = gf_seal( $pid );
$care  = gf_care_of( $pid );
$first = get_post_thumbnail_id( $pid );
$img   = array( 'alt' => $name, 'sizes' => '(max-width: 760px) 92vw, 480px' );
if ( ! empty( $args['eager'] ) ) {
	$img += array( 'loading' => 'eager', 'fetchpriority' => 'high' );
}
$more = array();
foreach ( gf_rows( 'gallery', $pid ) as $p ) {
	if ( (int) $p !== (int) $first && count( $more ) < 5 && ( $u = wp_get_attachment_image_url( (int) $p, 'medium_large' ) ) ) {
		$more[] = $u;
	}
}
// "Name – what and where": the name leads, the rest stands below it. The words stay as they are.
$t    = html_entity_decode( $name, ENT_QUOTES, 'UTF-8' );
$rest = '';
$dash = '';
if ( preg_match( '~^(.+?)\s+[–—-]\s+(.+)$~u', $t, $m ) ) {
	list( , $t, $rest ) = $m;
	$dash = '<i> – </i>';
} elseif ( preg_match( '~^(.+?)\s+(בסטנדרט Lux care)$~ui', $t, $m ) ) {
	list( , $t, $rest ) = $m;
	$dash = ' ';
}
$same = $rest && $rest === $place; // The place is already said.
?>
<article class="card hm">
	<div class="hm-p"<?php echo $first && $more ? ' data-pics="' . esc_attr( implode( ' ', $more ) ) . '"' : ''; ?>><div class="hm-r"><?php echo $first ? get_the_post_thumbnail( $pid, 'large', $img ) : '<span class="noimg"></span>'; // phpcs:ignore ?></div></div>
	<div class="hm-b">
		<div class="hm-h"><div><<?php echo $tag; // phpcs:ignore ?> class="card-t"><a href="<?php echo esc_url( get_permalink( $pid ) ); ?>"><b><?php echo esc_html( $t ); ?></b><?php echo $rest ? $dash . '<span' . ( $same ? ' class="hm-c"' : '' ) . '>' . esc_html( str_replace( ' care', "\u{a0}care", $rest ) ) . '</span>' : ''; // phpcs:ignore ?></a></<?php echo $tag; // phpcs:ignore ?>>
			<?php if ( $place && ! $same ) : ?><p class="hm-c"><?php echo esc_html( $place ); ?></p><?php endif; ?></div><?php echo $seal; // phpcs:ignore ?></div>
		<div class="hm-f"><?php if ( $care ) : ?><ul><?php foreach ( $care as $c ) { echo '<li>' . esc_html( $c ) . '</li>'; } ?></ul><?php endif; ?><span class="hm-go" aria-hidden="true"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></span></div>
	</div>
</article>
