<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-fam" id="family"><div class="w">
	<div class="lead-in">
		<?php echo gf_video( gf( 'fam_video', $pid ), gf( 'fam_vimage', $pid ), gf( 'fam_vtitle', $pid ), 'fam-main' ); // phpcs:ignore ?>
		<div><h3><span class="gild"><?php echo esc_html( gf( 'fam_line1', $pid ) ); ?></span> <?php echo esc_html( gf( 'fam_line2', $pid ) ); ?></h3><div class="rich"><?php echo gf_rich( gf( 'fam_text', $pid ) ); // phpcs:ignore ?></div></div>
	</div>
	<div class="fam-two"><h2><?php echo esc_html( gf( 'fam_title2', $pid ) ); ?></h2>
	<div class="vids three"><?php foreach ( gf_rows( 'fam_videos', $pid ) as $v ) { echo gf_video( $v['video'], $v['image'], $v['title'], 'face' ); } // phpcs:ignore ?></div></div>
</div></section>
