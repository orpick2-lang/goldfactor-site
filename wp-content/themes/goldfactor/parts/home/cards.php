<?php defined( 'ABSPATH' ) || exit; ?>
<section class="h-topics"><div class="w">
	<?php foreach ( gf_rows( 'cards', $args['id'] ) as $c ) : ?>
		<a href="<?php echo esc_url( gf_url( $c['url'] ) ); ?>"><h3><?php echo esc_html( $c['title'] ); ?></h3><p><?php echo esc_html( $c['text'] ); ?></p><span class="go"><?php echo esc_html( $c['label'] ); ?></span></a>
	<?php endforeach; ?>
</div></section>
