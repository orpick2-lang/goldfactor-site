<?php
/** The questions light up one by one; each one draws one side of the Gold Factor hexagon. */
defined( 'ABSPATH' ) || exit;
$rows = gf_rows( 'questions', $args['id'] );
$n    = max( 1, count( $rows ) );
$v    = array( '0-240', '208-120', '208 120', '0 240', '-208 120', '-208-120', '0-240' );
$span = function ( $i, $n ) { return '--a:' . round( $i / $n * 100, 1 ) . '%;--b:' . round( ( $i + 1 ) / $n * 100, 1 ) . '%'; };
?>
<section class="h-asks"><div class="stage">
	<div class="emblem" aria-hidden="true"><img src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500" loading="lazy">
		<svg viewBox="-260 -260 520 520" fill="none"><defs><linearGradient id="qg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#C79F5C"/><stop offset=".48" stop-color="#F8E9C6"/><stop offset="1" stop-color="#B98B44"/></linearGradient></defs>
		<path class="base" d="M0-240 208-120V120L0 240-208 120V-120Z"/><path class="base" d="M0-196 170-98V98L0 196-170 98V-98Z"/>
		<g class="sides"><?php for ( $i = 0; $i < 6; $i++ ) { printf( '<path pathLength="1" d="M%s %s" style="%s"/>', $v[ $i ], $v[ $i + 1 ], $span( $i, 6 ) ); } // phpcs:ignore ?></g>
		<path class="g" pathLength="1" d="M81-49 0-95-84-47V47L0 95 80 50 0 2"/></svg></div>
	<div class="w"><div class="lines"><?php foreach ( $rows as $i => $q ) { echo '<p style="' . $span( $i, $n ) . '">' . esc_html( $q['text'] ) . '</p>'; } // phpcs:ignore ?></div></div>
</div></section>
