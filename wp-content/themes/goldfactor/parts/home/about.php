<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-about"><div class="w">
	<div class="pics">
		<div class="roof"><?php echo gf_img( gf( 'about_image2', $pid, gf( 'about_image', $pid ) ), 'full', array( 'alt' => '', 'sizes' => '(max-width: 980px) 160vw, 1100px' ) ); // phpcs:ignore ?></div>
		<?php if ( gf( 'about_image2', $pid ) ) { echo '<div class="small">' . gf_img( gf( 'about_image', $pid ), 'large', array( 'sizes' => '300px' ) ) . '</div>'; } // phpcs:ignore ?>
	</div>
	<div class="text">
		<h2><?php echo esc_html( gf( 'about_title', $pid ) ); ?></h2>
		<div class="rich"><?php echo gf_rich( gf( 'about_text', $pid ) ); // phpcs:ignore ?></div>
		<div class="btns"><?php echo gf_btn( gf( 'about_btn1', $pid ), gf( 'about_url1', $pid ) ) . gf_btn( gf( 'about_btn2', $pid ), gf( 'about_url2', $pid ), 'line' ); // phpcs:ignore ?></div>
	</div>
</div></section>
<section class="h-mark"><p><?php echo esc_html( gf( 'about_mark', $pid ) ); ?></p></section>
