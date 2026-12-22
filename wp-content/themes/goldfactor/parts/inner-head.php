<?php
/** Top of city, care-type and rating pages. $args: h1, intro */
defined( 'ABSPATH' ) || exit;
$v60 = gf_yt_id( gf( 'v60_url' ) );
?>
<section class="ihead"><div class="wrap">
	<?php gf_crumbs(); ?>
	<div class="ihead-in"><h1><?php echo esc_html( $args['h1'] ); ?></h1><?php if ( $args['intro'] ) { echo '<p>' . nl2br( esc_html( $args['intro'] ) ) . '</p>'; } ?></div>
	<div class="btns"><?php echo gf_btn( gf( 'advice_btn' ), '#form' ); // phpcs:ignore ?>
	<?php if ( $v60 ) : ?><a class="btn btn-ghost" href="<?php echo esc_url( "https://www.youtube.com/watch?v=$v60" ); ?>" data-yt="<?php echo esc_attr( $v60 ); ?>" data-pop><?php echo gf_icon( 'play' ) . esc_html( gf( 'v60_label' ) ); // phpcs:ignore ?></a><?php endif; ?></div>
</div></section>
<section class="join"><div class="wrap">
	<div><p class="join-t"><?php echo esc_html( gf( 'join_title' ) ); ?></p><div class="rich"><?php echo gf_rich( gf( 'join_text' ) ); // phpcs:ignore ?></div></div>
	<a class="btn btn-main" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><span><?php echo esc_html( gf( 'join_btn' ) ); ?> <span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></span></a>
</div></section>
