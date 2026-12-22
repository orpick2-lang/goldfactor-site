<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="sec"><div class="wrap cols mid">
	<?php echo gf_img( gf( 'maria_image', $pid ), 'large', array( 'class' => 'c-img crop43', 'sizes' => '(max-width: 980px) 90vw, 600px' ) ); // phpcs:ignore ?>
	<div class="c-text"><span class="h1ish"><?php echo esc_html( gf( 'maria_title', $pid ) ); ?></span><div class="rich" data-clamp-box="phone"><?php echo gf_rich( gf( 'maria_text', $pid ) ); // phpcs:ignore ?></div></div>
</div></section>
