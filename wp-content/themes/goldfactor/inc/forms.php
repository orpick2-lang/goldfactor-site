<?php
/** Lead form: every lead is saved first, then mailed, so a mail failure never loses one. */
defined( 'ABSPATH' ) || exit;

function gf_phone_text( $text ) {
	$p    = gf( 'phone' );
	$link = '<a href="' . esc_url( gf_tel( $p ) ) . '"><span dir="ltr">' . esc_html( preg_replace( '/[^0-9+]/', '', $p ) ) . '</span></a>';
	return preg_replace( '~\{phone\}|0549919944|054-9919944~', $link, esc_html( $text ) );
}

function gf_form( $set, $args = array() ) {
	static $n = 0;
	$n++;
	$a = wp_parse_args( $args, array( 'id' => 'form', 'title' => gf( "{$set}_title" ), 'class' => '', 'image' => 0, 'mkt' => gf( "{$set}_mkt" ), 'lead' => gf( "{$set}_lead" ), 'btn' => gf( "{$set}_btn" ) ) );
	$i = "f$n";
	$req = 'fi' === $set ? ' *' : '';
	$sent = isset( $_GET['gf_sent'] ) ? sanitize_key( $_GET['gf_sent'] ) : ''; // phpcs:ignore
	?>
<section class="lead <?php echo esc_attr( $a['class'] ); ?>" id="<?php echo esc_attr( $a['id'] ); ?>">
	<?php echo $a['image'] ? '<div class="lead-pic"' . gf_depth( $a['image'] ) . ' data-dolly=".22">' . gf_img( $a['image'], 'full', array( 'alt' => '', 'sizes' => '(max-width: 980px) 400px, 1300px' ) ) . '</div>' : ''; // phpcs:ignore ?>
	<div class="wrap cols">
		<div class="lead-head">
			<h2><?php echo esc_html( $a['title'] ); ?></h2>
			<p><?php echo gf_phone_text( $a['lead'] ); // phpcs:ignore ?></p>
		</div>
		<form class="lead-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="gf_lead">
			<input type="hidden" name="page" value="<?php echo esc_attr( home_url( add_query_arg( array() ) ) ); ?>">
			<p class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<div class="lead-row">
				<p><label for="<?php echo $i; ?>n">שם<?php echo $req; ?></label><input id="<?php echo $i; ?>n" placeholder=" " name="name" type="text" autocomplete="name" required maxlength="80"></p>
				<p><label for="<?php echo $i; ?>t">טלפון<?php echo 'fi' === $set ? ' *' : ':'; ?></label><input id="<?php echo $i; ?>t" placeholder=" " name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20" pattern="[0-9+*#()\s\-]{7,20}"></p>
				<p><label for="<?php echo $i; ?>m"><?php echo 'fi' === $set ? 'מייל' : 'אימייל'; ?></label><input id="<?php echo $i; ?>m" placeholder=" " name="email" type="email" autocomplete="email" maxlength="120"></p>
			</div>
			<label class="chk"><input type="checkbox" name="privacy" value="1" required><span>קראתי ואני מאשר את <a href="<?php echo esc_url( gf_url( gf( 'privacy_url' ) ) ); ?>">מדיניות הפרטיות</a> של האתר</span></label>
			<label class="chk"><input type="checkbox" name="marketing" value="1"><span><?php echo esc_html( $a['mkt'] ); ?></span></label>
			<button class="btn btn-main" type="submit"><?php echo esc_html( $a['btn'] ); ?></button>
			<p class="lead-msg" role="status"><?php
			if ( '1' === $sent ) {
				echo esc_html( gf( 'f_ok' ) );
			} elseif ( '0' === $sent ) {
				echo 'הפרטים לא נשלחו. בדקו את השם והטלפון ואשרו את מדיניות הפרטיות.';
			}
			?></p>
		</form>
	</div>
</section>
	<?php
}

/** @return true|WP_Error */
function gf_save_lead( $in ) {
	if ( ! empty( $in['website'] ) ) {
		return true; // a bot filled the hidden field
	}
	$get = function ( $k ) use ( $in ) { return isset( $in[ $k ] ) && is_string( $in[ $k ] ) ? sanitize_text_field( $in[ $k ] ) : ''; };
	$d   = array(
		'name'      => mb_substr( $get( 'name' ), 0, 80 ),
		'phone'     => mb_substr( $get( 'phone' ), 0, 20 ),
		'email'     => sanitize_email( $get( 'email' ) ),
		'marketing' => $get( 'marketing' ) ? '1' : '',
		'page'      => esc_url_raw( $get( 'page' ) ),
	);
	$digits = strlen( preg_replace( '/\D/', '', $d['phone'] ) );
	if ( '' === $d['name'] || $digits < 7 || $digits > 15 || ! $get( 'privacy' ) ) {
		return new WP_Error( 'gf_bad', 'בדקו את השם והטלפון ואשרו את מדיניות הפרטיות.', array( 'status' => 400 ) );
	}
	$key = 'gf_rl_' . md5( ( $_SERVER['REMOTE_ADDR'] ?? '' ) . wp_salt() ); // phpcs:ignore
	$hit = (int) get_transient( $key );
	if ( $hit >= 20 ) {
		return new WP_Error( 'gf_many', 'נשלחו יותר מדי פניות. נסו שוב בעוד כמה דקות או התקשרו אלינו.', array( 'status' => 429 ) );
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );

	$id = wp_insert_post( array( 'post_type' => 'gf_lead', 'post_status' => 'private', 'post_title' => $d['name'] . ' ' . $d['phone'] ), true );
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'gf_fail', 'הפרטים לא נשמרו. נסו שוב או התקשרו אלינו.', array( 'status' => 500 ) );
	}
	foreach ( $d as $k => $v ) {
		update_post_meta( $id, "lead_$k", wp_slash( $v ) );
	}
	$to = array_filter( array_map( 'sanitize_email', explode( ',', gf( 'lead_email', null, get_option( 'admin_email' ) ) ) ) );
	$ok = $to && wp_mail(
		$to,
		'פנייה חדשה מהאתר: ' . $d['name'],
		"שם: {$d['name']}\nטלפון: {$d['phone']}\nמייל: {$d['email']}\nאישור דיוור: " . ( $d['marketing'] ? 'כן' : 'לא' ) . "\nעמוד: " . urldecode( $d['page'] ),
		$d['email'] ? array( 'Reply-To: ' . $d['email'] ) : array()
	);
	update_post_meta( $id, 'lead_mailed', $ok ? '1' : '0' );
	/** Hook for a CRM or a webhook. */
	do_action( 'gf_lead_created', $id, $d );
	return true;
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'goldfactor/v1', '/lead', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true', // public form; no nonce, so cached pages keep working
		'callback'            => function ( WP_REST_Request $r ) {
			$res = gf_save_lead( $r->get_body_params() );
			return is_wp_error( $res ) ? $res : array( 'message' => gf( 'f_ok' ) );
		},
	) );
} );

