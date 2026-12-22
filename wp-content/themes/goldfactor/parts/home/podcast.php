<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="sec ink"><div class="wrap stack">
	<div class="cols">
		<div class="c-text"><h2 class="pod-h"><?php echo esc_html( gf( 'pod_title', $pid ) ); ?></h2><span class="pod-s"><?php echo esc_html( gf( 'pod_sub', $pid ) ); ?></span><div class="rich"><?php echo gf_rich( gf( 'pod_text', $pid ) ); // phpcs:ignore ?></div><?php echo gf_btn( gf( 'pod_btn', $pid ), gf( 'pod_url', $pid ), 'light' ); // phpcs:ignore ?></div>
		<div class="eps wide">
			<?php foreach ( gf_rows( 'episodes', $pid ) as $e ) : ?>
				<a href="<?php echo esc_url( gf_url( $e['url'] ) ); ?>"><h3><?php echo esc_html( $e['label'] ); ?></h3><span><?php echo esc_html( gf( 'pod_more', $pid ) ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="strip four"><?php foreach ( gf_rows( 'interviews', $pid ) as $v ) { echo gf_video( $v['video'], $v['image'], $v['title'], 'wide16' ); } // phpcs:ignore ?></div>
</div></section>
