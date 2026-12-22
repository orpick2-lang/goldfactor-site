<?php defined( 'ABSPATH' ) || exit; ?>
<section class="h-doors">
	<?php foreach ( gf_rows( 'cards', $args['id'] ) as $c ) : ?>
		<a href="<?php echo esc_url( gf_url( $c['url'] ) ); ?>">
			<?php echo gf_img( $c['image'] ?? 0, 'full', array( 'alt' => '', 'sizes' => '(max-width: 980px) 420px, 1040px' ) ); // phpcs:ignore ?>
			<span class="in"><h3><?php echo esc_html( $c['title'] ); ?></h3><span class="tx"><?php echo esc_html( $c['text'] ); ?></span><span class="go"><?php echo esc_html( $c['label'] ); ?></span></span>
		</a>
	<?php endforeach; ?>
</section>
