<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-maria">
	<div class="ph"><div class="framed"><?php echo gf_img( gf( 'maria_image', $pid ), 'full', array( 'sizes' => '(max-width: 980px) 92vw, 640px' ) ); // phpcs:ignore ?></div></div>
	<div class="text"><span class="big"><?php echo esc_html( gf( 'maria_title', $pid ) ); ?></span><div class="rich" data-clamp-box="phone"><?php echo gf_rich( gf( 'maria_text', $pid ) ); // phpcs:ignore ?></div>
		<?php $sign = (int) gf( 'maria_sign', $pid ) ?: gf_seed_find( 'לוגו-מריה.png' ); if ( $sign ) : ?><a class="sign" href="<?php echo esc_url( gf_url( '/maria-katz/' ) ); ?>" aria-label="אודות מריה כץ"><?php echo gf_img( $sign, 'full', array( 'alt' => 'החתימה של מריה כץ', 'sizes' => '230px' ) ); // phpcs:ignore ?></a><?php endif; ?></div>
</section>
