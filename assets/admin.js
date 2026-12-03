/* Lux Portfolio settings page: image pickers. */
jQuery(function ($) {
  $(document).on('click', '.lux-image-select', function (e) {
    e.preventDefault();
    var wrap = $(this).closest('.lux-image-field');
    var frame = wp.media({ title: 'Choose image', button: { text: 'Use this image' }, library: { type: 'image' }, multiple: false });
    frame.on('select', function () {
      var img = frame.state().get('selection').first().toJSON();
      var url = (img.sizes && img.sizes.medium) ? img.sizes.medium.url : img.url;
      wrap.find('input[type=hidden]').val(img.id);
      wrap.find('.lux-image-preview').attr('src', url).show();
      wrap.find('.lux-image-remove').show();
    });
    frame.open();
  });
  $(document).on('click', '.lux-file-select', function (e) {
    e.preventDefault();
    var wrap = $(this).closest('.lux-file-field');
    var frame = wp.media({ title: 'Choose your CV (PDF)', button: { text: 'Use this file' }, library: { type: 'application/pdf' }, multiple: false });
    frame.on('select', function () {
      var f = frame.state().get('selection').first().toJSON();
      wrap.find('input[type=hidden]').val(f.id);
      wrap.find('.lux-file-name').show().find('a').attr('href', f.url).text(f.filename || f.title);
      wrap.find('.lux-file-remove').show();
    });
    frame.open();
  });
  $(document).on('click', '.lux-file-remove', function (e) {
    e.preventDefault();
    var wrap = $(this).closest('.lux-file-field');
    wrap.find('input[type=hidden]').val('0');
    wrap.find('.lux-file-name').hide();
    $(this).hide();
  });
  $(document).on('click', '.lux-image-remove', function (e) {
    e.preventDefault();
    var wrap = $(this).closest('.lux-image-field');
    wrap.find('input[type=hidden]').val('0');
    wrap.find('.lux-image-preview').attr('src', '').hide();
    $(this).hide();
  });
});

/* Project case study: gallery picker */
jQuery(function ($) {
  $(document).on('click', '.lux-gallery-select', function (e) {
    e.preventDefault();
    var wrap = $(this).closest('.lux-gallery-field');
    var input = wrap.find('input[type=hidden]');
    var frame = wp.media({ title: 'Choose screenshots', button: { text: 'Use these images' }, library: { type: 'image' }, multiple: 'add' });
    frame.on('open', function () {
      var sel = frame.state().get('selection');
      (input.val() || '').split(',').filter(Boolean).forEach(function (id) { var a = wp.media.attachment(id); a.fetch(); sel.add(a); });
    });
    frame.on('select', function () {
      var ids = [], thumbs = wrap.find('.lux-gallery-thumbs').empty();
      frame.state().get('selection').each(function (a) {
        var j = a.toJSON(); ids.push(j.id);
        var u = (j.sizes && j.sizes.thumbnail) ? j.sizes.thumbnail.url : j.url;
        thumbs.append($('<img>').attr('src', u));
      });
      input.val(ids.join(','));
    });
    frame.open();
  });
  $(document).on('click', '.lux-gallery-clear', function (e) {
    e.preventDefault();
    var wrap = $(this).closest('.lux-gallery-field');
    wrap.find('input[type=hidden]').val('');
    wrap.find('.lux-gallery-thumbs').empty();
  });
});
