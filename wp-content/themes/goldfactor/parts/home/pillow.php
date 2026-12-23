<?php
/** Pillow on the home page: the opening screen of the questionnaire itself. A choice here is already the first answer. */
defined( 'ABSPATH' ) || exit;
$pid = $args['id'];
$url = gf_url( gf( 'pillow_url', $pid ) );
$who = array( 'relative' => 'עבור אדם קרוב', 'myself' => 'עבורי' );
?>
<section class="h-pil">
	<div class="pl-tx"><img class="pl-rose" src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500" loading="lazy">
		<div class="text"><h2><?php echo esc_html( gf( 'pillow_title', $pid ) ); ?></h2><div class="rich"><?php echo gf_rich( gf( 'pillow_text', $pid ) ); // phpcs:ignore ?></div><?php echo gf_btn( gf( 'pillow_btn', $pid ), gf( 'pillow_url', $pid ) ); // phpcs:ignore ?></div></div>
	<div class="pl-app"><div class="pl-set">
		<div class="pl-tab" aria-hidden="true"><img src="<?php echo esc_url( GF_URI . '/assets/img/pillow-tablet.webp' ); ?>" alt="" width="1620" height="1140" loading="lazy" decoding="async"></div>
		<div class="pl-ph"><i class="pl-cam" aria-hidden="true"></i><div class="pl-scr">
			<div class="pl-bar" aria-hidden="true"><img src="<?php echo esc_url( GF_URI . '/assets/img/logo-light.png' ); ?>" alt="" width="112" height="75" loading="lazy"><b>Pillow</b></div>
			<p class="pl-q" id="pl-q">אני מתעניין עבור</p>
			<div class="pl-opts" role="group" aria-labelledby="pl-q">
			<?php foreach ( $who as $k => $w ) : ?>
				<a href="<?php echo esc_url( $url . '#for=' . $k ); ?>"><span class="pl-f f-<?php echo esc_attr( $k ); ?>"></span><span><?php echo esc_html( $w ); ?></span></a>
			<?php endforeach; ?>
			</div>
		</div></div>
	</div></div>
</section>
