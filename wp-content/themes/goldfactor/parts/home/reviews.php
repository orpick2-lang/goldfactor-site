<?php
defined( 'ABSPATH' ) || exit;
$rows = gf_rows( 'reviews', $args['id'] );
if ( ! $rows ) {
	return;
}
?>
<section class="sec" aria-label="Google"><div class="wrap reviews" data-tabs>
	<div class="names" role="group" aria-label="Google">
		<?php foreach ( $rows as $i => $r ) : ?>
			<button type="button" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="rev-<?php echo (int) $i; ?>"><?php echo esc_html( $r['name'] ); ?></button>
		<?php endforeach; ?>
	</div>
	<div class="rev-list">
		<?php
		foreach ( $rows as $i => $r ) :
			$len = mb_strlen( $r['text'] );
			$n   = max( 1, min( 5, (int) $r['stars'] ) );
			?>
			<figure id="rev-<?php echo (int) $i; ?>" class="<?php echo 0 === $i ? 'on' : ''; ?> <?php echo $len > 1000 ? 'long' : ( $len > 300 ? '' : 'short' ); ?>">
				<figcaption><strong><?php echo esc_html( $r['name'] ); ?></strong><span class="stars" role="img" aria-label="Google <?php echo (int) $n; ?>/5"><?php echo str_repeat( gf_icon( 'star' ), $n ); // phpcs:ignore ?></span><span class="src">Google</span></figcaption>
				<blockquote<?php echo $len > 420 ? ' data-clamp' : ''; ?>><?php echo esc_html( $r['text'] ); ?></blockquote>
			</figure>
		<?php endforeach; ?>
		<div class="step"><button type="button" data-step="-1" aria-label="ההמלצה הקודמת"><?php echo gf_icon( 'next' ); // phpcs:ignore ?></button><button type="button" data-step="1" aria-label="ההמלצה הבאה"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></button></div>
	</div>
</div></section>
