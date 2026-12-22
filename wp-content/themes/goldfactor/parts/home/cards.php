<?php defined( 'ABSPATH' ) || exit; ?>
<section class="h-doors">
	<?php foreach ( gf_rows( 'cards', $args['id'] ) as $c ) : $m = sanitize_key( $c['mark'] ?? '' ); $svg = GF_DIR . "/assets/img/mark-$m.svg"; ?>
		<a class="d-<?php echo esc_attr( $m ); ?>" href="<?php echo esc_url( gf_url( $c['url'] ) ); ?>">
			<span class="medal"><?php if ( $m && is_file( $svg ) ) { readfile( $svg ); } // phpcs:ignore ?></span>
			<h3><?php echo esc_html( $c['title'] ); ?></h3>
			<span class="tx"><?php echo esc_html( $c['text'] ); ?></span>
			<span class="go"><?php echo esc_html( $c['label'] ); ?></span>
		</a>
	<?php endforeach; ?>
</section>
