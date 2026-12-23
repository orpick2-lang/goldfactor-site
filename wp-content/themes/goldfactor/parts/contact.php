<?php
/** The contact page: the words, the ways to reach us, and the form. In the field "lead" the first paragraph is the text, and each one after it is a phone, a mail or an address. */
defined( 'ABSPATH' ) || exit;
$pid  = get_the_ID();
$rows = array_values( array_filter( array_map( 'trim', preg_split( '~\R\s*\R~', (string) gf( 'lead', $pid ) ) ) ) );
$text = array_shift( $rows );
$wa   = gf( 'whatsapp' ) ? add_query_arg( array( 'phone' => rawurlencode( gf( 'whatsapp' ) ), 'text' => rawurlencode( gf( 'wa_text' ) ) ), 'https://api.whatsapp.com/send' ) : '';
$ic   = function ( $d ) { return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>'; };
$ways = array();
foreach ( $rows as $r ) {
	$plain = trim( preg_replace( '~\s+~u', ' ', wp_strip_all_tags( str_replace( '<br>', ' ', $r ) ) ) );
	if ( is_email( $plain ) ) {
		$ways[2] = array( 'mailto:' . $plain, $plain, $ic( '<rect x="3" y="5.500" width="18" height="13" rx="1.500"/><path d="M3.500 6.500 12 13l8.500-6.500"/>' ), 'ltr' );
	} elseif ( preg_match( '~^[\d+*\s-]{7,}$~', $plain ) ) {
		$ways[0] = array( gf_tel( $plain ), $plain, gf_icon( 'phone' ), 'ltr' );
	} else {
		$ways[3] = array( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $plain ), $plain, $ic( '<path d="M12 21s7-6.300 7-11.500a7 7 0 0 0-14 0C5 14.700 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/>' ), '' );
	}
}
if ( $wa ) {
	$ways[1] = array( $wa, 'WhatsApp', gf_icon( 'wa' ), 'ltr' );
}
ksort( $ways );
$btn = has_shortcode( get_the_content(), 'gf_form' ) && preg_match( '~button="([^"]*)"~', html_entity_decode( get_the_content() ), $m ) ? $m[1] : gf( 'fi_btn' );
?>
<section class="ihead ct"><div class="wrap">
	<div class="ct-t">
		<?php gf_crumbs(); ?>
		<h1><?php echo wp_kses_post( gf( 'h1', $pid, get_the_title() ) ); ?></h1>
		<div class="intro rich"><?php echo gf_rich( $text ); // phpcs:ignore ?></div>
		<ul class="ways"><?php foreach ( $ways as $k => $w ) : ?><li><a href="<?php echo esc_url( $w[0], array( 'https', 'tel', 'mailto' ) ); ?>"<?php echo 1 === $k || 3 === $k ? ' target="_blank" rel="noopener"' : ''; ?>><i><?php echo $w[2]; // phpcs:ignore ?></i><span<?php echo $w[3] ? ' dir="ltr"' : ''; ?>><?php echo esc_html( $w[1] ); ?></span></a></li><?php endforeach; ?></ul>
	</div>
	<div class="ct-p"><?php echo gf_img( gf( 'head_image', $pid ), 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 980px) 80vw, 520px' ) ); // phpcs:ignore ?></div>
</div></section>
<section class="ct-f" id="form"><div class="ct-card">
	<?php gf_form_fields( 'fi', array( 'mkt' => gf( 'fi_mkt' ), 'btn' => $btn ) ); ?>
</div></section>
