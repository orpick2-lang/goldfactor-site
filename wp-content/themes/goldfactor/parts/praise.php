<?php
/** Families' recommendations. The page is edited as ordinary blocks (videos, quotes, a form); this file arranges them. */
defined( 'ABSPATH' ) || exit;
$pid   = get_the_ID();
$films = $all = $btns = array();
$form  = '';
$walk  = function ( $bs ) use ( &$walk, &$films, &$all, &$btns, &$form ) {
	foreach ( $bs as $b ) {
		if ( 'core/quote' === $b['blockName'] ) {
			$r = array( 'text' => '', 'pic' => '', 'date' => '', 'name' => '', 'y' => '', 'len' => 0 );
			foreach ( $b['innerBlocks'] as $i ) {
				$t = trim( wp_strip_all_tags( $i['innerHTML'] ) );
				if ( 'core/image' === $i['blockName'] ) {
					$r['pic'] = preg_match( '~<img[^>]+>~', $i['innerHTML'], $m ) ? $m[0] : '';
				} elseif ( preg_match( '~^\d{1,2}[./]\d{1,2}[./]\d{2,4}$~', $t ) ) {
					$r['date'] = $t;
				} elseif ( $t && false === strpos( $t, '★' ) ) {
					$r['text'] .= trim( $i['innerHTML'] );
					$r['len']  += mb_strlen( $t );
				}
			}
			if ( preg_match( '~<cite>(.*?)</cite>~s', implode( '', array_filter( $b['innerContent'] ) ), $m ) ) {
				$r['name'] = trim( wp_strip_all_tags( $m[1] ) );
				if ( preg_match( '~^(.*?),\s*([\d./]+)$~u', $r['name'], $n ) ) {
					$r['name'] = $n[1];
					$r['date'] = $n[2];
				}
			}
			$r['y'] = preg_match( '~(\d{4})$~', $r['date'], $m ) ? $m[1] : '';
			if ( $r['len'] || $r['pic'] ) {
				$all[] = $r;
			}
		} elseif ( 'core/embed' === $b['blockName'] ) {
			$films[] = $b['attrs']['url'];
		} elseif ( 'core/button' === $b['blockName'] ) {
			$btns[] = $b['innerHTML'];
		} elseif ( 'core/shortcode' === $b['blockName'] ) {
			$form .= do_shortcode( trim( $b['innerHTML'] ) );
		} else {
			$walk( $b['innerBlocks'] );
		}
	}
};
$walk( parse_blocks( get_the_content() ) );

// Short ones, with a name, are read out in large type at the top.
$big = array();
foreach ( $all as $k => $r ) {
	if ( count( $big ) < 7 && $r['name'] && ! $r['pic'] && $r['len'] > 60 && $r['len'] < 175 ) {
		$big[] = $r;
		unset( $all[ $k ] );
	}
}
$years = array_values( array_unique( array_filter( wp_list_pluck( $all, 'y' ) ) ) );
rsort( $years );
$thumbs = array();
foreach ( gf_rows( 'fam_videos', (int) get_option( 'page_on_front' ) ) as $v ) {
	$thumbs[ gf_yt_id( $v['video'] ) ] = $v;
}
$stars = '<span class="pr-st" role="img" aria-label="5 מתוך 5 כוכבים">' . str_repeat( gf_icon( 'star' ), 5 ) . '</span>';
$face  = function ( $r ) {
	$l = mb_substr( trim( $r['name'] ), 0, 1 );
	return $l ? '<i class="pr-i" aria-hidden="true">' . esc_html( mb_strtoupper( $l ) ) . '</i>' : '';
};
$lead  = preg_replace( '~(\d{1,3},\d{3})~', '<b class="pr-n" dir="ltr">$1</b>', gf_rich( gf( 'lead', $pid ) ), 1 );
?>
<section class="ihead pr-head"><img class="pr-rose" src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500"><div class="wrap">
	<div class="h-tx"><?php gf_crumbs(); ?>
		<h1><?php echo wp_kses_post( gf( 'h1', $pid, get_the_title() ) ); ?></h1>
		<div class="intro rich"><?php echo $lead; // phpcs:ignore ?></div>
		<div class="btns"><?php foreach ( gf_rows( 'head_btns', $pid ) as $b ) { echo gf_btn( $b['label'], $b['url'] ); } // phpcs:ignore
		foreach ( $btns as $b ) { echo preg_match( '~href="([^"]*)"[^>]*>(.*?)</a>~s', $b, $m ) ? gf_btn( wp_strip_all_tags( $m[2] ), html_entity_decode( $m[1] ), 'ghost' ) : ''; } // phpcs:ignore ?></div>
	</div>
	<div class="pr-films"><?php foreach ( array_slice( $films, 0, 3 ) as $u ) { $v = isset( $thumbs[ gf_yt_id( $u ) ] ) ? $thumbs[ gf_yt_id( $u ) ] : array(); echo gf_video( $u, isset( $v['image'] ) ? $v['image'] : 0, isset( $v['title'] ) ? $v['title'] : get_the_title() ); } // phpcs:ignore ?></div>
