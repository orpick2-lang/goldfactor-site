<?php defined( 'ABSPATH' ) || exit; ?>
<section class="h-asks"><div class="stage">
	<div class="bg" aria-hidden="true" data-move="pin" data-track=".h-asks" data-dolly=".9" data-amp=".012"<?php echo gf_depth( gf( 'q_bg', $args['id'] ) ); // phpcs:ignore ?>><?php echo gf_img( gf( 'q_bg', $args['id'] ), 'full', array( 'alt' => '', 'sizes' => '(max-width: 980px) 420px, 100vw' ) ); // phpcs:ignore ?></div>
	<div class="w"><div class="lines"><?php $rows = gf_rows( 'questions', $args['id'] ); $n = count( $rows ); foreach ( $rows as $i => $q ) { echo '<p style="--a:' . round( $i / $n * 100, 1 ) . '%;--b:' . round( ( $i + 1 ) / $n * 100, 1 ) . '%">' . esc_html( $q['text'] ) . '</p>'; } ?></div></div>
</div></section>
