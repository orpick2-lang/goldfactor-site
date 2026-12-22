<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="sec"><div class="wrap cols mid">
	<?php echo gf_img( gf( 'pillow_image', $pid ), 'large', array( 'class' => 'c-img', 'sizes' => '(max-width: 980px) 90vw, 620px' ) ); // phpcs:ignore ?>
	<div class="c-text"><h2 class="h2-s"><?php echo esc_html( gf( 'pillow_title', $pid ) ); ?></h2><div class="rich"><?php echo gf_rich( gf( 'pillow_text', $pid ) ); // phpcs:ignore ?></div><?php echo gf_btn( gf( 'pillow_btn', $pid ), gf( 'pillow_url', $pid ) ); // phpcs:ignore ?></div>
</div></section>
