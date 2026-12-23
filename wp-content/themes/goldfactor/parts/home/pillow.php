<?php
/** Pillow on the home page: the opening screen of the questionnaire itself. A choice here is already the first answer. */
defined( 'ABSPATH' ) || exit;
$pid = $args['id'];
$url = gf_url( gf( 'pillow_url', $pid ) );
$who = array(
	'relative' => array( 'עבור אדם קרוב', '<circle cx="11" cy="9" r="4"/><circle cx="22" cy="11" r="3.500"/><path d="M3 27c0-7 3-10 8-10s8 3 8 10M19 19c6-3 10 1 10 8"/>' ),
	'myself'   => array( 'עבורי', '<circle cx="16" cy="9" r="5"/><path d="M6 28c0-7 4-11 10-11s10 4 10 11"/>' ),
);
?>
<section class="h-pil">
	<div class="pl-tx"><img class="pl-rose" src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500" loading="lazy">
		<div class="text"><h2><?php echo esc_html( gf( 'pillow_title', $pid ) ); ?></h2><div class="rich"><?php echo gf_rich( gf( 'pillow_text', $pid ) ); // phpcs:ignore ?></div><?php echo gf_btn( gf( 'pillow_btn', $pid ), gf( 'pillow_url', $pid ) ); // phpcs:ignore ?></div></div>
	<div class="pl-app"><div class="pl-set">
		<img class="pl-disc" src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500" loading="lazy">
		<div class="pl-tab" aria-hidden="true"><img src="<?php echo esc_url( GF_URI . '/assets/img/pillow-tablet.webp' ); ?>" alt="" width="1440" height="984" loading="lazy" decoding="async"></div>
		<div class="pl-ph"><div class="pl-scr">
			<div class="pl-bar" aria-hidden="true"><img src="<?php echo esc_url( GF_URI . '/assets/img/logo-light.png' ); ?>" alt="" width="112" height="75" loading="lazy"><b>Pillow</b></div>
			<p class="pl-q" id="pl-q">אני מתעניין עבור</p>
			<div class="pl-opts" role="group" aria-labelledby="pl-q">
			<?php foreach ( $who as $k => $w ) : ?>
				<a href="<?php echo esc_url( $url . '#for=' . $k ); ?>"><span class="pl-i"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $w[1]; // phpcs:ignore ?></svg></span><span><?php echo esc_html( $w[0] ); ?></span></a>
			<?php endforeach; ?>
			</div>
		</div></div>
	</div></div>
</section>
