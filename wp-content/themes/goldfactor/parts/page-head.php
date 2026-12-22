<?php
/** Dark head of an ordinary page or article. $args: h1 (html), sub, lead, btns, image, when */
defined( 'ABSPATH' ) || exit;
$a   = wp_parse_args( $args, array( 'h1' => '', 'sub' => '', 'lead' => '', 'btns' => array(), 'image' => 0, 'when' => false, 'tag' => 'h1', 'author' => '', 'face' => 0 ) );
$pic = '';
if ( $a['image'] ) {
	$at  = array( 'class' => 'h-pic', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 980px) 100vw, 560px' );
	$pic = is_numeric( $a['image'] ) ? wp_get_attachment_image( (int) $a['image'], 'large', false, $at ) : '<img class="h-pic" src="' . esc_url( $a['image'] ) . '" alt="">';
	$m = is_numeric( $a['image'] ) ? wp_get_attachment_metadata( (int) $a['image'] ) : array();
	if ( preg_match( '~src="[^"]*\.png~i', $pic ) && ( empty( $m['height'] ) || $m['width'] / $m['height'] < 1.3 ) ) {
		$pic = str_replace( 'class="h-pic', 'class="h-pic cut', $pic );
	}
}
?>
<section class="ihead<?php echo $pic ? ' with-pic' : ''; ?>"><?php if ( ! $pic ) : ?><span class="seal" aria-hidden="true"><?php readfile( GF_DIR . '/assets/img/hexline.svg' ); // phpcs:ignore ?></span><?php endif; ?><div class="wrap">
	<div class="h-tx"><?php gf_crumbs(); ?>
	<?php printf( 'h1' === $a['tag'] ? '<h1>%s</h1>' : '<p class="h1">%s</p>', wp_kses_post( $a['h1'] ) ); ?>
	<?php if ( $a['sub'] ) : ?><p class="h-sub"><?php echo wp_kses_post( $a['sub'] ); ?></p><?php endif; ?>
	<?php if ( $a['lead'] ) : ?><div class="intro rich"><?php echo gf_rich( $a['lead'] ); // phpcs:ignore ?></div><?php endif; ?>
	<?php if ( $a['author'] ) : ?><div class="by"><?php echo gf_img( $a['face'], 'medium', array( 'class' => 'by-i', 'alt' => '', 'loading' => 'eager', 'sizes' => '92px' ) ); // phpcs:ignore ?><p><?php echo wp_kses_post( $a['author'] ); ?></p></div><?php endif; ?>
	<?php if ( $a['when'] ) : ?><p class="when"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p><?php endif; ?>
	<?php if ( $a['btns'] ) : ?><div class="btns"><?php foreach ( $a['btns'] as $i => $b ) { echo gf_btn( $b['label'], $b['url'], $i ? 'ghost' : 'main', gf_yt_id( $b['url'] ) && false !== strpos( $b['url'], 'you' ) ? 'data-yt="' . esc_attr( gf_yt_id( $b['url'] ) ) . '" data-pop' : '' ); } // phpcs:ignore ?></div><?php endif; ?></div>
	<?php echo $pic; // phpcs:ignore ?>
</div></section>
