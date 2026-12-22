<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="sec"><div class="wrap cols mid">
	<div class="c-text wide">
		<h2><?php echo esc_html( gf( 'about_title', $pid ) ); ?></h2>
		<div class="rich"><?php echo gf_rich( gf( 'about_text', $pid ) ); // phpcs:ignore ?></div>
		<p class="mark"><?php echo esc_html( gf( 'about_mark', $pid ) ); ?></p>
		<div class="btns"><?php echo gf_btn( gf( 'about_btn1', $pid ), gf( 'about_url1', $pid ) ) . gf_btn( gf( 'about_btn2', $pid ), gf( 'about_url2', $pid ), 'line' ); // phpcs:ignore ?></div>
	</div>
	<?php echo gf_img( gf( 'about_image', $pid ), 'large', array( 'class' => 'roof', 'sizes' => '(max-width: 980px) 90vw, 500px' ) ); // phpcs:ignore ?>
</div></section>
