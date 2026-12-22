<?php
defined( 'ABSPATH' ) || exit;
$pid  = $args['id'];
$file = gf( 'hero_video', $pid ) ? wp_get_attachment_url( (int) gf( 'hero_video', $pid ) ) : '';
$yt   = $file ? '' : gf_yt_id( gf( 'hero_yt', $pid ) );
?>
<section class="hero">
	<div class="film<?php echo gf( 'hero_flip', $pid ) ? ' flip' : ''; ?>" aria-hidden="true" data-air="1" data-move="exit" data-track=".hero" data-dolly=".2"<?php echo gf_depth( gf( 'hero_image', $pid ) ); // phpcs:ignore

	if ( $file ) {
		echo ' data-video="' . esc_url( $file ) . '"';
	} elseif ( $yt ) {
		printf( ' data-film="%s" data-from="%d" data-to="%d"', esc_attr( $yt ), (int) gf( 'hero_from', $pid, 0 ), (int) gf( 'hero_to', $pid, 0 ) );
	}
	?>>
		<?php echo gf_img( gf( 'hero_image', $pid ), 'full', array( 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 980px) 430px, (max-aspect-ratio: 16/9) 178vh, 100vw' ) ); // phpcs:ignore ?>
	</div>
	<div class="hero-in">
		<div class="hero-text">
			<h1><span><?php echo esc_html( gf( 'hero_big', $pid ) ); ?></span> <?php echo esc_html( gf( 'hero_rest', $pid ) ); ?></h1>
			<div class="btns"><?php echo gf_btn( gf( 'hero_btn1', $pid ), gf( 'hero_url1', $pid ) ) . gf_btn( gf( 'hero_btn2', $pid ), gf( 'hero_url2', $pid ), 'ghost' ); // phpcs:ignore ?></div>
		</div>
		<button class="pp" type="button" aria-label="עצירת התנועה" data-play="הפעלת התנועה" data-pause="עצירת התנועה"><?php echo gf_icon( 'pause' ); // phpcs:ignore ?></button>
		<?php get_template_part( 'parts/home/finder', null, $args ); ?>
	</div>
</section>
