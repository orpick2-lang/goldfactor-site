<?php
/** The podcast: a studio screen, and under it the episodes on one line of sound. Pointing at an episode puts it on the screen. */
defined( 'ABSPATH' ) || exit;
$pid = $args['id'];
$eps = gf_rows( 'episodes', $pid );
foreach ( $eps as $k => $e ) {
	$eps[ $k ]['yt'] = gf_page_yt( $e['url'] );
}
$films = array_filter( wp_list_pluck( $eps, 'yt' ) );
$first = key( $films );
?>
<section class="h-pod"><div class="w">
	<div class="pod-top">
		<div class="pod-say">
			<h2 class="gild"><?php echo esc_html( gf( 'pod_title', $pid ) ); ?></h2>
			<p class="by"><?php echo esc_html( gf( 'pod_sub', $pid ) ); ?></p>
			<div class="rich"><?php echo gf_rich( gf( 'pod_text', $pid ) ); // phpcs:ignore ?></div>
			<?php echo gf_btn( gf( 'pod_btn', $pid ), gf( 'pod_url', $pid ), 'gold' ); // phpcs:ignore ?>
		</div>
		<?php if ( $films ) : ?>
		<div class="pod-screen"><div class="scr">
			<?php foreach ( $films as $k => $yt ) : ?>
				<a class="yt<?php echo $k === $first ? ' on' : ''; ?>" data-ep="<?php echo (int) $k; ?>" href="https://www.youtube.com/watch?v=<?php echo esc_attr( $yt ); ?>" data-yt="<?php echo esc_attr( $yt ); ?>" data-pop aria-label="<?php echo esc_attr( $eps[ $k ]['label'] ); ?>"><?php echo gf_yt_pic( $yt, '(max-width: 980px) 1px, 720px' ); // phpcs:ignore ?><span class="play"><?php echo gf_icon( 'play' ); // phpcs:ignore ?></span></a>
			<?php endforeach; ?>
		</div></div>
		<?php endif; ?>
	</div>
	<div class="eps">
		<?php $n = 0; foreach ( $eps as $k => $e ) : ?>
			<a<?php echo $k === $first ? ' class="on"' : ''; ?> data-ep="<?php echo (int) $k; ?>" href="<?php echo esc_url( gf_url( $e['url'] ) ); ?>">
				<span class="bars" aria-hidden="true"><?php for ( $i = 0; $i < 24; $i++, $n++ ) { echo '<i style="--h:' . round( 14 + 86 * abs( sin( $n * .41 ) * cos( $n * .173 + 1 ) ) ) . '%;--d:' . ( $n * 37 % 90 ) / 100 . 's"></i>'; } ?></span>
				<?php echo $e['yt'] ? '<span class="pic">' . gf_yt_pic( $e['yt'], '(max-width: 980px) 78vw, 1px' ) . '</span>' : ''; // phpcs:ignore ?>
				<h3><?php echo esc_html( $e['label'] ); ?></h3><span class="more"><?php echo esc_html( gf( 'pod_more', $pid ) ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
	<div class="vids four"><?php foreach ( gf_rows( 'interviews', $pid ) as $v ) { echo '<figure>' . gf_video( $v['video'], $v['image'], $v['title'], 'wide16' ) . '<figcaption>' . esc_html( $v['title'] ) . '</figcaption></figure>'; } // phpcs:ignore ?></div>
</div></section>
