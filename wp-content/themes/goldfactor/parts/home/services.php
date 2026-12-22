<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-svc">
	<div class="w top"><h2><?php echo esc_html( gf( 'services_title', $pid ) ); ?></h2><div class="rich"><?php echo gf_rich( gf( 'services_text', $pid ) ); // phpcs:ignore ?></div></div>
	<div class="rail" id="svc-rail" tabindex="0" role="group" aria-label="<?php echo esc_attr( gf( 'services_title', $pid ) ); ?>">
		<?php foreach ( gf_rows( 'services', $pid ) as $s ) : ?>
			<a href="<?php echo esc_url( gf_url( $s['url'] ) ); ?>"><span class="ph"><?php echo gf_img( $s['image'], 'full', array( 'sizes' => '(max-width: 980px) 400px, 830px' ) ); // phpcs:ignore ?></span><strong><?php echo esc_html( $s['title'] ); ?></strong><span class="d"><?php echo esc_html( $s['text'] ); ?></span></a>
		<?php endforeach; ?>
	</div>
	<div class="w"><div class="step"><button type="button" data-rail="-1" aria-controls="svc-rail" aria-label="השירותים הקודמים"><?php echo gf_icon( 'next' ); // phpcs:ignore ?></button><button type="button" data-rail="1" aria-controls="svc-rail" aria-label="השירותים הבאים"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></button><i class="prog" aria-hidden="true"></i></div></div>
</section>
