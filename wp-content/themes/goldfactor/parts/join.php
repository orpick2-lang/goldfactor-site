<?php
/** Invitation strip, right after the list. */
defined( 'ABSPATH' ) || exit;
?>
<section class="join"><div class="wrap">
	<div><p class="join-t"><?php echo esc_html( gf( 'join_title' ) ); ?></p><div class="rich"><?php echo gf_rich( gf( 'join_text' ) ); // phpcs:ignore ?></div></div>
	<a class="btn btn-main" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><span><?php echo esc_html( gf( 'join_btn' ) ); ?> <span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></span></a>
</div></section>
