<?php
/** One page or article: dark head, table of contents built from the headings, clean reading column. */
defined( 'ABSPATH' ) || exit;
$pid  = get_the_ID();
$is_post = 'post' === get_post_type();
$raw  = apply_filters( 'the_content', get_the_content() );
$toc  = array();
$body = preg_replace_callback( '~<section class="lead\b.*?</section>|<h2([^>]*)>(.*?)</h2>~is', function ( $m ) use ( &$toc ) {
	if ( ! isset( $m[2] ) ) {
		return $m[0]; // a form: its title is not a chapter
	}
	$t = trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $t ) {
		return '';
	}
	if ( false !== strpos( $m[1], 'gx-long' ) ) {
		return $m[0];
	}
	$id    = preg_match( '~\sid=["\']([^"\']+)~', $m[1], $x ) ? $x[1] : 'p-' . ( count( $toc ) + 1 );
	$toc[] = array( $id, $t );
	return '<h2' . ( empty( $x ) ? ' id="' . esc_attr( $id ) . '"' : '' ) . $m[1] . '>' . $m[2] . '</h2>';
}, $raw );
get_template_part( 'parts/page-head', null, array(
	'h1'    => gf( 'h1', $pid, esc_html( get_the_title() ) ),
	'tag'   => false !== stripos( $body, '<h1' ) ? 'p' : 'h1',
	'sub'   => gf( 'sub', $pid ),
	'lead'  => gf( 'lead', $pid ),
	'btns'  => gf_rows( 'head_btns', $pid ),
	'author' => gf( 'author', $pid ),
	'face'  => gf( 'author_image', $pid ),
	'image' => gf( 'head_image', $pid ) ? gf( 'head_image', $pid ) : ( gf( 'author', $pid ) ? 0 : gf_pic_id( $pid ) ),
	'icon'  => gf_topic_of( $pid ),
	'when'  => $is_post,
) );
?>
<section class="read sheet<?php echo count( $toc ) > 2 ? ' has-toc' : ''; ?>"><div class="wrap">
	<?php if ( count( $toc ) > 2 ) : ?><nav class="toc" aria-label="תוכן עניינים"><details open data-mobile-closed><summary>תוכן עניינים<?php echo gf_icon( 'chev' ); // phpcs:ignore ?></summary><ol><?php foreach ( $toc as $t ) { printf( '<li><a href="#%s">%s</a></li>', esc_attr( $t[0] ), esc_html( $t[1] ) ); } ?></ol></details></nav><?php endif; ?>
	<div class="prose"><?php echo $body; // phpcs:ignore ?><?php wp_link_pages(); ?></div>
</div></section>
<?php
if ( ! get_post_meta( $pid, 'gf_no_form', true ) && false === strpos( $body, 'lead-form' ) ) {
	gf_form( 'fi', array( 'id' => 'form', 'class' => 'mist' ) );
}
