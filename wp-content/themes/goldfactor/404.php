<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<section class="ihead"><span class="seal" aria-hidden="true"><?php readfile( GF_DIR . '/assets/img/hexline.svg' ); // phpcs:ignore ?></span><div class="wrap"><h1>העמוד לא נמצא</h1><p class="intro">ייתכן שהכתובת השתנתה. אפשר להמשיך מכאן:</p>
<div class="btns"><?php echo gf_btn( 'עמוד הבית', '/' ) . gf_btn( 'דירוג בתי אבות', gf( 'rating_url' ), 'ghost' ); // phpcs:ignore ?></div></div></section>
<?php get_footer();
