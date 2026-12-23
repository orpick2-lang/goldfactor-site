<?php
/** The search window. Opened from the header, with "/" or Ctrl+K. */
defined( 'ABSPATH' ) || exit;
?>
<dialog class="find" id="find" aria-label="חיפוש" data-src="<?php echo esc_url( add_query_arg( 'gf-find', '1', home_url( '/' ) ) ); ?>">
	<div class="f-top"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" aria-hidden="true"><circle cx="10.500" cy="10.500" r="7"/><path d="M16 16l5.500 5.500"/></svg>
		<input type="search" id="f-in" autocomplete="off" spellcheck="false" enterkeyhint="search" placeholder="שם של בית אבות, עיר או נושא" aria-label="חיפוש באתר" role="combobox" aria-expanded="false" aria-controls="f-list" aria-autocomplete="list">
		<button type="button" class="f-x" aria-label="סגירה"><svg width="20" height="20" viewBox="0 0 20 20" stroke="currentColor" stroke-width="1.800" stroke-linecap="round" aria-hidden="true"><path d="M3 3l14 14M17 3L3 17"/></svg></button></div>
	<div class="f-body">
		<div class="f-start"><?php foreach ( array( 'care' => 'care_q', 'areas' => 'area_q' ) as $c => $q ) : ?><p><?php echo esc_html( gf( $q ) ); ?></p><div class="f-chips"><?php foreach ( gf_choices( $c ) as $x ) { printf( '<a href="%s">%s</a>', esc_url( home_url( "/seniorliving/{$x['slug']}/" ) ), esc_html( $x['label'] ) ); } ?></div><?php endforeach; ?></div>
		<ul id="f-list" role="listbox" aria-label="תוצאות" hidden></ul>
		<p class="f-none" hidden>לא מצאנו תוצאה מתאימה. אפשר לשאול אותנו: <a href="<?php echo esc_url( gf_tel( gf( 'phone' ) ) ); ?>" dir="ltr"><?php echo esc_html( gf( 'phone' ) ); ?></a></p>
		<p class="sr" aria-live="polite" id="f-say"></p>
	</div>
</dialog>
