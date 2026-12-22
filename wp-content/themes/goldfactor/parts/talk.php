<?php
/** Side button and contact pop-up, on every page. Without JavaScript the button leads to the contact page. */
defined( 'ABSPATH' ) || exit;
$phone = gf( 'phone' );
$wa    = isset( $args['wa'] ) ? $args['wa'] : '';
$a     = array( 'mkt' => gf( 'fi_mkt' ), 'btn' => gf( 'fi_btn' ) );
$label = gf( 'talk_label', null, gf( 'bar_label' ) );
?>
<a class="side-tab" href="<?php echo esc_url( gf_url( gf( 'talk_url', null, '/צור-קשר/' ) ) ); ?>" data-talk aria-haspopup="dialog"><svg width="22" height="24" viewBox="0 0 44 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round" aria-hidden="true"><path d="M22 2l19 11v22L22 46 3 35V13z"/><path d="M14 20h16M14 27h10" stroke-linecap="round"/></svg><span><?php echo esc_html( $label ); ?></span></a>
<dialog class="talk" id="talk" aria-labelledby="talk-t">
	<div class="talk-in">
		<div class="talk-side"><img src="<?php echo esc_url( GF_URI . '/assets/img/rosette.svg' ); ?>" alt="" width="500" height="500" loading="lazy">
			<svg class="talk-hex" viewBox="-260 -260 520 520" fill="none" aria-hidden="true"><path pathLength="1" d="M0-240 208-120V120L0 240-208 120V-120Z"/><path pathLength="1" class="g" d="M108-66 0-126-112-62V62L0 126 106 66 0 3"/></svg>
			<div class="talk-tx">
				<h2 id="talk-t"><?php echo esc_html( gf( 'talk_title' ) ); ?></h2>
				<p><?php echo esc_html( gf( 'talk_text' ) ); ?></p>
				<div class="talk-now">
					<a href="<?php echo esc_url( gf_tel( $phone ) ); ?>"><?php echo gf_icon( 'phone' ); // phpcs:ignore ?><span dir="ltr"><?php echo esc_html( $phone ); ?></span></a>
					<?php if ( $wa ) : ?><a href="<?php echo esc_url( $wa ); ?>"><?php echo gf_icon( 'wa' ); // phpcs:ignore ?><span>WhatsApp</span></a><?php endif; ?>
				</div>
			</div>
		</div>
		<div class="talk-form">
			<?php gf_form_fields( 'fi', $a ); ?>
			<div class="talk-ok" aria-hidden="true"><svg viewBox="0 0 88 96" fill="none"><path pathLength="1" d="M44 3l40 23v44L44 93 4 70V26z" stroke="#C4A062" stroke-width="2"/><path pathLength="1" d="M27 49l12 12 23-25" stroke="#76561F" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
		</div>
		<button class="talk-x" type="button" aria-label="סגירה"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" aria-hidden="true"><path d="M2 2l14 14M16 2L2 16"/></svg></button>
	</div>
</dialog>
