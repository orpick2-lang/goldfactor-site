<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-pil"><div class="w">
	<div class="text"><h2><?php echo esc_html( gf( 'pillow_title', $pid ) ); ?></h2><div class="rich"><?php echo gf_rich( gf( 'pillow_text', $pid ) ); // phpcs:ignore ?></div><?php echo gf_btn( gf( 'pillow_btn', $pid ), gf( 'pillow_url', $pid ) ); // phpcs:ignore ?></div>
	<?php echo gf_img( gf( 'pillow_image', $pid ), 'large', array( 'sizes' => '(max-width: 980px) 90vw, 640px' ) ); // phpcs:ignore ?>
</div></section>
