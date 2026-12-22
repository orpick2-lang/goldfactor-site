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
			<nav class="nav" aria-label="תפריט"><ul><?php gf_menu_desktop(); ?></ul></nav>
			<div class="head-side">
				<a class="head-tel" href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></a>
				<?php echo gf_btn( gf( 'cta_label' ), gf( 'cta_url' ), 'main head-cta' ); // phpcs:ignore ?>
			</div>
			<details class="mobile">
				<summary aria-label="תפריט"><i></i><i></i></summary>
				<nav class="mobile-panel" aria-label="תפריט נייד"><?php gf_menu_mobile(); ?><?php echo gf_btn( gf( 'cta_label' ), gf( 'cta_url' ) ); // phpcs:ignore ?></nav>
			</details>
		</header>
	</div>
</div>
<main id="main">
