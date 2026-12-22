<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="sec mist"><div class="wrap">
	<div class="cols split"><h2><?php echo esc_html( gf( 'services_title', $pid ) ); ?></h2><div class="rich wide"><?php echo gf_rich( gf( 'services_text', $pid ) ); // phpcs:ignore ?></div></div>
	<div class="svc">
		<?php foreach ( gf_rows( 'services', $pid ) as $i => $s ) : ?>
			<a href="<?php echo esc_url( gf_url( $s['url'] ) ); ?>"><?php echo gf_img( $s['image'], 0 === $i ? 'large' : 'medium_large', array( 'sizes' => '(max-width: 980px) 112px, ' . ( 0 === $i ? '620px' : '420px' ) ) ); // phpcs:ignore ?><span><strong><?php echo esc_html( $s['title'] ); ?></strong><span><?php echo esc_html( $s['text'] ); ?></span></span></a>
		<?php endforeach; ?>
	</div>
</div></section>
