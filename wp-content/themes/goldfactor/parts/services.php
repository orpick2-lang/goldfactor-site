<?php
/** The other services, at the end of a service page. The list is the one of the home page. $args: not */
defined( 'ABSPATH' ) || exit;
$front = (int) get_option( 'page_on_front' );
?>
<section class="gx gx-mist more-svc"><h2><?php echo esc_html( gf( 'services_title', $front ) ); ?></h2><div class="svb">
<?php foreach ( gf_rows( 'services', $front ) as $s ) : if ( $s['url'] === $args['not'] ) { continue; } ?>
	<a href="<?php echo esc_url( gf_url( $s['url'] ) ); ?>"><span class="ph"><?php echo gf_img( $s['image'], 'medium_large', array( 'alt' => '', 'sizes' => '(max-width: 680px) 120px, 320px' ) ); // phpcs:ignore ?></span><span class="tx"><strong><?php echo esc_html( $s['title'] ); ?></strong><?php if ( ! empty( $s['text'] ) ) : ?><em><?php echo esc_html( $s['text'] ); ?></em><?php endif; ?></span><span class="ar" aria-hidden="true"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></span></a>
<?php endforeach; ?>
</div></section>
