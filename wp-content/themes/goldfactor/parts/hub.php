<?php
/** The knowledge centre: newest article large, topics to choose from, the ones with a picture as cards and the rest as short lines. $args: posts */
defined( 'ABSPATH' ) || exit;
$groups = array(
	'pick'   => array( 'בחירת בית אבות', '' ),
	'rights' => array( 'זכויות ומימון', '(?<!תפ)קוד|מחיר|עלויות|קצבת|זכאות|נכס|אפוטרופס|מכרז|סל שירותים|פיקוח|רווחה|ממשלתי' ),
	'family' => array( 'משפחה והחלטות', 'הורה|הורים|אמא|משפח|בגידה|דילמ|קונפליקט' ),
	'move'   => array( 'מעבר והסתגלות', 'הסתגלות|נחיתה|יום הקבלה|ניסיון|פרידה|קבלת דייר|היערכות|הערכות|סיפור כיסוי|שינוי סביבת|הגיע הזמן' ),
	'mind'   => array( 'דמנציה', 'דמנצ|תשוש' ),
	'life'   => array( 'החיים בבית האבות', 'מתנות|ביקור|האוכל|לעשן|שעמום|פרטית|נפילות|פצעי|טכנולוגיה|חווית לקוח' ),
);
$pics  = array();
$lines = array();
$count = array_fill_keys( array_keys( $groups ), 0 );
foreach ( $args['posts'] as $p ) {
	$in = array();
	foreach ( $groups as $k => $g ) {
		if ( $g[1] && preg_match( '~' . $g[1] . '~u', $p->post_title ) ) {
			$in[] = $k;
		}
	}
	$in = $in ? $in : array( 'pick' );
	foreach ( $in as $k ) {
		$count[ $k ]++;
	}
	$x = array( $p->ID, get_the_title( $p ), implode( ' ', $in ) );
	if ( gf_pic_id( $p->ID ) ) {
		$pics[] = $x;
	} else {
		$lines[] = $x;
	}
}
?>
<div class="hub all" data-hub>
	<div class="hub-bar">
		<label class="hub-s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/></svg><input type="search" placeholder="חיפוש במאמרים" aria-label="חיפוש במאמרים"></label>
		<div class="hub-t" role="group" aria-label="נושאים"><button type="button" data-t="" aria-pressed="true">הכול <i><?php echo count( $args['posts'] ); ?></i></button><?php foreach ( $groups as $k => $g ) : if ( $count[ $k ] ) : ?><button type="button" data-t="<?php echo esc_attr( $k ); ?>" aria-pressed="false"><?php echo esc_html( $g[0] ); ?> <i><?php echo (int) $count[ $k ]; ?></i></button><?php endif; endforeach; ?></div>
	</div>
	<div class="hub-p">
	<?php foreach ( $pics as $n => $x ) : ?>
		<article data-g="<?php echo esc_attr( $x[2] ); ?>"><a href="<?php echo esc_url( get_permalink( $x[0] ) ); ?>"><span class="ph"><?php echo get_the_post_thumbnail( $x[0], $n ? 'medium_large' : 'large', array( 'alt' => '', 'loading' => $n < 3 ? 'eager' : 'lazy', 'sizes' => $n ? '(max-width: 760px) 92vw, 420px' : '(max-width: 760px) 92vw, 860px' ) ); // phpcs:ignore ?></span><h2><?php echo esc_html( $x[1] ); ?></h2><span class="ar" aria-hidden="true"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></span></a></article>
	<?php endforeach; ?>
	</div>
	<div class="hub-l">
	<?php foreach ( $lines as $x ) : ?>
		<article data-g="<?php echo esc_attr( $x[2] ); ?>"><a href="<?php echo esc_url( get_permalink( $x[0] ) ); ?>"><i class="hx mi-<?php echo sanitize_html_class( gf_topic_of( $x[0] ) ); ?>" aria-hidden="true"></i><h2><?php echo esc_html( $x[1] ); ?></h2><span class="ar" aria-hidden="true"><?php echo gf_icon( 'prev' ); // phpcs:ignore ?></span></a></article>
	<?php endforeach; ?>
	</div>
	<p class="hub-0" role="status" hidden>לא נמצאו מאמרים</p>
	<div class="hub-m" hidden><button type="button" class="btn btn-gold">עוד מאמרים</button></div>
</div>
