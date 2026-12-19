/* Logix Portfolio – admin */
jQuery(function ($) {
	// Colour pickers.
	if ($.fn.wpColorPicker) {
		$('.lxp-color-picker').wpColorPicker();
	}

	// Colour pickers only matter for the "Custom" scheme.
	function toggleScheme() {
		var custom = $('.lxp-scheme-select').val() === 'custom';
		$('.lxp-custom-colors').toggle(custom);
		$('.lxp-custom-note').toggle(!custom);
	}
	$(document).on('change', '.lxp-scheme-select', toggleScheme);
	toggleScheme();

	// Show the "custom font" box only when "Custom" is selected.
	function toggleCustom() {
		$('.lxp-font-select').each(function () {
			$(this).siblings('.lxp-font-custom').toggleClass('is-visible', $(this).val() === 'custom');
		});
	}
	$(document).on('change', '.lxp-font-select', toggleCustom);
	toggleCustom();

	// Popup image picker on the portfolio edit screen.
	var frame;
	$(document).on('click', '.lxp-media-select', function (e) {
		e.preventDefault();
		var $box = $(this).closest('.lxp-media-field');
		if (!window.wp || !wp.media) { return; }
		frame = wp.media({ title: 'Select popup image', library: { type: 'image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			var url = (a.sizes && a.sizes.medium) ? a.sizes.medium.url : a.url;
			$box.find('#lxp_popup_image').val(a.id);
			$box.find('.lxp-media-preview').html('<img src="' + url + '" alt="" />');
			$box.find('.lxp-media-remove').show();
		});
		frame.open();
	});
	$(document).on('click', '.lxp-media-remove', function (e) {
		e.preventDefault();
		var $box = $(this).closest('.lxp-media-field');
		$box.find('#lxp_popup_image').val('');
		$box.find('.lxp-media-preview').empty();
		$(this).hide();
	});
});
