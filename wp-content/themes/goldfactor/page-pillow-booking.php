<?php
/**
 * Pillow Booking: the matching questionnaire, on a page of its own.
 * The questions are in assets/js/pillow.js. The answers go to the existing Pillow system (field "pillow_engine"),
 * which keeps choosing the homes and sending the WhatsApp message exactly as before.
 */
defined( 'ABSPATH' ) || exit;
$phone = gf( 'phone' );
$help  = function ( $c ) use ( $phone ) { // A person to talk to, at every step.
	return '<a class="p-help ' . $c . '" href="' . esc_url( gf_tel( $phone ) ) . ( 'top' === $c ? '" aria-label="' . esc_attr( $phone ) : '' ) . '"><span><strong>מריה כץ</strong><small>עובדת סוציאלית ומומחית לדיור בגיל המבוגר</small><b>' . gf_icon( 'phone' ) . '<i dir="ltr">' . esc_html( $phone ) . '</i></b></span></a>';
};
?>
<!doctype html>
<html lang="he-IL" dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#2A0C09">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'pillow start' ); ?>>
<?php wp_body_open(); ?>
<header class="p-top">
	<a class="p-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( GF_URI . '/assets/img/logo-light.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="112" height="75"></a>
	<p class="p-name" dir="ltr"><strong>Pillow</strong><span>Realize Your Active Aging</span></p>
	<div class="p-side"><?php echo $help( 'top' ); // phpcs:ignore ?><button type="button" id="p-again" class="p-new" data-again hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 1 0 2.600-5.900L4 8.500M4 3.500v5h5"/></svg>התחל מחדש</button></div>
</header>
<main id="main" class="p-main" data-engine="<?php echo esc_attr( gf( 'pillow_engine' ) ); ?>">
	<aside class="p-aside">
		<img class="p-rose" src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500">
		<div class="p-intro">
			<h1><?php echo esc_html( gf( 'pillow_h1' ) ); ?></h1>
			<h2><?php echo esc_html( gf( 'pillow_h2' ) ); ?></h2>
			<?php echo $help( 'big' ); // phpcs:ignore ?>
		</div>
		<div class="p-way" hidden>
			<div class="p-count"><?php echo gf_pillow_mark(); // phpcs:ignore ?><p><b id="p-at">1</b><span>מתוך <i id="p-all">20</i></span></p></div>
			<div class="p-wh"><h2 id="p-wt">הבחירות שלך</h2><button type="button" class="p-x" aria-label="סגירה"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 4l16 16M20 4 4 20"/></svg></button></div>
			<ol id="p-list"></ol>
			<?php echo $help( 'low' ); // phpcs:ignore ?>
			<button type="button" class="p-re p-new" data-again><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 1 0 2.600-5.900L4 8.500M4 3.500v5h5"/></svg>התחל מחדש</button>
		</div>
	</aside>
	<section class="p-stage" aria-live="polite"><div class="p-bar" hidden><p><b id="p-at2">1</b> מתוך <span id="p-all2">20</span></p><button type="button" id="p-mine" aria-expanded="false">הבחירות שלך<svg width="12" height="8" viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.500 6.500 6 2l4.500 4.500"/></svg></button><div class="p-line" aria-hidden="true"><i></i></div></div><div id="p-q"><noscript><a class="btn btn-main" href="<?php echo esc_url( home_url( '/pillow/' ) ); ?>">Pillow Booking</a></noscript></div><p class="p-tail"><?php echo esc_html( gf( 'pillow_h2' ) ); ?></p></section>
	<div class="p-veil" hidden></div>
</main>
<dialog class="p-ask" id="p-ask"><p>האם לחזור להתחלה?</p><div><button class="btn btn-main" value="yes">כן</button><button class="btn btn-line" value="no">לא</button></div></dialog>
<?php wp_footer(); ?>
</body>
</html>
