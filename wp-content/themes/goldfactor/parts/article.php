<?php
/** One page or article: dark head, table of contents built from the headings, clean reading column. */
defined( 'ABSPATH' ) || exit;
$pid  = get_the_ID();
$is_post = 'post' === get_post_type();
$raw  = apply_filters( 'the_content', get_the_content() );
$toc  = array();
$body = preg_replace_callback( '~<h2([^>]*)>(.*?)</h2>~is', function ( $m ) use ( &$toc ) {
	$t = trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $t ) {
		return '';
	}
	$id    = preg_match( '~\sid=["\']([^"\']+)~', $m[1], $x ) ? $x[1] : 'p-' . ( count( $toc ) + 1 );
	$toc[] = array( $id, $t );
	return '<h2' . ( empty( $x ) ? ' id="' . esc_attr( $id ) . '"' : '' ) . $m[1] . '>' . $m[2] . '</h2>';
}, $raw );
$has = false !== stripos( $body, '<h1' );
?>
<section class="ihead<?php echo has_post_thumbnail() ? ' with-pic' : ''; ?>"><span class="seal" aria-hidden="true"><?php readfile( GF_DIR . '/assets/img/hexline.svg' ); // phpcs:ignore ?></span><div class="wrap">
	<div class="h-tx"><?php gf_crumbs(); ?>
	<?php $has ? printf( '<p class="h1">%s</p>', esc_html( get_the_title() ) ) : the_title( '<h1>', '</h1>' ); ?>
	<?php if ( $is_post ) : ?><p class="when"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p><?php endif; ?></div>
	<?php the_post_thumbnail( 'large', array( 'class' => 'h-pic', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 980px) 100vw, 560px' ) ); ?>
</div></section>
<section class="read<?php echo count( $toc ) > 2 ? ' has-toc' : ''; ?>"><div class="wrap">
	<?php if ( count( $toc ) > 2 ) : ?><nav class="toc" aria-label="תוכן עניינים"><details open data-mobile-closed><summary>תוכן עניינים<?php echo gf_icon( 'chev' ); // phpcs:ignore ?></summary><ol><?php foreach ( $toc as $t ) { printf( '<li><a href="#%s">%s</a></li>', esc_attr( $t[0] ), esc_html( $t[1] ) ); } ?></ol></details></nav><?php endif; ?>
	<div class="prose"><?php echo $body; // phpcs:ignore ?><?php wp_link_pages(); ?></div>
</div></section>
<?php
if ( ! get_post_meta( $pid, 'gf_no_form', true ) && false === strpos( $body, 'lead-form' ) ) {
	gf_form( 'fi', array( 'id' => 'form', 'class' => 'mist' ) );
}
