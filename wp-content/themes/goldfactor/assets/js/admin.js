jQuery(function ($) {
  var uid = Date.now();
  $(document).on('click', '.gf-pick', function () {
    var box = $(this).closest('.gf-media'), img = box.data('kind') === 'image';
    var f = wp.media({ title: 'בחירה', multiple: false, library: { type: img ? 'image' : 'video' } });
    f.on('select', function () {
      var a = f.state().get('selection').first().toJSON();
      box.find('input').val(a.id);
      box.find('.gf-prev').empty().append(img ? $('<img alt="">').attr('src', (a.sizes && a.sizes.thumbnail || a).url) : document.createTextNode(a.filename));
    });
    f.open();
  });
  $(document).on('click', '.gf-pick-many', function () {
    var box = $(this).closest('.gf-gallery'), f = wp.media({ title: 'בחירת תמונות', multiple: 'add', library: { type: 'image' } });
    f.on('open', function () {
      (box.find('input').val() || '').split(',').filter(Boolean).forEach(function (id) { var a = wp.media.attachment(id); a.fetch(); f.state().get('selection').add(a); });
    });
    f.on('select', function () {
      var l = f.state().get('selection').toJSON(), p = box.find('.gf-prev').empty();
      box.find('input').val(l.map(function (a) { return a.id; }).join(','));
      l.forEach(function (a) { p.append($('<img alt="">').attr('src', (a.sizes && a.sizes.thumbnail || a).url)); });
    });
    f.open();
  });
  $(document).on('click', '.gf-clear', function () { var b = $(this).parent(); b.find('input').val(''); b.find('.gf-prev').empty(); });
  $(document).on('click', '.gf-add', function () {
    var rep = $(this).closest('.gf-rep'), html = rep.children('template').html().replace(/__i__/g, 'n' + (uid++));
    rep.children('.gf-rows').append(html);
  });
  $(document).on('click', '.gf-del', function (e) { e.preventDefault(); if (confirm('למחוק את הפריט?')) $(this).closest('.gf-row').remove(); });
  $(document).on('click', '.gf-up', function (e) { e.preventDefault(); var r = $(this).closest('.gf-row'); r.prev('.gf-row').before(r); });
  $(document).on('click', '.gf-down', function (e) { e.preventDefault(); var r = $(this).closest('.gf-row'); r.next('.gf-row').after(r); });
  $(document).on('input', '.gf-row input[type=text], .gf-row textarea', function () {
    var key = $(this).closest('.gf-rep').data('row'), row = $(this).closest('.gf-row');
    if (this.name.slice(-(key.length + 2)) === '[' + key + ']') row.find('.gf-head').text(this.value.slice(0, 70) || 'חדש');
  });
  $('.gf-rows').sortable({ handle: '.gf-drag', axis: 'y' });
});
