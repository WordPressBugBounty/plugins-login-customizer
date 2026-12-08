(function($) {
	'use strict';

	/**
	 * Trigger the download of the log file content.
	 *
	 * @param {string} response The log file content.
	 */
	function downloadLogFile(response) {
		if (window.navigator.msSaveOrOpenBlob) { // If msSaveOrOpenBlob() is supported, then so is msSaveBlob().
			const blobObject = new Blob([response]);
			window.navigator.msSaveBlob( blobObject, 'login-customizer-log.txt' );
		} else {
			$("<a />", {
				"download": "login-customizer-log.txt",
				"href": "data:text/plain;charset=utf-8," +
				encodeURIComponent(response),
			}).appendTo("body")
			.click(function() {
				$(this).remove()
			})[0].click()
		}
	}

	/**
	 * Hide the "Log File Downloaded" message.
	 */
	function hideLogFileText() {
		$(".log-file-text").fadeOut()
	}

	  $( function() {

		$('.logincust-log-file').on('click', function(event) {

			event.preventDefault();

			$.ajax({

				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'logincust_help',
					security: logincust_js.log_nonce,

				},
				beforeSend: function() {
					$(".log-file-sniper").show();
				},
				success: function(response) {
					$(".log-file-sniper").hide();
					$(".log-file-text").show();

					downloadLogFile(response);
					setTimeout(hideLogFileText, 3000 );
				}
			});
		});
	});
})(jQuery); // This invokes the function above and allows us to use '$' in place of 'jQuery' in our code.
