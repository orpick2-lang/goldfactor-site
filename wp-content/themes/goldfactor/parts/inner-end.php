<?php
/** Fixed sections at the end of city, rating and nursing-home pages. */
defined( 'ABSPATH' ) || exit;
$late = ! empty( $args['late'] ); // the page already has a form just above
if ( ! $late ) {
	gf_form( 'fi', array( 'id' => 'form', 'class' => 'mist' ) );
}
$vids = gf_rows( 'ip_videos' );
if ( $vids ) :
	?>
<section class="sec ink"><div class="wrap"><p class="gold"><?php echo esc_html( gf( 'ip_pre' ) ); ?></p><h2><?php echo esc_html( gf( 'ip_title' ) ); ?></h2>
	<div class="plist">
	<?php foreach ( $vids as $v ) : $y = gf_yt_id( $v['video'] ); ?>
		<a href="<?php echo esc_url( $y ? "https://www.youtube.com/watch?v=$y" : gf_url( '/פודקאסט/' ) ); ?>"<?php echo $y ? ' data-yt="' . esc_attr( $y ) . '" data-pop' : ''; ?>><span class="play"><?php echo gf_icon( 'play' ); // phpcs:ignore ?></span><h3><?php echo esc_html( $v['title'] ); ?></h3></a>
	<?php endforeach; ?>
	</div>
</div></section>
<?php endif; ?>
<section class="sec"><div class="wrap quality">
	<div class="q-img"><?php echo gf_img( gf( 'q_image' ), 'medium_large', array( 'sizes' => '260px' ) ); // phpcs:ignore ?></div>
	<div class="q-text"><p><?php echo esc_html( gf( 'q_text' ) ); ?></p><?php echo gf_btn( gf( 'q_btn' ), gf( 'q_url' ), 'light' ); // phpcs:ignore ?></div>
</div></section>
<section class="sec guides"><div class="wrap"><h2><?php echo esc_html( gf( 'info_title' ) ); ?></h2><div class="guide-row">
	<?php foreach ( gf_rows( 'info' ) as $i ) : ?>
		<a class="guide" href="<?php echo esc_url( gf_url( $i['url'] ) ); ?>"><span class="guide-p"><?php echo gf_img( isset( $i['image'] ) ? $i['image'] : 0, 'large', array( 'sizes' => '(max-width: 760px) 92vw, 420px' ) ); // phpcs:ignore ?></span><h3><?php echo esc_html( $i['label'] ); ?></h3><span class="guide-m"><?php echo esc_html( gf( 'info_more' ) ) . gf_icon( 'prev' ); // phpcs:ignore ?></span></a>
	<?php endforeach; ?>
</div></div></section>
<?php if ( $late ) { gf_form( 'fi', array( 'id' => 'form2', 'class' => 'mist' ) ); }
