<?php defined( 'ABSPATH' ) || exit; $pid = $args['id']; ?>
<section class="h-pod"><div class="w">
	<div class="top"><h2 class="gild"><?php echo esc_html( gf( 'pod_title', $pid ) ); ?></h2><span class="by"><?php echo esc_html( gf( 'pod_sub', $pid ) ); ?></span></div>
	<div class="wave" aria-hidden="true"><?php for ( $i = 0; $i < 96; $i++ ) { echo '<i style="--h:' . round( 14 + 86 * abs( sin( $i * .41 ) * cos( $i * .173 + 1 ) ) ) . '%;--d:' . ( $i * 37 % 90 ) / 100 . 's"></i>'; } ?></div>
	<div class="split">
		<div><div class="rich"><?php echo gf_rich( gf( 'pod_text', $pid ) ); // phpcs:ignore ?></div><?php echo gf_btn( gf( 'pod_btn', $pid ), gf( 'pod_url', $pid ), 'ghost' ); // phpcs:ignore ?></div>
		<div class="eps">
			<?php foreach ( gf_rows( 'episodes', $pid ) as $e ) : ?>
				<a href="<?php echo esc_url( gf_url( $e['url'] ) ); ?>"><h3><?php echo esc_html( $e['label'] ); ?></h3><span><?php echo esc_html( gf( 'pod_more', $pid ) ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="vids four"><?php foreach ( gf_rows( 'interviews', $pid ) as $v ) { echo gf_video( $v['video'], $v['image'], $v['title'], 'wide16' ); } // phpcs:ignore ?></div>
</div></section>
