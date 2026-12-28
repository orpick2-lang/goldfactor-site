<?php
/** Dark head of an ordinary page or article. $args: h1 (html), sub, lead, btns, image, when, icon (drawn emblem), scene + scene_m (picture that melts into the head) */
defined( 'ABSPATH' ) || exit;
$a   = wp_parse_args( $args, array( 'h1' => '', 'sub' => '', 'lead' => '', 'btns' => array(), 'image' => 0, 'when' => false, 'tag' => 'h1', 'author' => '', 'face' => 0, 'icon' => '', 'scene' => 0, 'scene_m' => 0, 'film' => '', 'from' => 0, 'to' => 0, 'still' => 0 ) );
$film  = gf_yt_id( $a['film'] ); // A silent film beside the title. Only the left half of the frame shows (a split-screen interview).
if ( $film ) {
	$a['image'] = $a['scene'] = 0;
}
$pic   = '';
$scene = $a['scene'] ? wp_get_attachment_image_src( (int) $a['scene'], 'full' ) : false;
if ( $scene ) {
	$small = $a['scene_m'] ? wp_get_attachment_image_src( (int) $a['scene_m'], 'full' ) : false;
	$a['image'] = 0;
}
if ( $a['image'] ) {
	$at  = array( 'class' => 'h-pic', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 980px) 100vw, 560px' );
	$pic = is_numeric( $a['image'] ) ? wp_get_attachment_image( (int) $a['image'], 'large', false, $at ) : '<img class="h-pic" src="' . esc_url( $a['image'] ) . '" alt="">';
	$m = is_numeric( $a['image'] ) ? wp_get_attachment_metadata( (int) $a['image'] ) : array();
	if ( preg_match( '~src="[^"]*\.png~i', $pic ) && ( empty( $m['height'] ) || $m['width'] / $m['height'] < 1.3 ) ) {
		$pic = str_replace( 'class="h-pic', 'class="h-pic cut', $pic );
	}
}
?>
<section class="ihead<?php echo $film ? ' air' : ( $scene ? ' scene' . ( $small ? '' : ' one' ) . ( false !== strpos( rawurldecode( $scene[0] ), 'לאתר4' ) ? ' green' : '' ) . ( preg_match( '~ChatGPT-Image-Sep-14~', $scene[0] ) ? ' day' : '' ) : ( $pic ? ' with-pic' : ( $a['icon'] ? ' with-emb' : '' ) ) ); ?>"><?php if ( $film ) : $own = '/assets/img/film-' . $film . '.webp'; ?><div class="film" aria-hidden="true" data-film="<?php echo esc_attr( $film ); ?>" data-from="<?php echo (int) $a['from']; ?>" data-to="<?php echo (int) $a['to']; ?>"><?php echo $a['still'] || ! is_file( GF_DIR . $own ) ? gf_img( $a['still'], 'full', array( 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high' ) ) : '<img src="' . esc_url( GF_URI . $own ) . '" alt="" width="916" height="1031" fetchpriority="high">'; // phpcs:ignore ?></div><button class="film-p" type="button" aria-label="השהיית הסרטון" hidden><?php echo gf_icon( 'pause' ); // phpcs:ignore ?></button><?php elseif ( $scene ) : ?><picture class="sc"><?php if ( $small ) : ?><source media="(max-width: 680px)" srcset="<?php echo esc_url( $small[0] ); ?>"><?php endif; ?><img src="<?php echo esc_url( $scene[0] ); ?>" alt="" width="<?php echo (int) $scene[1]; ?>" height="<?php echo (int) $scene[2]; ?>" fetchpriority="high"></picture><?php elseif ( ! $pic && $a['icon'] ) : ?><div class="h-emb" aria-hidden="true"><img class="r" src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500"><img src="<?php echo esc_url( GF_URI . '/assets/img/ic/' . $a['icon'] . '-l.svg' ); ?>" alt="" width="260" height="260"></div><?php elseif ( ! $pic ) : ?><span class="seal" aria-hidden="true"><?php readfile( GF_DIR . '/assets/img/hexline.svg' ); // phpcs:ignore ?></span><?php endif; ?><div class="wrap">
	<div class="h-tx"><?php gf_crumbs(); ?>
	<?php printf( 'h1' === $a['tag'] ? '<h1>%s</h1>' : '<p class="h1">%s</p>', wp_kses_post( $a['h1'] ) ); ?>
	<?php if ( $a['sub'] ) : ?><p class="h-sub"><?php echo wp_kses_post( $a['sub'] ); ?></p><?php endif; ?>
	<?php if ( $a['lead'] ) : ?><div class="intro rich"><?php echo gf_rich( $a['lead'] ); // phpcs:ignore ?></div><?php endif; ?>
	<?php if ( $a['author'] ) : ?><div class="by"><?php echo gf_img( $a['face'], 'medium', array( 'class' => 'by-i', 'alt' => '', 'loading' => 'eager', 'sizes' => '92px' ) ); // phpcs:ignore ?><p><?php echo wp_kses_post( $a['author'] ); ?></p></div><?php endif; ?>
	<?php if ( $a['when'] ) : ?><p class="when"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p><?php endif; ?>
	<?php if ( $a['btns'] ) : ?><div class="btns"><?php foreach ( $a['btns'] as $i => $b ) { echo gf_btn( $b['label'], $b['url'], $i ? 'ghost' : 'main', gf_yt_id( $b['url'] ) && false !== strpos( $b['url'], 'you' ) ? 'data-yt="' . esc_attr( gf_yt_id( $b['url'] ) ) . '" data-pop' : '' ); } // phpcs:ignore ?></div><?php endif; ?></div>
	<?php echo $pic; // phpcs:ignore ?>
</div></section>
