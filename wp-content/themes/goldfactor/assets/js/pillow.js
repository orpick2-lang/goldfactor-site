/* Pillow Booking: one question at a time. The wording and the values are those of the Pillow system. */
(function () {
  'use strict';
  var d = document, main = d.getElementById('main'), box = d.getElementById('p-q'), still = matchMedia('(prefers-reduced-motion:reduce)').matches;
  var ENGINE = main.dataset.engine, KEY = 'gf-pillow', A = {}, at = 1, warned = false, busy = false, mine = d.getElementById('p-mine'), veil = d.querySelector('.p-veil');

  /* ---- who it is for: [title, gender, "for my ...", "your ..."] ---- */
  var REL = {
    father: ['אבא', 'm', 'לאבי', 'אביך'], mother: ['אמא', 'f', 'לאימי', 'אימך'], husband: ['בן זוגי', 'm', 'לבן זוגי', 'בן זוגך'], wife: ['בת זוגי', 'f', 'לבת זוגי', 'בת זוגך'],
    brother: ['אחי', 'm', 'לאחי', 'אחיך'], sister: ['אחותי', 'f', 'לאחותי', 'אחותך'], father_in_law: ['חמי', 'm', 'לחמי', 'חמך'], mother_in_law: ['חמותי', 'f', 'לחמתי', 'חמתך'],
    uncle: ['דוד', 'm', 'לדודי', 'דודך'], aunt: ['דודה', 'f', 'לדודתי', 'דודתך'], grandfather: ['סבא', 'm', 'לסבי', 'סבך'], grandmother: ['סבתא', 'f', 'לסבתי', 'סבתך'], other: ['אחר', 'm', 'לקרובי', 'קרובך']
  };
  var v = function (q) { return A[q] && A[q].v[0]; };
  var self = function () { return v(1) === 'myself'; };
  var me = function (m, f) { return v(4) === 'female' ? f : m; };
  var rel = function () { return REL[v(3)] || REL.other; };
  var they = function (m, f) { return rel()[1] === 'f' ? f : m; };
  var place = function () { return { nursing_homecare: 'home', memory_homecare: 'home', assistant: 'assisted', housekeeping: 'diur', no_need: 'diur' }[v(7)] || (self() ? 'diur' : 'home'); };
  var by = function (h, a, i) { return { home: h, assisted: a, diur: i }[place()]; };

  /* ---- the questions: t title, o options [value, label, drawing], m many, w ask about a single choice, e value when skipped ---- */
  var Q = {
    1: function () { return { t: 'אני מתעניין עבור', o: [['relative', 'עבור אדם קרוב', '@relative'], ['myself', 'עבורי', '@myself']], bare: 1 }; },
    3: function () { return { t: 'אני מתעניין עבור', o: Object.keys(REL).map(function (k, i) { return [k, REL[k][0], k === 'other' ? 'heart' : '~' + i]; }), faces: 1 }; },
    4: function () { return { t: 'נעים להכיר, את.ה', s: '(בחר.י אחת מהאפשרויות)', o: self() ? [['male', 'גבר', 'man'], ['female', 'אישה', 'woman']] : [['male', 'אני גבר', 'man'], ['female', 'אני אישה', 'woman']] }; },
    5: function () {
      var a = self();
      return { t: a ? 'הכי חשוב לי היום' : rel()[2] + ' הכי חשוב' + (/husband|wife/.test(v(3)) ? '' : ' היום'), o: [['medical', 'השגחה רפואית', 'medical'], ['social', a ? 'פנאי חברתי' : 'תעסוקה חברתית', 'people'], ['services', a ? 'נגישות לשירותים' : 'מקום מוגן', a ? 'pin' : 'shield'], ['independence', a ? 'לחיות להנאתי' : 'הסרת דאגות', 'sun']] };
    },
    6: function () {
      var a = self();
      return { t: me('אני נמצא בתהליך', 'אני נמצאת בתהליך'), o: [['immediate', a ? 'מציאת דיור למעבר קרוב' : 'מציאת פתרון מיידי', 'clock'], ['compares', 'השוואה בין מקומות', 'scales'], ['online', a ? 'חיפוש דיורים מוגנים מומלצים' : 'חיפוש בתי אבות מומלצים', 'search'], ['options', 'התעניינות באפשרויות שלי', 'compass']] };
    },
    7: function () {
      if (self()) return { t: me('אני נעזר היום', 'אני נעזרת היום'), o: [['no_need', me('מסתדר לבד', 'מסתדרת לבד'), 'walk'], ['housekeeping', 'עזרה בקניות ובתחזוקת הבית', 'bag'], ['assistant', 'תמיכה בפעולות יומיומיות', 'hand'], ['nursing_homecare', 'עזרה 24/7', 'chair']] };
      return { t: rel()[3] + they(' נעזר היום', ' נעזרת היום'), o: [['nursing_homecare', '24/7 לסיעוד כיסא גלגלים', 'chair'], ['memory_homecare', '24/7 להשגחה דימנציה', 'mind'], ['assistant', 'תמיכה בפעולות יומיומיות', 'hand'], ['housekeeping', 'עזרה בקניות ובתחזוקת הבית', 'bag']] };
    },
    8: function () { return { t: 'מקור מימון עיקרי', o: [['social_security', 'ביטוח לאומי בלבד', 'paper'], ['monthly_income', 'הכנסה חודשית', 'month'], ['savings', 'חסכונות', 'coins'], ['property', 'מימוש נכסים', 'key']] }; },
    25: function () { return { t: 'אפשרויות תשלום חד פעמי בכניסה לדיור', o: [['none', 'ללא', '#0'], ['step1', 'אפשרי עד 200,000 שקל', '#1'], ['step2', 'אפשרי עד 500,000 שקל', '#2'], ['step3', 'אפשרי מעל מיליון שקל', '#3']] }; },
    26: function () { return { t: 'אפשרויות תשלום חודשי', o: [['step1', 'עד 7,000 שקל לחודש', '#1'], ['step2', 'עד 10,000 שקל לחודש', '#2'], ['step3', 'עד 13,000 שקל לחודש', '#3'], ['step4', 'מעל 15,000 שקל לחודש', '#4']] }; },
    9: function () { return { t: self() ? 'מועדף עלי' : 'מועדף על ' + rel()[3], o: [['personal', 'מרחב אישי', 'seat'], ['social', 'סביבת אנשים', 'people'], ['defined', 'סדר יום מוגדר', 'clock'], ['flexible', 'חידושים וגמישות', 'spark']] }; },
    10: function () { return { t: 'ההכרות שלך עם ' + by('בתי אבות', 'דיורים תומכים', 'דיורים מוגנים'), o: [['nothing', 'אין לי הכרות מוקדמת', 'new'], ['mediator', 'מבירור מידע עם יועצים בתחום', 'talk'], ['visits', 'מסיורים בכמה מקומות', 'pin'], ['resident', by('שוקל מעבר מבית האבות הנוכחי', me('שוקל', 'שוקלת') + ' מעבר מהדיור המוגן הנוכחי', me('שוקל', 'שוקלת') + ' מעבר מהדיור המוגן הנוכחי'), 'move']] }; },
    11: function () { return { t: self() ? 'סביבת גילך' : they('סביבת גילו של ', 'סביבת גילה של ') + rel()[3], o: [['sixty_five', 'סביבות גיל 65', '=65'], ['seventy', 'סביבות גיל 70', '=70'], ['seventy_seven', 'סביבות גיל 77', '=77'], ['eighty_five', 'מעל גיל 85', '=85+']] }; },
    12: function () {
      var n = v(3) === 'other' ? 'קרוב משפחתך' : rel()[3];
      return { t: 'כדאי לרשום שם כדי שהמערכת תשמור את בחירותיך', done: 'מעולה! סיימנו בהצלחה את היסודות', name: self() ? ['שם פרטי', 'שם משפחה'] : [they('שמו של ', 'שמה של ') + n, 'שם המשפחה של ' + n] };
    },
    13: function () { return { t: 'אזור החיפוש המועדף', m: 1, e: 'center', words: 1, o: [['north', 'אזור הצפון'], ['haifa', 'חיפה והסביבה'], ['sharon', 'אזור השרון'], ['center', 'אזור המרכז'], ['tel-aviv', 'תל אביב והסביבה'], ['jerusalem', 'ירושלים והסביבה'], ['shfela', 'אזור השפלה'], ['beer-sheva', 'באר שבע והסביבה']] }; },
    14: function () { return { t: 'אילו שפות ' + (self() ? me('אתה מדבר?', 'את מדברת?') : (v(3) === 'husband' ? 'בעלך' : rel()[3]) + they(' מדבר?', ' מדברת?')), m: 1, e: 'hebrew', o: [['hebrew', 'עברית', '=א'], ['russian', 'רוסית', '=Я'], ['arabic', 'ערבית', '=ع'], ['english', 'אנגלית', '=E'], ['amharic', 'אמהרית', '=አ'], ['dutch', 'הולנדית', '=Ĳ'], ['idish', 'יידיש', '=ײ'], ['ladino', 'לדינו', '=Ñ']] }; },
    15: function () { return { t: 'אופי הקהילה שתתאים', m: 1, w: 1, e: 'formal', o: [['formal', 'סולידית', 'pillar'], ['flexible', 'אינדיוידואלית', 'spark'], ['traditional', 'דתית', 'candle'], ['friendly', 'עממית', 'people']] }; },
    16: function () {
      return { t: self() ? 'עיקר עיסוקי היום' : they('עיקר עיסוקיו של ', 'עיקר עיסוקיה של ') + rel()[3], m: 1, w: 1, e: 'home', o: by(
        [['schedule', 'תפעול סדר יום 24/7', 'clock'], ['community', 'מרכז יום', 'sun'], ['medical', 'מעקב רופאים, אישפוזים', 'medical'], ['dependency', 'תלות מלאה בתפקודי יום יום', 'hand']],
        [['home', 'עיסוקי בית, תפעול מטפלת', 'house'], ['community', 'מועדון יום', 'sun'], ['medical', 'מעקב מצב בריאותי', 'medical'], ['tv', 'טלוויזיה, מחשב, רדיו', 'screen']],
        [['home', 'עיסוקי בית', 'house'], ['volunteering', 'התנדבות בקהילה', 'heart'], ['medical', 'מעקב מצב בריאותי', 'medical'], ['tv', 'טלוויזיה, מחשב, רדיו', 'screen']]) };
    },
    17: function () {
      return { t: self() ? me('פעילויות שתשתתף בכיף', 'פעילויות שתשתתפי בכיף') : they('פעילויות שישמח להשתתף', 'פעילויות שתשמח להשתתף'), m: 1, w: 1, e: 'art', o: [['gardening', by('גינון טיפולי', 'גינון טיפולי', 'גינון'), 'leaf'], ['art', by('מלאכת יד', 'מלאכת יד', 'אומנות'), 'brush'], ['table_games', by('משחקים בהפעלה', 'משחקים בהפעלה', 'משחקי שולחן'), 'dice'], [by('music', 'music', 'concert'), by('מוסיקה, גירוי חושים', 'מוסיקה, שירה בציבור', 'הרצאות, קונצרטים'), 'note']] };
    },
    18: function () {
      var a = self();
      return { t: a ? 'פנאי להנאתי' : 'לשעות הפנאי ' + rel()[3] + they(' יבחר', ' תבחר'), m: 1, w: 1, e: 'personal', o: by(
        [['rest', 'מנוחה', 'cup'], ['outside', 'טיול בחוץ', 'tree'], ['exercise', 'הפעלות בתנועה', 'walk'], ['enrichment', 'תרבות והרצאות', 'book']],
        [['outside', 'טיול בחוץ', 'tree'], ['enrichment', 'הפעלות תרבות', 'note'], ['exercise', 'פעילות גופנית', 'walk'], ['rest', 'מנוחה', 'cup']],
        [['personal', a ? 'עיסוקים אישיים' : 'עיתון, ספר', 'book'], ['enrichment', 'תרבות והרצאות', 'note'], ['exercise', 'פעילות גופנית', 'walk'], ['friends', a ? 'חברים וקהילה' : 'פנאי חברתי', 'people']]) };
    },
    20: function () { return { t: 'סביבה מועדפת ' + by('לבית אבות', 'לדיור תומך', 'לדיור מוגן'), s: '', done: 'כל הנתונים נקלטו בהצלחה!', more: 'עכשיו רק נשאר לבחור במתקני הדיור למיקוד הצעות בהתאמה אישית', o: [['urban', 'עירונית', '@urban'], ['viilage', 'כפרית', '@viilage']] }; },
    21: function () { return { t: 'סגנון מלונאי', m: 1, w: 1, e: 'modern', o: [['luxury', 'יוקרתי', '@luxury'], ['modern', 'מודרני', '@modern'], ['boutique', 'בוטיק', '@boutique'], ['modest', 'ביתי', '@modest']] }; },
    22: function () {
      return { t: by('הרכב חדר אפשרי', 'דירה שתתאים ל' + rel()[3], 'דירה שתתאים ' + (self() ? 'לי' : 'ל' + rel()[3])).replace(self() ? /ל\S*קרובך$/ : /$^/, 'לי'), m: 1, w: 1, e: 'for_one', o: by(
        [['for_one', 'חדר פרטי', '=1'], ['for_two', 'חדר לשני אנשים', '=2'], ['for_three', 'חדר לשלושה אנשים', '=3'], ['cost_effective', 'לא עקרוני, בהתאם לעלות', 'coins']],
        [['for_one', 'חדר פרטי', '=1'], ['for_two', 'חדר לשני אנשים', '=2'], ['unit_assisted', 'יחידת דיור', 'house'], ['cost_effective', 'לא עקרוני, בהתאם לעלות', 'coins']],
        [['studio', 'דירת סטודיו', 'house'], ['one_and_a_half', 'דירת חדר וחצי', '=1½'], ['two_rooms', 'דירת 2 חדרים', '=2'], ['three_rooms', 'דירת 3 חדרים', '=3']]) };
    },
    23: function () { return { t: 'כעת Pillow תתחיל באיתור פתרונות דיור מומלצים', last: 1 }; }
  };
  function way() { return [1].concat(self() ? [] : [3], [4, 5, 6, 7], place() === 'diur' ? [25, 26] : [8], [9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 20, 21, 22, 23]); }
  var hint = function (q) { return q.s !== undefined ? q.s : q.m ? me('(בחר באפשרויות הרלוונטיות ולחץ "הבא")', '(בחרי באפשרויות הרלוונטיות ולחצי "הבא")') : me('(בחר אחת מהאפשרויות)', '(בחרי אחת מהאפשרויות)'); };

  /* ---- drawings, on a 32 grid ---- */
  var I = {
    man: '<circle cx="16" cy="9" r="5"/><path d="M6 28c0-7 4-11 10-11s10 4 10 11"/>', woman: '<path d="M10 14c-1-8 2-11 6-11s7 3 6 11c-1 2-3 2-3 2h-6s-2 0-3-2z"/><path d="M13 16c0 2-7 2-7 12h20c0-10-7-10-7-12"/>',
    pair: '<circle cx="11" cy="9" r="4"/><circle cx="22" cy="11" r="3.500"/><path d="M3 27c0-7 3-10 8-10s8 3 8 10M19 19c6-3 10 1 10 8"/>', people: '<circle cx="16" cy="9" r="4"/><circle cx="6" cy="13" r="2.800"/><circle cx="26" cy="13" r="2.800"/><path d="M9 26c0-6 2-9 7-9s7 3 7 9M2 24c0-3 1-5 4-5M30 24c0-3-1-5-4-5"/>',
    medical: '<path d="M8 4v7a6 6 0 0 0 12 0V4M14 17v4a6 6 0 0 0 12 0v-3"/><circle cx="26" cy="15" r="3"/>', shield: '<path d="M16 3l11 4v8c0 7-5 11-11 14C10 26 5 22 5 15V7z"/><path d="M11 16l4 4 7-8"/>', sun: '<circle cx="16" cy="16" r="6"/><path d="M16 3v3M16 26v3M3 16h3M26 16h3M7 7l2 2M23 23l2 2M25 7l-2 2M9 23l-2 2"/>',
    pin: '<path d="M16 29s10-9 10-16a10 10 0 0 0-20 0c0 7 10 16 10 16z"/><circle cx="16" cy="13" r="3.500"/>', clock: '<circle cx="16" cy="16" r="12"/><path d="M16 9v7l5 3"/>', scales: '<path d="M16 4v23M10 28h12M5 9h22M5 9 1 19h8zM27 9l-4 10h8zM1 19c1 4 7 4 8 0M23 19c1 4 7 4 8 0"/>',
    search: '<circle cx="14" cy="14" r="9"/><path d="M21 21l8 8"/>', compass: '<circle cx="16" cy="16" r="12"/><path d="M21 11l-3 7-7 3 3-7z"/>', walk: '<circle cx="18" cy="5" r="2.800"/><path d="M17 10l-3 8 5 4 1 7M14 18l-2 6-4 4M17 10l-6 3-1 4M17 11l3 5 5 1"/>',
    bag: '<path d="M6 11h20l2 17H4zM11 14V9a5 5 0 0 1 10 0v5"/>', hand: '<path d="M16 13c-2-5-8-3-7 1 1 3 7 6 7 6s6-3 7-6c1-4-5-6-7-1z"/><path d="M3 23l6-1 6 3h6M3 28h13l12-6c-2-3-5-1-9 1"/>', chair: '<circle cx="13" cy="21" r="7.500"/><path d="M12 4v11h9l3 10h4M12 9h7"/><circle cx="12" cy="3.500" r="1.500"/>',
    mind: '<path d="M12 28v-5H8v-5l-3-1 3-5c0-6 4-9 9-9 6 0 10 4 10 10 0 5-4 7-4 10v5"/><path d="M14 11c0-3 6-3 6 0 0 2-3 2-3 5M17 19v.1"/>', paper: '<path d="M7 3h12l6 6v20H7zM19 3v6h6M12 15h8M12 20h8"/>', month: '<path d="M4 7h24v21H4zM4 13h24M10 3v6M22 3v6"/><path d="M12 20l3 3 5-6"/>',
    coins: '<ellipse cx="16" cy="8" rx="10" ry="4"/><path d="M6 8v8c0 5 20 5 20 0V8M6 16v8c0 5 20 5 20 0v-8"/>', key: '<circle cx="10" cy="11" r="6.500"/><path d="M15 16l12 12M23 24l3-3M19 20l3-3"/>', seat: '<path d="M8 15V8c0-5 16-5 16 0v7M5 15c-3 0-3 5 0 5v5h22v-5c3 0 3-5 0-5-4 0-3 5-3 5H8s1-5-3-5zM8 25v3M24 25v3"/>',
    spark: '<path d="M16 3c1 9 4 12 13 13-9 1-12 4-13 13-1-9-4-12-13-13 9-1 12-4 13-13z"/>', new: '<path d="M4 6c5-2 9-1 12 2 3-3 7-4 12-2v19c-5-2-9-1-12 2-3-3-7-4-12-2zM16 8v19"/>', talk: '<path d="M4 5h18v13H12l-5 4v-4H4zM26 12h3v12h-3v4l-5-4h-6"/>', move: '<path d="M3 14l8-7 8 7v13H3zM22 17h8M27 13l4 4-4 4"/>',
    pillar: '<path d="M4 11 16 4l12 7zM7 11v14M13 11v14M19 11v14M25 11v14M4 28h24"/>', candle: '<path d="M7 28V15h5v13M20 28V15h5v13M4 28h24M9.500 12c-3-3 0-5 0-8 0 3 3 5 0 8zM22.500 12c-3-3 0-5 0-8 0 3 3 5 0 8z"/>', house: '<path d="M4 15 16 4l12 11M7 13v15h18V13M13 28v-9h6v9"/>', screen: '<path d="M3 6h26v17H3zM11 28h10"/>',
    heart: '<path d="M16 28S3 20 3 11c0-8 10-9 13-2 3-7 13-6 13 2 0 9-13 17-13 17z"/>', leaf: '<path d="M16 29V16M16 18C6 19 4 13 4 7c8 0 12 3 12 11zM16 14c0-7 4-10 12-10 0 7-3 11-12 10z"/>', brush: '<path d="M28 4 14 17M12 16c5 0 6 5 3 8-3 4-9 4-12 3 4-1 2-10 9-11z"/>', dice: '<rect x="4" y="4" width="24" height="24" rx="4"/><path d="M11 11v.1M21 21v.1M16 16v.1M21 11v.1M11 21v.1" stroke-width="3"/>',
    note: '<path d="M11 24V7l16-3v17"/><ellipse cx="7" cy="24" rx="4" ry="3.500"/><ellipse cx="23" cy="21" rx="4" ry="3.500"/>', cup: '<path d="M5 13h18v7c0 9-18 9-18 0zM23 15c7-2 7 7 0 6M10 9c-2-2 2-3 0-6M17 9c-2-2 2-3 0-6"/>', tree: '<path d="M16 29V13M16 23c-8 1-12-3-11-8 0-3 2-4 3-5 1-5 5-7 8-7s7 2 8 7c1 1 3 2 3 5 1 5-3 9-11 8zM16 19l4-4"/>', book: '<path d="M6 5c0-2 2-2 2-2h18v21H8s-2 0-2 2 2 3 2 3h18M6 5v21M12 9h8"/>',
    city: '<path d="M4 28V12h9v16M13 28V4h9v24M22 28V16h6v12M2 28h28M8 17v.1M8 22v.1M17.500 9v.1M17.500 14v.1M17.500 19v.1"/>', gem: '<path d="M8 5h16l6 8-14 15L2 13zM2 13h28M11 13l5 15 5-15-5-8z"/>'
  };
  function art(n) {
    if (!n) return '';
    if (n[0] === '@') return '<span class="p-ph ph-' + n.slice(1) + '"></span>';
    if (n[0] === '~') return '<span class="p-face" style="--x:' + n.slice(1) % 6 + ';--y:' + (n.slice(1) / 6 | 0) + '"></span>';
    if (n[0] === '=') return '<b class="p-num" dir="auto">' + n.slice(1) + '</b>';
    if (n[0] === '#') { for (var s = '', i = 0; i < 4; i++) s += '<rect x="' + (3 + i * 7) + '" y="' + (22 - i * 5) + '" width="5" height="' + (6 + i * 5) + '"' + (i < +n[1] ? ' fill="currentColor"' : '') + '/>'; return svg(s); }
    return svg(I[n]);
  }
  function svg(p) { return '<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + p + '</svg>'; }
  function el(t, c, h) { var e = d.createElement(t); if (c) e.className = c; if (h) e.innerHTML = h; return e; }
  var TICK = '<svg class="p-ok" viewBox="0 0 26 28" fill="none" aria-hidden="true"><path d="M13 1l12 7v12l-12 7-12-7V8z" fill="#E7CB8E"/><path d="M8 14l4 4 7-8" stroke="#14161B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

  /* ---- the Pillow system ---- */
  var line = Promise.resolve(), first = ENGINE ? fetch(ENGINE + location.search, { credentials: 'same-origin' }).catch(function () {}) : 0;
  function send(f, data) {
    if (!ENGINE) return Promise.resolve('');
    line = line.catch(function () {}).then(function () { return first; }).then(function () {
      return fetch(ENGINE + 'v16-server/' + f, { method: 'POST', credentials: 'same-origin', body: new URLSearchParams(data) });
    }).then(function (r) { if (!r.ok) throw 0; return r.text(); });
    line.catch(function () {});
    return line;
  }
  function tell(q, val, text) { (window.dataLayer = window.dataLayer || []).push({ event: 'QuestionAnswered', step: q, step_value: val, step_value_text: text }); }
  function report(n, q) {
    var a = A[n], skip = !a.v.length, val = skip ? q.e : a.v.join('~'), txt = skip ? 'דילג' : a.x;
    var o = n === 1 ? (val === 'myself' ? 'diur' : 'beitavot') : n === 7 ? by('beitavot', 'assisted', 'diur') : '';
    send('ajaxqa.php', { questionId: n, answerValue: val, skip: skip, facilityOverride: o, displayQName: q.t, displayQVal: txt }); tell(n, val, txt);
  }

  /* ---- moving between questions ---- */
  function save() { try { sessionStorage.setItem(KEY, JSON.stringify({ A: A, at: at, w: warned })); } catch (e) {} }
  function clean() { // an answer that no longer exists among the options is dropped
    way().forEach(function (n) { if (A[n] && n !== 12) { var o = Q[n]().o; if (!o) return; A[n].v = A[n].v.filter(function (x) { return o.some(function (y) { return y[0] === x; }); }); if (!A[n].v.length && !Q[n]().m) delete A[n]; else if (A[n].v.length) A[n].x = text(o, A[n].v); } });
  }
  function text(o, vals) { return o.filter(function (y) { return vals.indexOf(y[0]) >= 0; }).map(function (y) { return y[1]; }).join(', '); }
  function reach() { var w = way(), i = 0; while (i < w.length - 1 && A[w[i]]) i++; return i; }
  function go(n, back, quiet) {
    at = n; save();
    if (!quiet) history.pushState({ p: n }, '', '#' + n);
    busy = true; box.className = back ? 'out back' : 'out';
    setTimeout(function () { draw(); box.className = back ? 'in back' : 'in'; busy = false; }, still ? 0 : 200);
  }
  function next() { var w = way(); go(w[w.indexOf(at) + 1]); }

  function side() {
    var w = way(), i = w.indexOf(at), top = reach();
    d.body.classList.toggle('start', at === 1); d.body.classList.toggle('last', at === 23);
    d.querySelector('.p-intro').hidden = at !== 1; d.querySelector('.p-way').hidden = at === 1; d.getElementById('p-again').hidden = at === 1;
    d.getElementById('p-at').textContent = i + 1; d.getElementById('p-all').textContent = w.length;
    var part = i / (w.length - 1); d.querySelector('.p-v').style.strokeDashoffset = 100 - part * 100; d.getElementById('p-at2').textContent = i + 1; d.getElementById('p-all2').textContent = w.length; d.querySelector('.p-bar').hidden = at === 1; d.querySelector('.p-line i').style.scale = Math.max(part, .02) + ' 1';
    var l = d.getElementById('p-list'); l.textContent = '';
    w.slice(0, top).forEach(function (n) {
      var a = A[n]; if (!a || !a.x) return; var li = el('li', n === at ? 'on' : ''), b = el('button'), s = el('span'), t = el('strong'); b.type = 'button';
      s.textContent = n === 12 ? 'שם' : Q[n]().t; t.textContent = a.x; b.append(s, t); b.onclick = function () { sheet(false); if (!busy) go(n, w.indexOf(n) < w.indexOf(at)); }; li.append(b); l.append(li);
    });
    var on = l.querySelector('.on') || l.lastElementChild; if (on) l.scrollTop = on.offsetTop - l.clientHeight / 2;
  }

  function draw() {
    var n = at, q = Q[n](), a = A[n], w = way(); side(); box.textContent = '';
    var f = el('form', 'p-form' + (q.words ? ' words' : '') + (q.faces ? ' faces' : '') + (q.o && q.o[0][2] && q.o[0][2][0] === '@' ? ' pics' : '') + (q.m ? ' many' : '')); f.noValidate = true; f.autocomplete = 'on';
    if (q.done) { var g = el('p', 'p-done', TICK); g.append(el('strong')); g.lastChild.textContent = q.done; f.append(g); if (q.more) { var mo = el('p', 'p-more'); mo.textContent = q.more; f.append(mo); } }
    var h = el('h2', 'p-t1'); h.id = 'p-t1'; h.tabIndex = -1; h.textContent = q.t; f.append(h);
    if (q.o && hint(q)) { var s = el('p', 'p-hint'); s.textContent = q.bare ? '' : hint(q); if (s.textContent) f.append(s); }
    var nav = el('div', 'p-nav'), bk = el('button', 'p-back', '<svg width="9" height="15" viewBox="0 0 14 22" fill="none" stroke="currentColor" stroke-width="2.600" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l8 8-8 8"/></svg>'), ok = el('button', 'btn btn-main p-next');
    bk.type = 'button'; bk.append('חזרה'); bk.onclick = function () { if (!busy) go(w[w.indexOf(at) - 1], true); };
    ok.type = 'submit'; ok.textContent = q.last ? 'שלח' : 'הבא'; if (n !== 1) nav.append(bk);

    if (q.o) {
      var set = el('div', 'p-opts n' + q.o.length); set.setAttribute('role', q.m ? 'group' : 'radiogroup'); set.setAttribute('aria-labelledby', 'p-t1');
      q.o.forEach(function (o) {
        var lab = el('label', 'p-o'), i = el('input'), pic = art(o[2]), t = el('span', 'p-l'); i.type = q.m ? 'checkbox' : 'radio'; i.name = 'q' + n; i.value = o[0]; i.checked = !!a && a.v.indexOf(o[0]) >= 0; t.textContent = o[1];
        lab.append(i); if (pic) lab.append(/^<span/.test(pic) ? el('div', '', pic).firstChild : el('span', 'p-i', pic)); lab.append(t); lab.insertAdjacentHTML('beforeend', TICK); set.append(lab);
        if (!q.m) { // choosing is enough to go on; the arrow keys only move between the options
          lab.addEventListener('click', function (e) { if (e.target !== i && e.detail && !busy) { i.checked = true; e.preventDefault(); busy = true; if (navigator.vibrate) try { navigator.vibrate(8); } catch (x) {} setTimeout(function () { busy = false; take(); }, still ? 0 : 340); } });
          i.addEventListener('change', function () { ok.hidden = false; });
        } else i.addEventListener('change', function () { var c = f.querySelector('.p-one'); if (c) { c.remove(); ok.hidden = false; } });
      });
      f.append(set);
      if (!q.m) ok.hidden = !a;
    }
    if (q.name) {
      var tw = el('div', 'p-two');
      q.name.forEach(function (x, k) { var l = field(x, k ? 'lastName' : 'firstName', 'text', 'off'); l.lastChild.value = a ? a.v[k] || '' : ''; tw.append(l); }); f.append(tw);
      var an = el('p', 'p-note'); an.textContent = 'Pillow מאפשרת לך לשמור על אנונימיות, אפשר להמשיך גם ללא ציון שם'; f.append(an);
    }
    if (q.last) {
      var p1 = el('p', 'p-more'); p1.append('קישור יישלח אליך ל Whatsapp', el('br'), 'כדי להקל את המשך ההתאמה האישית למסגרת הדיור המומלצת'); f.append(p1);
      var t2 = el('div', 'p-two'); t2.append(field('מספר נייד לקבלת וואטסאפ', 'phoneNumber', 'tel', 'tel'), field('כתובת מייל לקבלת האפשרויות', 'mailAddress', 'email', 'email')); f.append(t2);
    }
    var er = el('p', 'p-err'); er.setAttribute('role', 'alert'); f.append(er);
    nav.append(ok); f.append(nav);
    f.onsubmit = function (e) { e.preventDefault(); e.stopPropagation(); if (!busy) take(); };
    box.append(f); scrollTo(0, 0); if (n !== 1 || a) h.focus({ preventScroll: true });

    function take(sure) {
      if (q.o) {
        var on = [].filter.call(f.querySelectorAll('input'), function (i) { return i.checked; }).map(function (i) { return i.value; });
        if (!q.m && !on.length) return;
        if (q.w && on.length === 1 && !warned && !sure) { warned = true; return single(); }
        A[n] = { v: on, x: on.length ? text(q.o, on) : 'דילג' }; clean(); report(n, Q[n]());
      } else if (q.name) {
        var nm = [f.elements.firstName.value.trim(), f.elements.lastName.value.trim()]; A[n] = { v: nm, x: nm.join(' ').trim() };
        send('ajaxname.php', { questionId: 12, firstName: nm[0], lastName: nm[1] }); tell(12, 'Step2', 'Step2');
      } else return finish();
      next();
    }
    function single() {
      var c = el('div', 'p-one'), p = el('p'), b1 = el('button', 'btn btn-line'), b2 = el('button', 'btn btn-main'); p.textContent = 'שמנו לב שבחרת רק אפשרות אחת, משלב זה ניתן לבחור מספר אפשרויות';
      b1.type = b2.type = 'button'; b1.textContent = 'לחזור לבחירה'; b2.textContent = 'הבא'; b1.onclick = function () { c.remove(); ok.hidden = false; f.querySelector('input').focus(); }; b2.onclick = function () { take(true); };
      c.append(p, b1, b2); ok.hidden = true; nav.before(c); b2.focus();
    }
    function finish() {
      var ph = f.elements.phoneNumber, ml = f.elements.mailAddress, p = ph.value.replace(/[^\d+]/g, ''), m = ml.value.trim(), badP = p && !/^(\+?972|0)\d{8,9}$/.test(p), badM = m && !/^\S+@\S+\.\S{2,}$/.test(m);
      ph.setAttribute('aria-invalid', !!badP || (!p && !m)); ml.setAttribute('aria-invalid', !!badM || (!p && !m));
      if ((!p && !m) || badP || badM) { er.textContent = me('אנא הכנס פרטי התקשרות', 'אנא הכניסי פרטי התקשרות'); (badM && !badP ? ml : ph).focus(); return; }
      er.textContent = '';
      if (!ENGINE) { er.textContent = 'בתצוגה המקדימה הטופס לא שולח פרטים'; return; }
      ok.disabled = true; ok.textContent = 'מעבד נתונים...';
      send('ajaxlastform.php', { questionId: 23, q1: p, q2: m }).then(function (url) { tell(23, 'Finished', 'Finished'); try { sessionStorage.removeItem(KEY); } catch (e) {} location.href = new URL(url.trim() + location.search, new URL(ENGINE, location.href)); })
        .catch(function () { ok.disabled = false; ok.textContent = 'שלח'; er.textContent = 'השליחה לא הצליחה. אפשר לנסות שוב, או להתקשר אלינו'; });
    }
  }
  /* phones: the answers so far, in a sheet from below */
  function sheet(open) {
    if (open === d.body.classList.contains('sheet')) return;
    d.body.classList.toggle('sheet', open); mine.setAttribute('aria-expanded', open); veil.hidden = !open; d.querySelector('.p-stage').inert = open;
    if (open) { side(); d.querySelector('.p-x').focus({ preventScroll: true }); } else mine.focus({ preventScroll: true });
  }
  function field(label, name, type, auto) {
    var l = el('label', 'p-f'), s = el('span'), i = el('input'); s.textContent = label; i.name = name; i.type = type; i.autocomplete = auto; if (type !== 'text') i.dir = 'ltr'; l.append(s, i); return l;
  }

  /* ---- start ---- */
  var ask = d.getElementById('p-ask');
  d.querySelectorAll('[data-again]').forEach(function (b) { b.onclick = function () { sheet(false); ask.showModal(); }; });
  mine.onclick = function () { sheet(true); }; veil.onclick = d.querySelector('.p-x').onclick = function () { sheet(false); };
  addEventListener('keydown', function (e) { if (e.key === 'Escape') sheet(false); });
  var pull = 0, way0 = d.querySelector('.p-way'); // the sheet closes with a pull down
  way0.addEventListener('touchstart', function (e) { pull = e.target.closest('ol') && d.getElementById('p-list').scrollTop > 0 ? 0 : e.touches[0].clientY; }, { passive: true });
  way0.addEventListener('touchend', function (e) { if (pull && e.changedTouches[0].clientY - pull > 70) sheet(false); }, { passive: true });
  ask.addEventListener('click', function (e) { var b = e.target.closest('button'); if (!b && e.target !== ask) return; ask.close(); if (b && b.value === 'yes') { A = {}; warned = false; send('ajaxhome.php', {}); go(1, true); } });
  addEventListener('popstate', function () { var n = +location.hash.slice(1) || 1, w = way(), i = w.indexOf(n); if (i >= 0 && i <= reach()) go(n, i < w.indexOf(at), true); });
  try { var s = JSON.parse(sessionStorage.getItem(KEY) || 'null'); if (s && s.A && Object.keys(s.A).length) { A = s.A; warned = s.w; at = way().indexOf(s.at) >= 0 ? s.at : 1; } } catch (e) {}
  var pre = /^#for=(relative|myself)$/.exec(location.hash); // the first answer was given on the home page
  if (pre) { if (v(1) !== pre[1]) { A = {}; warned = false; } A[1] = { v: [pre[1]], x: text(Q[1]().o, [pre[1]]) }; at = way()[1]; save(); history.replaceState({ p: 1 }, '', location.pathname + location.search); history.pushState({ p: at }, '', '#' + at); }
  if (ENGINE) way().forEach(function (n) { if (A[n] && n !== 12) report(n, Q[n]()); });
  history.replaceState({ p: at }, '', at === 1 ? location.pathname + location.search : '#' + at); draw(); d.body.classList.add('ready');
})();