/** Works without JavaScript too. */
function gf_lead_post() {
	$res  = gf_save_lead( wp_unslash( $_POST ) ); // phpcs:ignore -- public form, cleaned in gf_save_lead
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'gf_sent', is_wp_error( $res ) ? '0' : '1', $back ) . '#form' );
	exit;
}
add_action( 'admin_post_gf_lead', 'gf_lead_post' );
add_action( 'admin_post_nopriv_gf_lead', 'gf_lead_post' );

/* ---------- the "פניות" screen ---------- */
add_filter( 'manage_gf_lead_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'פנייה', 'l_phone' => 'טלפון', 'l_email' => 'מייל', 'l_mkt' => 'דיוור', 'l_page' => 'עמוד', 'l_mail' => 'נשלח במייל', 'date' => 'תאריך' );
} );
add_action( 'manage_gf_lead_posts_custom_column', function ( $c, $id ) {
	$m = function ( $k ) use ( $id ) { return (string) get_post_meta( $id, "lead_$k", true ); };
	switch ( $c ) {
		case 'l_phone': echo '<a href="' . esc_url( gf_tel( $m( 'phone' ) ) ) . '"><span dir="ltr">' . esc_html( $m( 'phone' ) ) . '</span></a>'; break;
		case 'l_email': echo esc_html( $m( 'email' ) ); break;
		case 'l_mkt': echo $m( 'marketing' ) ? 'כן' : 'לא'; break;
		case 'l_page': echo esc_html( urldecode( (string) wp_parse_url( $m( 'page' ), PHP_URL_PATH ) ) ); break;
		case 'l_mail': echo '1' === $m( 'mailed' ) ? 'כן' : '<strong>לא</strong>'; break;
	}
}, 10, 2 );
