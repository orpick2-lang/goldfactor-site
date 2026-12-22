<?php
/** Top of city, care-type and rating pages. $args: h1, intro */
defined( 'ABSPATH' ) || exit;
$v60 = gf_yt_id( gf( 'v60_url' ) );
?>
<section class="ihead"><span class="seal" aria-hidden="true"><?php readfile( GF_DIR . '/assets/img/hexline.svg' ); // phpcs:ignore ?></span><div class="wrap">
	<?php gf_crumbs(); ?>
	<div class="ihead-in"><h1><?php echo esc_html( $args['h1'] ); ?></h1><?php if ( $args['intro'] ) { echo '<div class="intro"><p data-clamp-phone>' . nl2br( esc_html( $args['intro'] ) ) . '</p></div>'; } ?></div>
	<div class="btns"><?php echo gf_btn( gf( 'advice_btn' ), '#form' ); // phpcs:ignore ?>
	<?php if ( $v60 ) : ?><a class="btn btn-ghost" href="<?php echo esc_url( "https://www.youtube.com/watch?v=$v60" ); ?>" data-yt="<?php echo esc_attr( $v60 ); ?>" data-pop><?php echo gf_icon( 'play' ) . esc_html( gf( 'v60_label' ) ); // phpcs:ignore ?></a><?php endif; ?></div>
</div></section>
