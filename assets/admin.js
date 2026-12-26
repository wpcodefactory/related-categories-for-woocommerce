/* Related Categories admin: switch text and instant preview. Everything also works without it. */
(function ($) {
	'use strict';
	$(document).on('change', '.wpf-rcat-switch input', function () {
		var $s = $(this).closest('.wpf-rcat-switch').find('.state');
		$s.text(this.checked ? $s.data('on') : $s.data('off'));
	});
	// Preview: picking a product or category shows it at once.
	$(document).on('change', '.wpf-rcat-pick select', function () {
		if (this.value) { this.form.submit(); }
	});
	// Own template: open the options that hold it.
	$(document).on('change', 'input[name="look"]', function () {
		if ('custom' === this.value) { $('.wpf-rcat details').prop('open', true); }
	});
	// Phone: bring the open tab into view.
	$(function () {
		var row = document.querySelector('.wpf-rcat-tabs'), on = row && row.querySelector('.on');
		if (on && row.scrollWidth > row.clientWidth) {
			row.scrollLeft += on.getBoundingClientRect().left - row.getBoundingClientRect().left - 20;
		}
	});
})(jQuery);
