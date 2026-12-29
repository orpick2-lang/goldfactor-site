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
			<div><details class="ff" open data-mobile-closed><summary><?php echo esc_html( gf( 'foot_t1' ) ); ?><?php echo gf_icon( 'chev' ); // phpcs:ignore ?></summary><ul><?php gf_menu_plain( 'footer_pages' ); ?></ul></details></div>
			<div><details class="ff" open data-mobile-closed><summary><?php echo esc_html( gf( 'foot_t2' ) ); ?><?php echo gf_icon( 'chev' ); // phpcs:ignore ?></summary><ul><?php gf_menu_plain( 'footer_about' ); ?></ul></details>
				<strong><?php echo esc_html( gf( 'foot_pillow' ) ); ?></strong><?php echo gf_btn( gf( 'foot_pbtn' ), gf( 'foot_purl' ) ); // phpcs:ignore ?></div>
			<div><details class="ff" open data-mobile-closed><summary><?php echo esc_html( gf( 'foot_t3' ) ); ?><?php echo gf_icon( 'chev' ); // phpcs:ignore ?></summary><ul class="social"><?php
			foreach ( gf_rows( 'social' ) as $s ) {
				echo '<li><a href="' . esc_url( $s['url'] ) . '">' . gf_social_icon( $s['url'] ) . '<span>' . esc_html( $s['label'] ) . '</span></a></li>';
			}
			?></ul></details></div>
		</div>
		<p class="copy"><?php echo esc_html( gf( 'copyright' ) ); ?></p>
	</div>
</footer>
<?php if ( $wa ) : ?><a class="wa" href="<?php echo esc_url( $wa ); ?>" aria-label="WhatsApp"><?php echo gf_icon( 'wa' ); // phpcs:ignore ?></a><?php endif; ?>
<?php get_template_part( 'parts/talk', null, array( 'wa' => $wa ) ); ?>
<div class="bar">
	<a class="bar-main" data-talk href="<?php echo esc_url( $form ); ?>"><svg width="22" height="18" viewBox="0 0 22 18" fill="none" stroke="currentColor" stroke-width="1.600" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.500 2.500h19v13h-19zM2 3l9 7.500L20 3"/></svg><span><?php echo esc_html( gf( 'bar_label' ) ); ?></span></a>
	<?php if ( gf( 'bar2_label' ) ) : ?><a class="bar-fit" href="<?php echo esc_url( gf_url( gf( 'bar2_url' ) ) ); ?>"><svg width="22" height="21" viewBox="0 0 22 21" fill="none" stroke="currentColor" stroke-width="1.600" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.500 10.500 11 2l9.500 8.500M4 8.500V19h14V8.500M11 16.200s-3.800-2-3.800-4.300c0-2.200 2.900-2.500 3.800-.6.900-1.900 3.800-1.600 3.800.6 0 2.300-3.800 4.300-3.800 4.300z"/></svg><span><?php echo esc_html( gf( 'bar2_label' ) ); ?></span></a><?php endif; ?>
</div>
<div class="quick">
	<?php if ( $wa ) : ?><a class="q-wa" href="<?php echo esc_url( $wa ); ?>" aria-label="WhatsApp"><?php echo gf_icon( 'wa' ); // phpcs:ignore ?></a><?php endif; ?>
	<a class="q-tel" href="<?php echo esc_url( gf_tel( $phone ) ); ?>" aria-label="<?php echo esc_attr( $phone ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?></a>
</div>
<?php get_template_part( 'parts/find' ); ?>
<?php wp_footer(); ?>
</body>
</html>
