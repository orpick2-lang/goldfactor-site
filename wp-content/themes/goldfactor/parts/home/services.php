<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-svc">
	<div class="top"><div class="w"><h2><?php foreach ( preg_split( '/(?<=\.)\s+/u', trim( gf( 'services_title', $pid ) ) ) as $l ) { echo '<span>' . esc_html( $l ) . '</span> '; } ?></h2><div class="rich"><?php echo gf_rich( gf( 'services_text', $pid ) ); // phpcs:ignore ?></div></div></div>
	<div class="rail svx" id="svc-rail">
		<?php foreach ( gf_rows( 'services', $pid ) as $s ) : ?>
			<a href="<?php echo esc_url( gf_url( $s['url'] ) ); ?>"><span class="ph"><?php echo gf_img( $s['image'], 'full', array( 'sizes' => '(max-width: 980px) 78vw, 420px' ) ); // phpcs:ignore ?></span><span class="tx"><span class="ar" aria-hidden="true"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></span><strong><?php echo esc_html( $s['title'] ); ?></strong><span class="d"><?php echo esc_html( $s['text'] ); ?></span></span></a>
		<?php endforeach; ?>
	</div>
	<div class="w"><i class="prog" aria-hidden="true"></i></div>
</section>
