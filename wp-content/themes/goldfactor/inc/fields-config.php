<?php
defined( 'ABSPATH' ) || exit;

/** field( type, label, extra ) */
function gf_f( $type, $label, $extra = array() ) {
	return array( 'type' => $type, 'label' => $label ) + $extra;
}

/** All edit screens. To add a field: add a line here, then print it in the matching file under parts/. */
function gf_groups() {
	static $g = null;
	if ( null !== $g ) {
		return $g;
	}
	$link = array( 'label' => gf_f( 'text', 'טקסט' ), 'url' => gf_f( 'text', 'קישור' ) );
	$vid  = array( 'title' => gf_f( 'text', 'תיאור הסרטון (לקוראי מסך)' ), 'video' => gf_f( 'text', 'קישור יוטיוב' ), 'image' => gf_f( 'image', 'תמונה' ) );
	$g    = array(
		/* ---------- home ---------- */
		'hero'     => array( 'on' => 'front', 'title' => '1. פתיח', 'fields' => array(
			'hero_big'   => gf_f( 'text', 'כותרת, שורה גדולה' ),
			'hero_rest'  => gf_f( 'textarea', 'כותרת, המשך' ),
			'hero_btn1'  => gf_f( 'text', 'כפתור ראשי' ),
			'hero_url1'  => gf_f( 'text', 'קישור' ),
			'hero_btn2'  => gf_f( 'text', 'כפתור משני' ),
			'hero_url2'  => gf_f( 'text', 'קישור' ),
			'hero_image' => gf_f( 'image', 'תמונה', array( 'help' => 'נטענת ראשונה, וגם מוצגת במקום הווידאו במובייל. מומלץ 1920x1080.' ) ),
			'hero_video' => gf_f( 'file', 'וידאו (MP4, לא חובה)', array( 'help' => 'קטע קצר ללא קול, עד כ-3MB. נטען אחרי שהעמוד מוכן, במסך מחשב בלבד.' ) ),
			'hero_image2' => gf_f( 'image', 'תמונה שנייה, מתחלפת עם הראשונה', array( 'help' => 'לא חובה. אותו גודל כמו הראשונה.' ) ),
			'hero_yt'    => gf_f( 'text', 'או: סרטון יוטיוב, קישור', array( 'help' => 'רץ ברקע בלי קול. עדיף קובץ MP4 בשדה שמעל: הוא נטען מהר יותר ובלי יוטיוב.' ) ),
			'hero_from'  => gf_f( 'number', 'משנייה' ),
			'hero_to'    => gf_f( 'number', 'עד שנייה' ),
			'hero_flip'  => gf_f( 'checkbox', 'להפוך את התמונה והווידאו מימין לשמאל' ),
		) ),
		'finder'   => array( 'on' => 'front', 'title' => '2. חיפוש בית אבות', 'fields' => array(
			'finder_hide' => gf_f( 'checkbox', 'להסתיר את האזור הזה' ),
		) ),
		'cards'    => array( 'on' => 'front', 'title' => '3. כרטיס דירוג בתי אבות (מתחת להירו)', 'fields' => array(
			'cards' => gf_f( 'repeater', '', array( 'row' => 'title', 'sub' => array( 'title' => gf_f( 'text', 'כותרת' ), 'text' => gf_f( 'textarea', 'טקסט' ), 'label' => gf_f( 'text', 'טקסט הקישור' ), 'url' => gf_f( 'text', 'קישור' ), 'mark' => gf_f( 'select', 'סמל', array( 'options' => array( '' => 'ללא', 'seal' => 'חותם גולד פקטור', 'dror' => 'מודל דרור', 'charter' => 'אמנת השירות' ) ) ) ) ) ),
		) ),
		'about'    => array( 'on' => 'front', 'title' => '4. ליווי וייעוץ', 'fields' => array(
			'about_title' => gf_f( 'text', 'כותרת' ),
			'about_text'  => gf_f( 'rich', 'טקסט' ),
			'about_mark'  => gf_f( 'text', 'משפט מודגש' ),
			'about_btn1'  => gf_f( 'text', 'כפתור ראשי' ),
			'about_url1'  => gf_f( 'text', 'קישור' ),
			'about_btn2'  => gf_f( 'text', 'כפתור משני' ),
			'about_url2'  => gf_f( 'text', 'קישור' ),
		) ),
		'questions' => array( 'on' => 'front', 'title' => '5. שאלות', 'fields' => array(
			'questions' => gf_f( 'repeater', '', array( 'row' => 'text', 'sub' => array( 'text' => gf_f( 'textarea', 'שאלה' ) ) ) ),
		) ),
		'reviews'  => array( 'on' => 'front', 'title' => '6. המלצות מגוגל', 'fields' => array(
			'rev_score' => gf_f( 'text', 'דירוג בגוגל' ),
			'rev_count' => gf_f( 'number', 'מספר הביקורות בגוגל' ),
			'rev_url'   => gf_f( 'text', 'קישור לפרופיל בגוגל' ),
			'reviews' => gf_f( 'repeater', '', array( 'row' => 'name', 'sub' => array( 'name' => gf_f( 'text', 'שם' ), 'stars' => gf_f( 'number', 'כוכבים (1 עד 5)' ), 'text' => gf_f( 'textarea', 'ההמלצה, כלשונה', array( 'rows' => 6 ) ) ) ) ),
		) ),
		'services' => array( 'on' => 'front', 'title' => '7. שירותים', 'fields' => array(
			'services_title' => gf_f( 'text', 'כותרת' ),
			'services_text'  => gf_f( 'rich', 'טקסט' ),
			'services'       => gf_f( 'repeater', 'שירותים', array( 'row' => 'title', 'sub' => array( 'title' => gf_f( 'text', 'שם' ), 'text' => gf_f( 'text', 'תיאור' ), 'url' => gf_f( 'text', 'קישור' ), 'image' => gf_f( 'image', 'תמונה' ) ) ) ),
		) ),
		'families' => array( 'on' => 'front', 'title' => '8. משפחות וסרטוני עדות', 'fields' => array(
			'fam_line1'  => gf_f( 'text', 'כותרת, שורה ראשונה' ),
			'fam_line2'  => gf_f( 'text', 'כותרת, שורה שנייה' ),
			'fam_text'   => gf_f( 'rich', 'טקסט' ),
			'fam_video'  => gf_f( 'text', 'סרטון ראשי, קישור יוטיוב' ),
			'fam_vtitle' => gf_f( 'text', 'תיאור הסרטון' ),
			'fam_vimage' => gf_f( 'image', 'תמונת הסרטון' ),
			'fam_title2' => gf_f( 'text', 'כותרת סרטוני המשפחות' ),
			'fam_videos' => gf_f( 'repeater', 'סרטוני משפחות', array( 'row' => 'title', 'sub' => $vid ) ),
		) ),
		'pillow'   => array( 'on' => 'front', 'title' => '9. יישומון PILLOW', 'fields' => array(
			'pillow_title' => gf_f( 'textarea', 'כותרת' ),
			'pillow_text'  => gf_f( 'rich', 'טקסט' ),
			'pillow_btn'   => gf_f( 'text', 'כפתור' ),
			'pillow_url'   => gf_f( 'text', 'קישור' ),
		) ),
		'podcast'  => array( 'on' => 'front', 'title' => '10. פודקאסט וראיונות', 'fields' => array(
			'pod_title'  => gf_f( 'text', 'כותרת' ),
			'pod_sub'    => gf_f( 'text', 'שורת משנה' ),
			'pod_text'   => gf_f( 'rich', 'טקסט' ),
			'pod_btn'    => gf_f( 'text', 'כפתור' ),
			'pod_url'    => gf_f( 'text', 'קישור' ),
			'pod_more'   => gf_f( 'text', 'טקסט קישור לפרק' ),
			'episodes'   => gf_f( 'repeater', 'פרקים', array( 'row' => 'label', 'sub' => $link ) ),
			'interviews' => gf_f( 'repeater', 'ראיונות', array( 'row' => 'title', 'sub' => $vid ) ),
		) ),
		'maria'    => array( 'on' => 'front', 'title' => '11. נעים להכיר', 'fields' => array(
			'maria_title' => gf_f( 'text', 'כותרת' ),
			'maria_text'  => gf_f( 'rich', 'טקסט' ),
			'maria_image' => gf_f( 'image', 'תמונה' ),
			'maria_sign'  => gf_f( 'image', 'חתימה' ),
		) ),
		/* ---------- one nursing home ---------- */
		'home'     => array( 'on' => 'nursing', 'title' => 'פרטי בית האבות', 'fields' => array(
			'short_name' => gf_f( 'text', 'שם קצר', array( 'help' => 'מופיע בכותרות המשנה. לדוגמה: בית אבות ליצ\'ק אזור' ) ),
			'badge'      => gf_f( 'select', 'חותמת', array( 'options' => array( '' => 'ללא', 'charter' => 'אמנת השירות', 'quality' => 'תו איכות', 'lux' => 'Lux care' ) ) ),
			'seal'       => gf_f( 'image', 'תו האיכות / אמנת השירות', array( 'help' => 'מופיע בכרטיס ובראש העמוד. ריק = לפי סוג החותמת.' ) ),
			'badge_text' => gf_f( 'text', 'משפט החותמת' ),
			'years'      => gf_f( 'textarea', 'דירוגים (שורה לכל דירוג)' ),
			'city_label' => gf_f( 'text', 'מיקום, כפי שמופיע בכרטיס', array( 'help' => 'לדוגמה: בית אבות באזור' ) ),
			'address'    => gf_f( 'text', 'כתובת' ),
			'near'       => gf_f( 'textarea', 'מתאים למחפשים באזור' ),
			'funding'    => gf_f( 'textarea', 'אמצעי מימון (שורה לכל אמצעי)' ),
			'suits'      => gf_f( 'textarea', 'למי זה מתאים (שורה לכל סוג)' ),
			'gallery'    => gf_f( 'gallery', 'גלריה' ),
			'rate_title' => gf_f( 'text', 'כותרת הדירוג', array( 'help' => 'ריק = "דירוג גולד פקטור" והשם הקצר.' ) ),
			'gal_title'  => gf_f( 'text', 'כותרת הגלריה', array( 'help' => 'ריק = קצת מהאווירה של הבית.' ) ),
			'rev_title'  => gf_f( 'text', 'כותרת חוות הדעת' ),
			'no_reviews' => gf_f( 'checkbox', 'להסתיר את חוות הדעת' ),
			'also'       => gf_f( 'text', 'בתי אבות נוספים', array( 'help' => 'מספרי מזהה, מופרדים בפסיק. ריק = בתים מאותו אזור.' ) ),
		) ),
		/* ---------- city / care type ---------- */
		'term'     => array( 'on' => 'term', 'title' => 'תוכן העמוד', 'fields' => array(
			'h1'    => gf_f( 'text', 'כותרת ראשית', array( 'help' => 'ריק = שם הקטגוריה.' ) ),
			'intro' => gf_f( 'textarea', 'פתיח', array( 'rows' => 5 ) ),
			'v_label' => gf_f( 'text', 'כפתור סרטון', array( 'help' => 'ריק = כמו בשאר העמודים.' ) ),
			'v_url' => gf_f( 'text', 'קישור יוטיוב' ),
			'more'  => gf_f( 'rich', 'טקסט תחתון', array( 'help' => 'ריק = שדה התיאור של הקטגוריה.' ) ),
		) ),
		/* ---------- any other page or article ---------- */
		'page'     => array( 'on' => 'page', 'title' => 'ראש העמוד', 'fields' => array(
			'h1'         => gf_f( 'text', 'כותרת ראשית', array( 'help' => 'ריק = שם העמוד.' ) ),
			'sub'        => gf_f( 'text', 'כותרת משנה' ),
			'lead'       => gf_f( 'rich', 'פתיח' ),
			'author'       => gf_f( 'text', 'כתיבת המדריך (מופיע בתיבת הכותב)' ),
			'author_image' => gf_f( 'image', 'תמונת הכותב' ),
			'head_btns'  => gf_f( 'repeater', 'כפתורים', array( 'row' => 'label', 'sub' => $link ) ),
			'head_image' => gf_f( 'image', 'תמונה', array( 'help' => 'ריק = התמונה הראשית.' ) ),
			'scene'      => gf_f( 'image', 'תמונת רקע רחבה בראש העמוד', array( 'help' => 'משתלבת בכהה. האדם בצד שמאל של התמונה.' ) ),
			'scene_m'    => gf_f( 'image', 'תמונת רקע למובייל (לגובה)' ),
			'film'       => gf_f( 'text', 'סרטון שקט בראש העמוד (קישור יוטיוב)', array( 'help' => 'מוצג החצי השמאלי של הסרטון, בלי קול ובלולאה.' ) ),
			'film_from'  => gf_f( 'text', 'סרטון: התחלה (שניות)' ),
			'film_to'    => gf_f( 'text', 'סרטון: סוף (שניות)' ),
			'film_img'   => gf_f( 'image', 'סרטון: תמונת פתיחה', array( 'help' => 'מופיעה עד שהסרטון נטען.' ) ),
			'skin'       => gf_f( 'select', 'עיצוב מיוחד', array( 'options' => array( '' => 'רגיל', 'bio' => 'עמוד אישי (מריה כץ)' ) ) ),
			'icon'       => gf_f( 'select', 'סמל, כשאין תמונה', array( 'options' => array( '' => 'אוטומטי, לפי שם העמוד', 'house' => 'בית', 'guide' => 'מדריך', 'scales' => 'השוואה', 'coins' => 'מימון ומחירים', 'paper' => 'מסמכים', 'medical' => 'רפואה', 'mind' => 'דמנציה', 'people' => 'משפחה', 'shield' => 'הגנה', 'gem' => 'פרימיום', 'city' => 'דיור מוגן', 'talk' => 'שיחה', 'move' => 'מעבר', 'pin' => 'ביקור', 'month' => 'לוח זמנים', 'screen' => 'טכנולוגיה', 'heart' => 'לב', 'cup' => 'אוכל', 'bell' => 'שירות' ) ) ),
			'layout'     => gf_f( 'select', 'מבנה', array( 'options' => array( 'read' => 'מאמר, עם תוכן עניינים', 'flow' => 'עמוד שירות, אזורים ברוחב מלא', 'praise' => 'עמוד המלצות', 'contact' => 'צור קשר' ) ) ),
			'no_form'    => gf_f( 'checkbox', 'בלי טופס בסוף העמוד' ),
		) ),
		/* ---------- rating page template ---------- */
		'rating'   => array( 'on' => 'rating', 'title' => 'עמוד הדירוג', 'fields' => array(
			'h1'    => gf_f( 'text', 'כותרת ראשית', array( 'help' => 'ריק = שם העמוד.' ) ),
			'intro' => gf_f( 'textarea', 'פתיח', array( 'rows' => 4 ) ),
			'more'  => gf_f( 'rich', 'טקסט תחתון' ),
		) ),
		/* ---------- site options ---------- */
		'o_contact' => array( 'on' => 'options', 'title' => 'פרטי קשר וכותרת האתר', 'fields' => array(
			'phone'       => gf_f( 'text', 'טלפון' ),
			'whatsapp'    => gf_f( 'text', 'WhatsApp, מספר בינלאומי בלי פלוס' ),
			'wa_text'     => gf_f( 'text', 'הודעת פתיחה ב-WhatsApp' ),
			'tagline'     => gf_f( 'text', 'שורה עליונה' ),
			'cta_label'   => gf_f( 'text', 'כפתור בתפריט' ),
			'cta_url'     => gf_f( 'text', 'קישור' ),
			'bar_label'   => gf_f( 'text', 'סרגל תחתון במובייל: כפתור ראשון (פותח את חלון הפנייה)' ),
			'bar2_label'  => gf_f( 'text', 'סרגל תחתון במובייל: כפתור שני' ),
			'bar2_url'    => gf_f( 'text', 'סרגל תחתון במובייל: קישור הכפתור השני' ),
		) ),
		'o_talk'   => array( 'on' => 'options', 'title' => 'כפתור צד וחלון יצירת קשר', 'fields' => array(
			'talk_label' => gf_f( 'text', 'כיתוב הכפתור' ),
			'talk_title' => gf_f( 'text', 'כותרת החלון' ),
			'talk_text'  => gf_f( 'textarea', 'טקסט' ),
			'talk_url'   => gf_f( 'text', 'עמוד יצירת קשר', array( 'help' => 'לשם מוביל הכפתור אם החלון לא נפתח.' ) ),
		) ),
		'o_seo'    => array( 'on' => 'options', 'title' => 'גוגל ושיתוף', 'fields' => array(
			'verify'      => gf_f( 'textarea', 'קודי אימות של Google (שורה לכל קוד)' ),
			'fb_page'     => gf_f( 'text', 'עמוד הפייסבוק של העסק' ),
			'pillow_h1'     => gf_f( 'textarea', 'Pillow: כותרת', array( 'rows' => 3 ) ),
			'pillow_h2'     => gf_f( 'textarea', 'Pillow: פתיח', array( 'rows' => 4 ) ),
			'pillow_engine' => gf_f( 'text', 'Pillow: כתובת המערכת', array( 'help' => 'בדרך כלל /pillow/ . ריק = התשובות לא נשלחות.' ) ),
			'share_term'  => gf_f( 'image', 'תמונת שיתוף לעמודי הערים וסוגי הטיפול' ),
			'share_image' => gf_f( 'image', 'תמונת שיתוף כללית', array( 'help' => 'מופיעה בשיתוף של עמוד שאין לו תמונה.' ) ),
		) ),
		'o_find'   => array( 'on' => 'options', 'title' => 'חיפוש וסינון', 'fields' => array(
			'rating_url' => gf_f( 'text', 'כתובת עמוד הדירוג' ),
			'care_q'     => gf_f( 'text', 'שאלת סוג הטיפול' ),
			'area_q'     => gf_f( 'text', 'שאלת האזור' ),
			'find_btn'   => gf_f( 'text', 'כפתור הצגה' ),
			'reset_btn'  => gf_f( 'text', 'כפתור איפוס' ),
			'care'       => gf_f( 'repeater', 'סוגי טיפול', array( 'row' => 'label', 'sub' => array( 'label' => gf_f( 'text', 'שם' ), 'slug' => gf_f( 'text', 'כתובת הקטגוריה (slug)' ) ) ) ),
			'areas'      => gf_f( 'repeater', 'אזורים', array( 'row' => 'label', 'sub' => array( 'label' => gf_f( 'text', 'שם' ), 'slug' => gf_f( 'text', 'כתובת הקטגוריה (slug)' ) ) ) ),
		) ),
		'o_forms'  => array( 'on' => 'options', 'title' => 'טפסים ופניות', 'fields' => array(
			'lead_email' => gf_f( 'text', 'לאן לשלוח פניות', array( 'help' => 'כתובת מייל. אפשר כמה, מופרדות בפסיק. כל פנייה נשמרת גם במסך "פניות".' ) ),
			'privacy_url' => gf_f( 'text', 'כתובת מדיניות הפרטיות' ),
			'fh_title'   => gf_f( 'text', 'עמוד הבית: כותרת' ),
			'fh_lead'    => gf_f( 'text', 'עמוד הבית: שורת משנה', array( 'help' => '{phone} יוחלף במספר הטלפון.' ) ),
			'fh_mkt'     => gf_f( 'text', 'עמוד הבית: אישור דיוור' ),
			'fh_btn'     => gf_f( 'text', 'עמוד הבית: כפתור' ),
			'fi_title'   => gf_f( 'text', 'שאר העמודים: כותרת' ),
			'fi_lead'    => gf_f( 'text', 'שאר העמודים: שורת משנה' ),
			'fi_mkt'     => gf_f( 'text', 'שאר העמודים: אישור דיוור' ),
			'fi_btn'     => gf_f( 'text', 'שאר העמודים: כפתור' ),
			'f_ok'       => gf_f( 'text', 'הודעה אחרי שליחה' ),
		) ),
		'o_inner'  => array( 'on' => 'options', 'title' => 'אזורים קבועים בעמודי הערים ובתי האבות', 'fields' => array(
			'join_title' => gf_f( 'text', 'פס עליון: כותרת' ),
			'join_text'  => gf_f( 'rich', 'פס עליון: טקסט' ),
			'join_btn'   => gf_f( 'text', 'פס עליון: כפתור שיחה' ),
			'v60_label'  => gf_f( 'text', 'כפתור סרטון בראש העמוד' ),
			'v60_url'    => gf_f( 'text', 'קישור יוטיוב' ),
			'advice_btn' => gf_f( 'text', 'כפתור לטופס' ),
			'ip_pre'     => gf_f( 'text', 'פודקאסט: שורה עליונה' ),
			'ip_title'   => gf_f( 'text', 'פודקאסט: כותרת' ),
			'ip_videos'  => gf_f( 'repeater', 'פודקאסט: פרקים', array( 'row' => 'title', 'sub' => array( 'title' => gf_f( 'text', 'שם הפרק' ), 'video' => gf_f( 'text', 'קישור יוטיוב' ) ) ) ),
			'q_text'     => gf_f( 'textarea', 'דירוג: טקסט' ),
			'q_btn'      => gf_f( 'text', 'דירוג: כפתור' ),
			'q_url'      => gf_f( 'text', 'דירוג: קישור' ),
			'q_image'    => gf_f( 'image', 'דירוג: תמונה' ),
			'info_title' => gf_f( 'text', 'מידע: כותרת' ),
			'info_more'  => gf_f( 'text', 'מידע: טקסט הקישור' ),
			'info'       => gf_f( 'repeater', 'מידע: קישורים', array( 'row' => 'label', 'sub' => $link + array( 'icon' => gf_f( 'select', 'סמל', array( 'options' => array( 'code' => 'מסמך', 'compare' => 'השוואה', 'podcast' => 'פודקאסט' ) ) ) ) ) ),
		) ),
		'o_footer' => array( 'on' => 'options', 'title' => 'פוטר', 'fields' => array(
			'foot_bar'    => gf_f( 'text', 'פס מעל הפוטר' ),
			'foot_t1'     => gf_f( 'text', 'כותרת עמודה 1' ),
			'foot_t2'     => gf_f( 'text', 'כותרת עמודה 2' ),
			'foot_t3'     => gf_f( 'text', 'כותרת עמודה 3' ),
			'foot_pillow' => gf_f( 'text', 'כותרת PILLOW' ),
			'foot_pbtn'   => gf_f( 'text', 'כפתור PILLOW' ),
			'foot_purl'   => gf_f( 'text', 'קישור PILLOW' ),
			'social'      => gf_f( 'repeater', 'רשתות חברתיות', array( 'row' => 'label', 'sub' => $link ) ),
			'copyright'   => gf_f( 'text', 'זכויות יוצרים' ),
		) ),
	);
	return $g;
}
