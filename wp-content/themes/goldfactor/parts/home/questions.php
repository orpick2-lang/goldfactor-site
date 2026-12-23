<?php
/** Six questions around the Gold Factor hexagon: each one has its own side, and pointing at a question lights that side. */
defined( 'ABSPATH' ) || exit;
$rows = gf_rows( 'questions', $args['id'] );
$half = (int) ceil( count( $rows ) / 2 );
$v    = array( '0-240', '208-120', '208 120', '0 240', '-208 120', '-208-120', '0-240' );
$side = array( 0, 1, 2, 5, 4, 3 ); // The first three go down the right hand, the others down the left.
$col  = function ( $list, $from ) use ( $side ) {
	echo '<div class="ask-col">';
	foreach ( $list as $i => $q ) {
		echo '<p data-side="' . (int) $side[ ( $from + $i ) % 6 ] . '"><span>' . esc_html( $q['text'] ) . '</span></p>';
	}
	echo '</div>';
};
?>
<section class="h-asks"><div class="w">
	<?php $col( array_slice( $rows, 0, $half ), 0 ); ?>
	<div class="emblem" aria-hidden="true"><img src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500" loading="lazy">
		<svg viewBox="-260 -260 520 520" fill="none"><defs><linearGradient id="qg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#C79F5C"/><stop offset=".48" stop-color="#F8E9C6"/><stop offset="1" stop-color="#B98B44"/></linearGradient></defs>
		<path class="base" d="M0-240 208-120V120L0 240-208 120V-120Z"/><path class="base" d="M0-196 170-98V98L0 196-170 98V-98Z"/>
		<g class="sides"><?php for ( $i = 0; $i < 6; $i++ ) { printf( '<path pathLength="1" d="M%s %s" style="--n:%d"/>', $v[ $i ], $v[ $i + 1 ], $i ); } // phpcs:ignore ?></g>
		<path class="g" d="M81-49 0-95-84-47V47L0 95 80 50 0 2"/></svg></div>
	<?php $col( array_slice( $rows, $half ), $half ); ?>
</div></section>
