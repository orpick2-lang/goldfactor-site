<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html lang="he-IL" dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#14161B">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">דילוג לתוכן</a>
<div class="site-top">
	<div class="bar-in">
		<div class="tagline"><div><span><?php echo esc_html( gf( 'tagline' ) ); ?></span></div></div>
		<header class="site-head">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( GF_URI . '/assets/img/logo-light.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="112" height="75"></a>
			<nav class="nav" aria-label="תפריט"><ul class="nav-l"><?php gf_menu_desktop(); ?></ul></nav>
			<div class="head-side">
				<button type="button" class="head-find" data-find aria-label="חיפוש"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" aria-hidden="true"><circle cx="10.500" cy="10.500" r="7"/><path d="M16 16l5.500 5.500"/></svg></button>
				<a class="head-tel" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></a>
				<?php echo gf_btn( gf( 'cta_label' ), gf( 'cta_url' ), 'main head-cta' ); // phpcs:ignore ?>
			</div>
			<button type="button" class="head-find on-phone" data-find aria-label="חיפוש"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" aria-hidden="true"><circle cx="10.500" cy="10.500" r="7"/><path d="M16 16l5.500 5.500"/></svg></button>
			<details class="mobile">
				<summary aria-label="תפריט"><i></i><i></i></summary>
				<nav class="mobile-panel" aria-label="תפריט נייד"><button type="button" class="m-find" data-find><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" aria-hidden="true"><circle cx="10.500" cy="10.500" r="7"/><path d="M16 16l5.500 5.500"/></svg>שם של בית אבות, עיר או נושא</button><?php gf_menu_mobile(); ?><div class="m-foot"><?php echo gf_btn( gf( 'cta_label' ), gf( 'cta_url' ) ); // phpcs:ignore ?><a class="btn btn-ghost" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></a></div></nav>
			</details>
		</header>
	</div>
</div>
<main id="main">
