<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="sec slate" id="family"><div class="wrap stack">
	<div class="cols mid">
		<?php echo gf_video( gf( 'fam_video', $pid ), gf( 'fam_vimage', $pid ), gf( 'fam_vtitle', $pid ), 'tall' ); // phpcs:ignore ?>
		<div class="c-text"><h3 class="h2"><span class="gold"><?php echo esc_html( gf( 'fam_line1', $pid ) ); ?></span> <?php echo esc_html( gf( 'fam_line2', $pid ) ); ?></h3><div class="rich"><?php echo gf_rich( gf( 'fam_text', $pid ) ); // phpcs:ignore ?></div></div>
	</div>
	<div><h2><?php echo esc_html( gf( 'fam_title2', $pid ) ); ?></h2><div class="strip three">
		<?php foreach ( gf_rows( 'fam_videos', $pid ) as $v ) { echo gf_video( $v['video'], $v['image'], $v['title'], 'square' ); } // phpcs:ignore ?>
	</div></div>
</div></section>
