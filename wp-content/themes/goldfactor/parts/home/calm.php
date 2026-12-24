<?php
/** The home page, short and quiet. Same fields and same words as the full one. */
defined( 'ABSPATH' ) || exit;
$pid = $args['id'];
$cta = gf_btn( gf( 'cta_label' ), gf( 'cta_url' ), 'main' );
$tel = '<a class="btn btn-ghost" href="' . esc_url( gf_tel( gf( 'phone' ) ) ) . '">' . gf_icon( 'phone' ) . '<span dir="ltr">' . esc_html( gf( 'phone' ) ) . '</span></a>';
get_template_part( 'parts/home/hero', null, array( 'id' => $pid, 'btns' => $cta . $tel ) );
?>
<section class="c-doors">
	<?php foreach ( gf_rows( 'cards', $pid ) as $c ) : $svg = GF_DIR . '/assets/img/mark-' . sanitize_key( $c['mark'] ?? '' ) . '.svg'; ?>
		<a href="<?php echo esc_url( gf_url( $c['url'] ) ); ?>"><span class="medal"><?php if ( is_file( $svg ) ) { readfile( $svg ); } // phpcs:ignore ?></span><span><strong><?php echo esc_html( $c['title'] ); ?></strong><em><?php echo esc_html( $c['text'] ); ?></em></span></a>
	<?php endforeach; ?>
</section>
<?php get_template_part( 'parts/home/reviews', null, $args ); get_template_part( 'parts/home/maria', null, $args ); ?>
<section class="c-how"><div class="w">
	<h2><?php echo esc_html( gf( 'about_title', $pid ) ); ?></h2>
	<div class="c-three">
		<?php
		$ics = array( 'people', 'heart', 'house' );
		$ps  = array_values( array_filter( array_map( 'trim', preg_split( '~\R\s*\R~u', str_replace( '</p>', "\n\n", str_replace( '<p>', '', (string) gf( 'about_text', $pid ) ) ) ) ), 'strlen' ) );
		foreach ( $ps as $i => $p ) :
			?>
			<div><i style="--m:url(<?php echo esc_url( GF_URI . '/assets/img/ic/' . $ics[ $i % 3 ] . '-i.svg' ); ?>)" aria-hidden="true"></i><p><?php echo wp_kses_post( $p ); ?></p></div>
		<?php endforeach; ?>
	</div>
	<?php echo $cta; // phpcs:ignore ?>
</div></section>
<section class="c-svc"><div class="w">
	<h2><?php echo esc_html( gf( 'services_title', $pid ) ); ?></h2>
	<div class="c-row"><?php foreach ( gf_rows( 'services', $pid ) as $s ) : ?>
		<a href="<?php echo esc_url( gf_url( $s['url'] ) ); ?>"><?php echo gf_img( $s['image'], 'full', array( 'alt' => '', 'sizes' => '(max-width: 980px) 90vw, 300px' ) ); // phpcs:ignore ?><span><strong><?php echo esc_html( $s['title'] ); ?></strong><em><?php echo esc_html( $s['text'] ); ?></em></span></a>
	<?php endforeach; ?></div>
</div></section>
<section class="c-fam" id="family"><div class="w">
	<div class="c-say"><h2><span><?php echo esc_html( gf( 'fam_line1', $pid ) ); ?></span> <?php echo esc_html( gf( 'fam_line2', $pid ) ); ?></h2><div class="rich"><?php echo gf_rich( gf( 'fam_text', $pid ) ); // phpcs:ignore ?></div></div>
	<div class="c-hear"><h3><?php echo esc_html( gf( 'fam_title2', $pid ) ); ?></h3><div class="c-vids"><?php foreach ( gf_rows( 'fam_videos', $pid ) as $v ) { echo gf_video( $v['video'], $v['image'], $v['title'], 'face' ); } // phpcs:ignore ?></div></div>
</div></section>
<?php gf_form( 'fh', array( 'id' => 'form', 'class' => 'lead-a', 'mkt' => gf( 'fh_mkt1' ) ) ); ?>
<section class="c-pod"><a href="<?php echo esc_url( gf_url( gf( 'pod_url', $pid ) ) ); ?>"><img src="<?php echo esc_url( GF_URI . '/assets/img/g-podcast.svg' ); ?>" alt="" width="64" height="64" loading="lazy"><span><strong><?php echo esc_html( gf( 'pod_title', $pid ) ); ?></strong> <?php echo esc_html( gf( 'pod_sub', $pid ) ); ?></span><b><?php echo esc_html( gf( 'pod_btn', $pid ) ); ?></b></a></section>
