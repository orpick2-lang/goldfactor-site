<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-maria">
	<div class="ph"><div class="framed"><?php echo gf_img( gf( 'maria_image', $pid ), 'full', array( 'sizes' => '(max-width: 980px) 92vw, 640px' ) ); // phpcs:ignore ?></div></div>
	<div class="text"><span class="big"><?php echo esc_html( gf( 'maria_title', $pid ) ); ?></span><div class="rich" data-clamp-box="phone"><?php echo gf_rich( gf( 'maria_text', $pid ) ); // phpcs:ignore ?></div></div>
</section>
