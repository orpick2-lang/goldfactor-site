<?php defined( 'ABSPATH' ) || exit; ?>
<section class="h-asks">
	<div class="bg" aria-hidden="true"><?php echo gf_img( gf( 'q_bg', $args['id'] ), 'full', array( 'alt' => '', 'sizes' => '(max-aspect-ratio: 16/9) 178vh, 100vw' ) ); // phpcs:ignore ?></div>
	<div class="w"><div class="lines"><?php foreach ( gf_rows( 'questions', $args['id'] ) as $q ) { echo '<p>' . esc_html( $q['text'] ) . '</p>'; } ?></div></div>
</section>
