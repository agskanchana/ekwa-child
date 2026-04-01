/**
 * Ekwa Child — Media Importer admin JS.
 */
(function ($) {
	'use strict';

	// Validate file is .zip before form submit.
	$('#ekwa_zip_file').on('change', function () {
		var file = this.files[0];
		if (file && !file.name.toLowerCase().endsWith('.zip')) {
			alert('Please select a .zip file.');
			this.value = '';
		}
	});

})(jQuery);
