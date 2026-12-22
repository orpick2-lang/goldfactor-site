<?php
/**
 * Pillow Booking: the matching questionnaire, on a page of its own.
 * The questions are in assets/js/pillow.js. The answers go to the existing Pillow system (field "pillow_engine"),
 * which keeps choosing the homes and sending the WhatsApp message exactly as before.
 */
defined( 'ABSPATH' ) || exit;
$phone = gf( 'phone' );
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
	<div class="p-side"><a href="<?php echo esc_url( gf_tel( $phone ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( $phone ); ?></span></a><button type="button" id="p-again" hidden>התחל מחדש</button></div>
</header>
<main id="main" class="p-main" data-engine="<?php echo esc_attr( gf( 'pillow_engine' ) ); ?>">
	<aside class="p-aside">
		<img class="p-rose" src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500">
		<div class="p-intro">
			<h1><?php echo esc_html( gf( 'pillow_h1' ) ); ?></h1>
			<h2><?php echo esc_html( gf( 'pillow_h2' ) ); ?></h2>
		</div>
		<div class="p-way" hidden>
			<div class="p-count"><?php echo gf_pillow_mark(); // phpcs:ignore ?><p><b id="p-at">1</b><span>מתוך <i id="p-all">20</i></span></p></div>
			<h2>הבחירות שלך</h2>
			<ol id="p-list"></ol>
		</div>
	</aside>
	<section class="p-stage" aria-live="polite"><div class="p-line" aria-hidden="true"><i></i></div><div id="p-q"><noscript><a class="btn btn-main" href="<?php echo esc_url( home_url( '/pillow/' ) ); ?>">Pillow Booking</a></noscript></div></section>
</main>
<dialog class="p-ask" id="p-ask"><p>האם לחזור להתחלה?</p><div><button class="btn btn-main" value="yes">כן</button><button class="btn btn-line" value="no">לא</button></div></dialog>
<?php wp_footer(); ?>
</body>
</html>
