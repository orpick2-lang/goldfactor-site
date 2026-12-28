<?php
/** Right under the hero: the ranking and all the services together, then the words and one clear step. */
defined( 'ABSPATH' ) || exit;
$pid   = $args['id'];
$cards = gf_rows( 'cards', $pid );
$c     = $cards ? $cards[0] : array();
?>
<section class="h-start"><div class="w">
	<h2><?php
	/* Three pillars: the strong word large, whose it is under it. The words stay in their order, so it reads as one line to search engines and screen readers. */
	$ics = array( 'shield', 'leaf', 'gem' );
	foreach ( preg_split( '/(?<=\.)\s+/u', trim( gf( 'services_title', $pid ) ) ) as $n => $l ) {
		$w = preg_split( '/\s+(?=\S+$)/u', $l, 2 );
		echo '<span><img src="' . esc_url( GF_URI . '/assets/img/ic/' . $ics[ $n % 3 ] . '.svg' ) . '" alt="" width="92" height="92"><b>' . esc_html( $w[0] ) . '</b>' . ( isset( $w[1] ) ? ' <i>' . esc_html( $w[1] ) . '</i>' : '' ) . '</span> ';
	}
	?></h2>
	<div class="st-grid">
		<?php if ( $c ) : $svg = GF_DIR . '/assets/img/mark-' . sanitize_key( $c['mark'] ?? '' ) . '.svg'; ?>
		<a class="st-rank" href="<?php echo esc_url( gf_url( $c['url'] ) ); ?>">
			<span class="medal"><?php if ( is_file( $svg ) ) { readfile( $svg ); } // phpcs:ignore ?></span>
			<div class="st-say"><h3><?php echo esc_html( $c['title'] ); ?></h3><span class="tx"><?php echo esc_html( $c['text'] ); ?></span></div>
			<span class="btn btn-gold"><?php echo esc_html( $c['label'] ); ?></span>
		</a>
		<?php endif; ?>
		<?php foreach ( gf_rows( 'services', $pid ) as $s ) : ?>
		<a class="st-svc" href="<?php echo esc_url( gf_url( $s['url'] ) ); ?>">
			<span class="ph"><?php echo gf_img( $s['image'], 'full', array( 'sizes' => '(max-width: 760px) 120px, 320px' ) ); // phpcs:ignore ?></span>
			<span class="tx"><strong><?php echo esc_html( $s['title'] ); ?></strong><span class="d"><?php echo esc_html( $s['text'] ); ?></span></span>
			<span class="ar" aria-hidden="true"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></span>
		</a>
		<?php endforeach; ?>
	</div>
	<div class="st-foot">
		<div class="rich"><?php echo preg_replace( '~^(\s*<p>[^<.]+\.)\s+([^<]+)</p>~u', '$1 <span>$2</span></p>', gf_rich( gf( 'services_text', $pid ) ) ); // phpcs:ignore ?></div>
		<div class="btns"><?php echo gf_btn( gf( 'cta_label' ), gf( 'cta_url' ), 'main' ); // phpcs:ignore ?><a class="btn btn-line" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></a></div>
	</div>
</div></section>