</div></section>
<?php if ( $big ) : ?>
<section class="pr-big" aria-roledescription="carousel" aria-label="משפחות ממליצות"><div class="wrap">
	<svg class="pr-q" viewBox="0 0 60 44" width="60" height="44" aria-hidden="true"><path d="M26 0C10 4 0 16 0 30c0 9 5 14 12 14 6 0 11-4 11-11S18 22 12 22c1-8 6-14 16-17zM58 0C42 4 32 16 32 30c0 9 5 14 12 14 6 0 11-4 11-11s-5-11-11-11c1-8 6-14 16-17z" fill="currentColor"/></svg>
	<div class="pr-list" id="pr-list"><?php foreach ( $big as $i => $r ) : ?>
		<figure<?php echo $i ? '' : ' class="on"'; ?>><blockquote><?php echo wp_kses_post( $r['text'] ); ?></blockquote><figcaption><?php echo $face( $r ); // phpcs:ignore ?><span><strong dir="auto"><?php echo esc_html( $r['name'] ); ?></strong><time><?php echo esc_html( $r['date'] ); ?></time></span><?php echo $stars; // phpcs:ignore ?></figcaption></figure>
	<?php endforeach; ?></div>
	<div class="pr-nav"><button type="button" data-go="-1" aria-controls="pr-list" aria-label="הקודם"><?php echo gf_icon( 'next' ); // phpcs:ignore ?></button><?php foreach ( $big as $i => $r ) { printf( '<button class="dot%s" type="button" data-at="%d" aria-label="%s"></button>', $i ? '' : ' on', (int) $i, esc_attr( $r['name'] ) ); } ?><button type="button" data-go="1" aria-controls="pr-list" aria-label="הבא"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></button></div>
</div></section>
<?php endif; ?>
<section class="sec mist pr-wall"><div class="wrap">
	<div class="pr-pick" role="group" aria-label="סינון"><button type="button" data-f="" aria-pressed="true">הכול</button><button type="button" data-f="pic" aria-pressed="false">עם תמונה</button><?php foreach ( $years as $y ) { printf( '<button type="button" data-f="%1$s" aria-pressed="false">%1$s</button>', esc_attr( $y ) ); } ?></div>
	<div class="pr-cards"><?php $k = 0; foreach ( $all as $r ) : $k++; ?>
		<article class="pr-c<?php echo $r['len'] > 420 ? ' long' : ''; echo ! $r['len'] ? ' only' : ''; ?>" data-y="<?php echo esc_attr( $r['y'] ); ?>"<?php echo $r['pic'] ? ' data-pic-in' : ''; ?>>
			<?php if ( $r['name'] ) : ?><header><?php echo $face( $r ); // phpcs:ignore ?><span><h3 dir="auto"><?php echo esc_html( $r['name'] ); ?></h3><time><?php echo esc_html( $r['date'] ); ?></time></span></header><?php endif; ?>
			<?php echo $stars; // phpcs:ignore ?>
			<?php if ( $r['len'] ) : ?><blockquote><?php echo wp_kses_post( $r['text'] ); ?></blockquote><?php endif; ?>
			<?php echo $r['pic'] ? wp_filter_content_tags( $r['pic'] ) : ''; // phpcs:ignore ?>
		</article>
	<?php endforeach; ?></div>
	<button class="btn btn-line pr-more" type="button" hidden>להצגת ביקורות נוספות</button>
</div></section>
<?php
echo $form; // phpcs:ignore
