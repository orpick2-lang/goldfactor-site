<?php defined( 'ABSPATH' ) || exit; ?>
<section class="topics"><div class="wrap">
	<?php foreach ( gf_rows( 'cards', $args['id'] ) as $c ) : ?>
		<a href="<?php echo esc_url( gf_url( $c['url'] ) ); ?>"><h3><?php echo gf_icon( 'hex' ) . esc_html( $c['title'] ); // phpcs:ignore ?></h3><span><?php echo esc_html( $c['text'] ); ?></span><span class="more"><?php echo esc_html( $c['label'] ); ?></span></a>
	<?php endforeach; ?>
</div></section>
