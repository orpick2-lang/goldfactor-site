<?php defined( 'ABSPATH' ) || exit;
$phone = gf( 'phone' );
$wa    = gf( 'whatsapp' ) ? add_query_arg( array( 'phone' => rawurlencode( gf( 'whatsapp' ) ), 'text' => rawurlencode( gf( 'wa_text' ) ) ), 'https://api.whatsapp.com/send' ) : '';
$form  = is_front_page() || is_tax( 'seniorliving' ) || is_singular( 'nursing' ) || is_page_template( 'template-rating.php' ) ? '#form' : home_url( '/#form' );
?>
</main>
<div class="foot-bar"><?php echo esc_html( gf( 'foot_bar' ) ); ?> <a href="<?php echo esc_url( gf_tel( $phone ) ); ?>"><span dir="ltr"><?php echo esc_html( $phone ); ?></span></a></div>
<footer class="foot">
	<div class="wrap">
		<div class="foot-cols">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( GF_URI . '/assets/img/logo-light.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy" width="150" height="101"></a>
			<div><strong><?php echo esc_html( gf( 'foot_t1' ) ); ?></strong><ul><?php gf_menu_plain( 'footer_pages' ); ?></ul></div>
			<div><strong><?php echo esc_html( gf( 'foot_t2' ) ); ?></strong><ul><?php gf_menu_plain( 'footer_about' ); ?></ul>
				<strong><?php echo esc_html( gf( 'foot_pillow' ) ); ?></strong><?php echo gf_btn( gf( 'foot_pbtn' ), gf( 'foot_purl' ) ); // phpcs:ignore ?></div>
			<div><strong><?php echo esc_html( gf( 'foot_t3' ) ); ?></strong><ul><?php
			foreach ( gf_rows( 'social' ) as $s ) {
				echo '<li><a href="' . esc_url( $s['url'] ) . '">' . esc_html( $s['label'] ) . '</a></li>';
			}
			?></ul></div>
		</div>
		<p class="copy"><?php echo esc_html( gf( 'copyright' ) ); ?></p>
	</div>
</footer>
<?php if ( $wa ) : ?><a class="wa" href="<?php echo esc_url( $wa ); ?>" aria-label="WhatsApp"><?php echo gf_icon( 'wa' ); // phpcs:ignore ?></a><?php endif; ?>
<?php get_template_part( 'parts/talk', null, array( 'wa' => $wa ) ); ?>
<div class="bar">
	<a class="bar-main" data-talk href="<?php echo esc_url( $form ); ?>"><?php echo esc_html( gf( 'bar_label' ) ); ?></a>
	<a class="bar-tel" href="<?php echo esc_url( gf_tel( $phone ) ); ?>" aria-label="<?php echo esc_attr( $phone ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?></a>
	<?php if ( $wa ) : ?><a class="bar-wa" href="<?php echo esc_url( $wa ); ?>" aria-label="WhatsApp"><?php echo gf_icon( 'wa' ); // phpcs:ignore ?></a><?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
