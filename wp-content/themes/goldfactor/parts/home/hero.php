<?php
defined( 'ABSPATH' ) || exit;
$pid  = $args['id'];
$vid = gf( 'hero_video', $pid ) ? wp_get_attachment_url( (int) gf( 'hero_video', $pid ) ) : '';
?>
<section class="hero">
	<div class="pic<?php echo gf( 'hero_flip', $pid ) ? ' flip' : ''; ?>" aria-hidden="true"><div class="push"<?php echo $vid ? ' data-video="' . esc_url( $vid ) . '"' : ''; ?>>
		<?php echo gf_img( gf( 'hero_image', $pid ), 'full', array( 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 980px) 134vw, 85vw' ) ); // phpcs:ignore ?>
	</div></div>
	<div class="wrap"><div class="hero-text">
		<h1><span><?php echo esc_html( gf( 'hero_big', $pid ) ); ?></span> <?php echo esc_html( gf( 'hero_rest', $pid ) ); ?></h1>
		<div class="btns"><?php echo gf_btn( gf( 'hero_btn1', $pid ), gf( 'hero_url1', $pid ) ) . gf_btn( gf( 'hero_btn2', $pid ), gf( 'hero_url2', $pid ), 'line' ); // phpcs:ignore ?></div>
	</div></div>
	<button class="pp" type="button" aria-label="עצירת התנועה" data-play="הפעלת התנועה" data-pause="עצירת התנועה"><?php echo gf_icon( 'pause' ); // phpcs:ignore ?></button>
</section>
