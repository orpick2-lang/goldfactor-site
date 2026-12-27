<?php
defined( 'ABSPATH' ) || exit;
$pid = $args['id'];
$one = preg_replace( '~\S*\d[\d,.]*~u', '<b>$0</b>', esc_html( gf( 'fam_line1', $pid ) ), 1 ); // the number is the headline
?>
<section class="h-fam" id="family">
	<div class="lead-in">
		<div class="fam-pic"><?php echo gf_video( gf( 'fam_video', $pid ), gf( 'fam_vimage', $pid ), gf( 'fam_vtitle', $pid ), 'fam-main' ); // phpcs:ignore ?><span class="fam-cap" aria-hidden="true"><?php echo esc_html( gf( 'fam_vtitle', $pid ) ); ?></span></div>
		<div class="w"><div class="fam-say"><h3><span><?php echo $one; // phpcs:ignore ?></span> <?php echo esc_html( gf( 'fam_line2', $pid ) ); ?></h3><div class="rich"><?php echo gf_rich( gf( 'fam_text', $pid ) ); // phpcs:ignore ?></div></div></div>
	</div>
	<div class="w"><div class="fam-two"><h2><?php echo esc_html( gf( 'fam_title2', $pid ) ); ?></h2>
	<div class="vids three"><?php foreach ( gf_rows( 'fam_videos', $pid ) as $v ) { echo gf_video( $v['video'], $v['image'], $v['title'], 'face' ); } // phpcs:ignore ?></div></div></div>
</section>
