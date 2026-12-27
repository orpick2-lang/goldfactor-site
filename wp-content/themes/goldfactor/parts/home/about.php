<?php
defined( 'ABSPATH' ) || exit;
$pid = $args['id'];
$ps  = array_values( array_filter( array_map( 'trim', preg_split( '~\R\s*\R~u', str_replace( '</p>', "\n\n", str_replace( '<p>', '', (string) gf( 'about_text', $pid ) ) ) ) ), 'strlen' ) );
$ics = array( 'people', 'heart', 'house' );
?>
<section class="h-about"><div class="w">
	<div class="text">
		<h2><?php echo esc_html( gf( 'about_title', $pid ) ); ?></h2>
		<div class="btns"><?php echo gf_btn( gf( 'about_btn1', $pid ), gf( 'about_url1', $pid ) ) . gf_btn( gf( 'about_btn2', $pid ), gf( 'about_url2', $pid ), 'line' ); // phpcs:ignore ?></div>
	</div>
	<div class="ab-l">
		<?php foreach ( $ps as $i => $p ) : ?>
			<div class="ab-i"><img src="<?php echo esc_url( GF_URI . '/assets/img/ic/' . $ics[ $i % 3 ] . '.svg' ); ?>" alt="" width="88" height="88" loading="lazy"><p><?php echo wp_kses_post( $p ); ?></p></div>
		<?php endforeach; ?>
	</div>
</div>
</section>
<?php if ( gf( 'about_mark', $pid ) ) : /* sits on the seam: from here a line goes down to the questions */ ?><div class="h-mark"><p><?php echo esc_html( gf( 'about_mark', $pid ) ); ?></p></div><?php endif; ?>
