/* global Color */

jQuery(document).ready(function($) {

	// Turns a color into hex, or rgba() when it is partly transparent. It is attached to the picker instances of
	// this control only: overriding Color.prototype would also change WordPress's standard color pickers (which have
	// no opacity slider), and those could get stuck at 0% opacity so every color picked came out invisible.
	function alphaToString(remove_alpha) {
		if (remove_alpha === 'no-alpha') {
			return this.toCSS('rgba', '1').replace(/\s+/g, '');
		}
		if (this._alpha < 1) {
			return this.toCSS('rgba', this._alpha).replace(/\s+/g, '');
		}
		let hex = Number.parseInt(this._color, 10).toString(16);
		if (this.error) {
			return '';
		}
		if (hex.length < 6) {
			for (let i = 6 - hex.length - 1; i >= 0; i--) {
				hex = '0' + hex;
			}
		}
		return '#' + hex;
	}

	$('.logincust-color-control').each(function() {
		const $control = $(this);
		const value = $control.val().replace(/\s+/g, '');
		// Manage Palettes
		const palette_input = $control.attr('data-palette');
		let palette = '';
		if (palette_input === '0') {
			palette = false;
		} else if (palette_input === '1') {
			palette = true;
		} else {
			palette = $control.attr('data-palette').split(',');
		}
		// Show a value in the picker and slider without the picker saving its own version of it.
		let syncing = false;
		const showValue = function(value) {
			const match = String(value).replace(/\s+/g, '').match(/^rgba\(\d+,\d+,\d+,([^)]+)\)$/);
			const alpha = match ? Math.round(Number.parseFloat(match[1]) * 100) : 100;
			const shown = alpha <= 1 ? 100 : alpha;
			const $slider = $control.parents('.wp-picker-container:first').find('.slider-alpha');
			syncing = true;
			$control.wpColorPicker('color', value);
			$slider.slider('option', 'value', shown);
			$slider.find('.ui-slider-handle').text(shown);
			$control.data('a8cIris')._color._alpha = shown / 100;
			$control.val(value);
			syncing = false;
		};
		// The picker reads half-typed rgba() text as a solid color and writes it back over the box. Keep it away
		// from such text while typing and apply the finished value on "change"; bound before the picker so it runs first.
		$control.on('change keyup', function(e) {
			const typed = $control.val().replace(/\s+/g, '').toLowerCase();
			if (!/^r/.test(typed)) {
				// A typed hex color is solid, so the slider must not keep showing the old opacity.
				if ('change' === e.type && /^#([0-9a-f]{3}){1,2}$/.test(typed)) {
					const $slider = $control.parents('.wp-picker-container:first').find('.slider-alpha');
					$slider.slider('option', 'value', 100);
					$slider.find('.ui-slider-handle').text(100);
				}
				return;
			}
			e.stopImmediatePropagation();
			if ('change' !== e.type || !/^rgba\(\d+,\d+,\d+,(\d*\.)?\d+\)$/.test(typed)) {
				return;
			}
			showValue(typed);
			wp.customize($control.attr('data-customize-setting-link'), function(setting) {
				setting.set(typed);
			});
		});
		$control.wpColorPicker({ // change some things with the color picker
			change: function(event, ui) {
				// The picker creates a new color object every time a color is set, so attach the formatter again.
				ui.color.toString = alphaToString;
				// send ajax request to wp.customizer to enable Save & Publish button
				// Use the color the picker just reported: the text input is only updated after this callback runs,
				// so reading it here returned the previous color and left the setting one pick behind.
				const _new_value = alphaToString.call(ui.color);
				const key = $control.attr('data-customize-setting-link');
				if (!syncing) {
					wp.customize(key, function(obj) {
						obj.set(_new_value);
					});
				}
				// change the background color of our transparency container whenever a color is updated
				const $transparency = $control.parents('.wp-picker-container:first').find('.transparency');
				// we only want to show the color at 100% alpha
				$transparency.css('backgroundColor', alphaToString.call(ui.color, 'no-alpha'));
			},
			palettes: palette // remove the color palettes
		});
		const picker_iris = $control.data('a8cIris');
		if (picker_iris && picker_iris._color) {
			picker_iris._color.toString = alphaToString;
		}
		$('<div class="logincust-alpha-container"><div class="slider-alpha"></div><div class="transparency"></div></div>').appendTo($control.parents('.wp-picker-container'));
		const $alpha_slider = $control.parents('.wp-picker-container:first').find('.slider-alpha');
		// if in format RGBA - grab A channel value
		let alpha_val = '';
		if (value.match(/rgba\(\d+,\d+,\d+,([^)]+)\)/)) {
			alpha_val = Number.parseFloat(value.match(/rgba\(\d+,\d+,\d+,([^)]+)\)/)[1]) * 100;
			alpha_val = Math.round(alpha_val);
		} else {
			alpha_val = 100;
		}
		// A (nearly) transparent starting value, such as a default shadow of rgba(0,0,0,0), would make every color picked
		// afterwards almost invisible (the slider's minimum is 1%). Start the picker at full opacity instead.
		if (alpha_val <= 1) {
			alpha_val = 100;
			const start_iris = $control.data('a8cIris');
			if (start_iris && start_iris._color) {
				start_iris._color._alpha = 1;
			}
		}
		$alpha_slider.slider({
			slide: function(event, ui) {
				$(this).find('.ui-slider-handle').text(ui.value); // show value on slider handle
				// send ajax request to wp.customizer to enable Save & Publish button
				const _new_value = $control.val();
				const key = $control.attr('data-customize-setting-link');
				wp.customize(key, function(obj) {
					obj.set(_new_value);
				});
			},
			create: function() {
				const v = $(this).slider('value');
				$(this).find('.ui-slider-handle').text(v);
			},
			value: alpha_val,
			range: 'max',
			step: 1,
			min: 1,
			max: 100
		}); // slider
		// The "Default" button must restore the default including its opacity, not a solid hex version of it.
		const default_color = $control.attr('data-default-color');
		if (default_color) {
			$control.parents('.wp-picker-container:first').find('.wp-picker-default').on('click', function() {
				const match = default_color.replace(/\s+/g, '').match(/^rgba\(\d+,\d+,\d+,([^)]+)\)$/);
				const default_alpha = match ? Math.round(Number.parseFloat(match[1]) * 100) : 100;
				const slider_alpha = default_alpha <= 1 ? 100 : default_alpha;
				// Moving the slider overwrites the setting, so it goes first and the default is saved last.
				$alpha_slider.slider('value', slider_alpha);
				$alpha_slider.find('.ui-slider-handle').text(slider_alpha);
				$control.wpColorPicker('color', default_color);
				// A transparent default must not make the next color picked invisible.
				if (default_alpha <= 1) {
					$control.data('a8cIris')._color._alpha = 1;
				}
				wp.customize($control.attr('data-customize-setting-link'), function(obj) {
					obj.set(default_color);
				});
			});
		}
		$alpha_slider.slider().on('slidechange', function(event, ui) {
			const new_alpha_val = Number.parseFloat(ui.value);
			const iris = $control.data('a8cIris');
			const color_picker = $control.data('wpWpColorPicker');
			iris._color._alpha = new_alpha_val / 100;
			$control.val(iris._color.toString());
			color_picker.toggler.css({
				backgroundColor: $control.val()
			});
			// fix relationship between alpha slider and the 'side slider not updating.
			const get_val = $control.val();
			$($control).wpColorPicker('color', get_val);
		});
		// Keep the picker and slider in step when the value changes from outside (e.g. switching templates).
		wp.customize($control.attr('data-customize-setting-link'), function(setting) {
			setting.bind(function(new_value) {
				const wanted = String(new_value).replace(/\s+/g, '').toLowerCase();
				// Leave the text box alone while the user is typing in it.
				if (syncing || document.activeElement === $control[0] || !wanted || alphaToString.call($control.data('a8cIris')._color).toLowerCase() === wanted) {
					return;
				}
				showValue(new_value);
			});
		});
	}); // each

});
