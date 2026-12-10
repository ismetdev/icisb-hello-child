/* Hero Slider settings page: drag to reorder, image picker, length warnings. */
jQuery(function ($) {
  var text = window.icisbChildHeroAdmin || {};
  var list = $('.icisb-hero-admin__slides');

  function renumber() {
    list.find('[data-number]').each(function (i) {
      $(this).text(i + 1);
    });
  }

  list.sortable({ handle: 'legend', items: '> .icisb-hero-admin__slide', update: renumber });

  list.on('click', '[data-pick]', function () {
    var field = $(this).closest('.icisb-hero-admin__picker');
    var frame = wp.media({ title: text.choose, button: { text: text.use }, library: { type: 'image' }, multiple: false });

    frame.on('select', function () {
      var item = frame.state().get('selection').first().toJSON();
      var url = item.sizes && item.sizes.thumbnail ? item.sizes.thumbnail.url : item.url;

      field.find('input[type="hidden"]').val(item.id);
      field.find('.icisb-hero-admin__preview').empty().append($('<img>', { src: url, alt: '', width: 120, 'class': 'icisb-hero-admin__thumb' }));
    });

    frame.open();
  });

  list.on('click', '[data-clear]', function () {
    var field = $(this).closest('.icisb-hero-admin__picker');

    field.find('input[type="hidden"]').val('0');
    field.find('.icisb-hero-admin__preview').empty();
  });

  list.on('input', '[data-limit]', function () {
    var parts = $(this).attr('data-limit').split(':');
    var warn = $(this).siblings('.icisb-hero-admin__warn');

    warn.text(text[parts[1]]).prop('hidden', $(this).val().length <= parseInt(parts[0], 10));
  }).find('[data-limit]').trigger('input');
});
