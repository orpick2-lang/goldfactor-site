<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html lang="he-IL" dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">דילוג לתוכן</a>
<div class="site-top">
	<div class="tagline"><div class="wrap">
		<span><?php echo esc_html( gf( 'tagline' ) ); ?></span>
		<a href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>"><span dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></span></a>
	</div></div>
	<header class="site-head">
		<div class="wrap head-in">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( GF_URI . '/assets/img/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="92" height="62"></a>
			<nav class="nav" aria-label="תפריט"><ul><?php gf_menu_desktop(); ?></ul></nav>
			<?php echo gf_btn( gf( 'cta_label' ), gf( 'cta_url' ), 'main head-cta' ); // phpcs:ignore ?>
			<details class="mobile">
				<summary aria-label="תפריט"><?php echo gf_icon( 'menu' ); // phpcs:ignore ?></summary>
				<nav class="mobile-panel" aria-label="תפריט נייד"><?php gf_menu_mobile(); ?><?php echo gf_btn( gf( 'cta_label' ), gf( 'cta_url' ) ); // phpcs:ignore ?></nav>
			</details>
		</div>
	</header>
</div>
<main id="main">
