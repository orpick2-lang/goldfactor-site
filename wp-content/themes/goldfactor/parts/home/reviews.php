<?php
defined( 'ABSPATH' ) || exit;
$pid  = $args['id'];
$rows = gf_rows( 'reviews', $pid );
if ( ! $rows ) {
	return;
}
$star  = gf_icon( 'star' );
$score = gf( 'rev_score', $pid );
$count = gf( 'rev_count', $pid );
?>
<section class="h-rev" aria-label="ביקורות בגוגל">
	<div class="in"><div class="head">
		<?php if ( $score ) : ?><p class="score"><b dir="ltr"><?php echo esc_html( $score ); ?></b><span><span class="stars" aria-hidden="true"><?php echo str_repeat( $star, 5 ); // phpcs:ignore ?></span><?php
			$t = $count ? $count . ' ביקורות בגוגל' : 'ביקורות בגוגל';
			echo gf( 'rev_url', $pid ) ? '<a href="' . esc_url( gf( 'rev_url', $pid ) ) . '" target="_blank" rel="noopener">' . esc_html( $t ) . '</a>' : esc_html( $t );
		?></span></p><?php endif; ?>
		<div class="step"><button type="button" data-rail="-1" aria-controls="rev-rail" aria-label="הביקורות הקודמות"><?php echo gf_icon( 'next' ); // phpcs:ignore ?></button><button type="button" data-rail="1" aria-controls="rev-rail" aria-label="הביקורות הבאות"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></button><i class="prog" aria-hidden="true"></i></div>
	</div>
	<div class="rail" id="rev-rail" tabindex="0" role="group" aria-label="ביקורות בגוגל">
		<?php foreach ( $rows as $r ) : $n = max( 1, min( 5, (int) $r['stars'] ) ); ?>
			<figure><svg class="q" width="44" height="34" viewBox="0 0 44 34" fill="currentColor" aria-hidden="true"><path d="M0 34V20C0 8 6 1 18 0v6c-6 1-9 5-9 10h9v18zM25 34V20C25 8 31 1 43 0v6c-6 1-9 5-9 10h9v18z"/></svg>
				<span class="stars" role="img" aria-label="<?php echo (int) $n; ?> מתוך 5 כוכבים"><?php echo str_repeat( $star, $n ); // phpcs:ignore ?></span>
				<blockquote<?php echo mb_strlen( $r['text'] ) > 230 ? ' data-clamp' : ''; ?>><?php echo esc_html( $r['text'] ); ?></blockquote>
				<figcaption><i aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $r['name'], 0, 1 ) ) ); ?></i><span><strong><?php echo esc_html( $r['name'] ); ?></strong>Google</span></figcaption>
			</figure>
		<?php endforeach; ?>
	</div></div>
</section>
