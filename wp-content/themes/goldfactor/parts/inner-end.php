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
<section class="sec pods"><div class="wrap"><p class="gold"><?php echo esc_html( gf( 'ip_pre' ) ); ?></p><h2><?php echo esc_html( gf( 'ip_title' ) ); ?></h2>
	<div class="slide" data-slide><ul class="pod-row" tabindex="0" aria-label="<?php echo esc_attr( gf( 'ip_title' ) ); ?>">
	<?php foreach ( $vids as $v ) : $y = gf_yt_id( $v['video'] ); ?>
		<li><a class="pod" href="<?php echo esc_url( $y ? "https://www.youtube.com/watch?v=$y" : gf_url( '/פודקאסט/' ) ); ?>"<?php echo $y ? ' data-yt="' . esc_attr( $y ) . '" data-pop' : ''; ?>><span class="pod-i"><?php echo $y ? '<img src="https://i.ytimg.com/vi/' . esc_attr( $y ) . '/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async">' : ''; ?><i class="play"><?php echo gf_icon( 'play' ); // phpcs:ignore ?></i></span><h3><?php echo esc_html( $v['title'] ); ?></h3></a></li>
	<?php endforeach; ?>
	</ul><button class="s-go" type="button" data-go="-1" aria-label="הקודם"><?php echo gf_icon( 'next' ); // phpcs:ignore ?></button><button class="s-go" type="button" data-go="1" aria-label="הבא"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></button><div class="s-dots" aria-hidden="true"></div></div>
</div></section>
<?php endif; ?>
<section class="sec"><div class="wrap quality">
	<div class="q-img"><?php echo gf_img( gf( 'q_image' ), 'medium_large', array( 'sizes' => '260px' ) ); // phpcs:ignore ?></div>
	<div class="q-text"><p><?php echo esc_html( gf( 'q_text' ) ); ?></p><?php echo gf_btn( gf( 'q_btn' ), gf( 'q_url' ), 'light' ); // phpcs:ignore ?></div>
</div></section>
<section class="sec guides"><div class="wrap"><h2><?php echo esc_html( gf( 'info_title' ) ); ?></h2><div class="guide-row">
	<?php foreach ( gf_rows( 'info' ) as $i ) : ?>
		<?php $ic = isset( $i['icon'] ) && in_array( $i['icon'], array( 'code', 'compare', 'podcast' ), true ) ? $i['icon'] : 'code'; ?><a class="guide g-<?php echo esc_attr( $ic ); ?>" href="<?php echo esc_url( gf_url( $i['url'] ) ); ?>"><img src="<?php echo esc_url( GF_URI . "/assets/img/g-$ic.svg" ); ?>" alt="" width="200" height="200" loading="lazy"><h3><?php echo esc_html( $i['label'] ); ?></h3><span class="guide-m"><?php echo esc_html( gf( 'info_more' ) ) . gf_icon( 'prev' ); // phpcs:ignore ?></span></a>
	<?php endforeach; ?>
</div></div></section>
<?php if ( $late ) { gf_form( 'fi', array( 'id' => 'form2', 'class' => 'mist' ) ); }
