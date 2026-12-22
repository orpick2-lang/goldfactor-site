<?php defined( 'ABSPATH' ) || exit; ?>
<section class="sec mist"><div class="wrap asks">
	<?php foreach ( gf_rows( 'questions', $args['id'] ) as $q ) { echo '<p>' . esc_html( $q['text'] ) . '</p>'; } ?>
</div></section>
