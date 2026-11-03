/* Nabta brand settings: colour pickers, media pickers, swatch rows. */
(function ($) {
	'use strict';
	function initColors(scope) {
		$(scope).find('.nabta-color').each(function () {
			if (!$(this).hasClass('wp-color-picker')) { $(this).wpColorPicker(); }
		});
	}
	$(function () {
		initColors(document);

		$(document).on('click', '.nabta-media__pick', function (e) {
			e.preventDefault();
			var wrap = $(this).closest('.nabta-media');
			var frame = wp.media({ title: 'Choose image', multiple: false, library: { type: 'image' } });
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				wrap.find('input[type=hidden]').val(att.id);
				var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
				wrap.find('.nabta-media__preview').html('<img src="' + url + '" alt="" style="max-width:150px;height:auto">');
			});
			frame.open();
		});
		$(document).on('click', '.nabta-media__clear', function (e) {
			e.preventDefault();
			var wrap = $(this).closest('.nabta-media');
			wrap.find('input[type=hidden]').val('');
			wrap.find('.nabta-media__preview').empty();
		});

		$('#nabta-swatch-add').on('click', function () {
			var row = $('<tr><td><input type="text" name="brand[swatch_label][]" value=""></td><td><input type="text" class="nabta-color" name="brand[swatch_color][]" value="#888888"></td><td><button type="button" class="button-link nabta-row-remove">Remove</button></td></tr>');
			$('#nabta-swatches tbody').append(row);
			initColors(row);
		});
		$(document).on('click', '.nabta-row-remove', function () {
			$(this).closest('tr').remove();
		});
	});
})(jQuery);
