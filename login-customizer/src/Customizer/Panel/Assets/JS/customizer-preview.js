/* global logincust_script */

(function($) {
	$(document).ready(function () {

		// Bail if wp.customize.preview isn't available (e.g. inside the preview iframe).
		if ( 'undefined' === typeof wp || ! wp.customize || ! wp.customize.preview ) {
			return;
		}

		/*
		 * Switch to the /login-customizer/ page, where we can live-preview Customizer options.
		 */
		wp.customize.preview.bind('logincust-url-switcher', function (data) {
			// When the section is expanded, open the Login Customizer page.
			if (true === data.expanded) {
				wp.customize.preview.send('url', logincust_script.page);
			}
		});

		wp.customize.preview.bind('logincust-back-to-home', function (data) {
			wp.customize.preview.send('url', data.home_url);
		});


//
		// wp.customize('login_customizer_options[logincust_bg_color]', function (value) {
		// 	value.bind(function (newval) {
		// 		$("#customize-preview iframe")
		// 			.contents()
		// 			.find("body.login").url()
		// 	});
		// });



//-------------------------------------------- Live Preview background color ---------------------------
		wp.customize('login_customizer_options[logincust_bg_color]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("body.login")
					.css({ background: newval });
			});
		});
//Background Image
		wp.customize('login_customizer_options[logincust_bg_image]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("body.login").css({
						"background-image": "url(" + newval.toString() + ")",
					});
			});
		});

		wp.customize('login_customizer_options[logincust_bg_image_repeat]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("html>body.login")
				.css({
				  "background-repeat": newval,
				});
			});
		});

		var imageCustom = false;
		wp.customize('login_customizer_options[logincust_bg_image_size]', function (value) {
			value.bind(function (newval) {
				if (newval !== 'custom') {
					  $("#customize-preview iframe")
            .contents()
            .find("html>body.login")
            .css({
              "background-size": newval,
            });
					imageCustom = false;
				} else {
					imageCustom = true;
				}
			});
		});

		//Background position working
		wp.customize('login_customizer_options[logincust_bg_size]', function (value) {
			value.bind(function (newval) {
				if (imageCustom) {
					  $("#customize-preview iframe")
            .contents()
            .find("html>body.login")
            .css({
              "background-size": newval,
            });
				}
			});
		});

		var bgpx = wp.customize('login_customizer_options[logincust_bg_image_position_x]')._value;
		wp.customize('login_customizer_options[logincust_bg_image_position_x]', function (value) {
			value.bind(function (newval) {
				bgpx = newval;
				$("#customize-preview iframe")
				.contents()
				.find("html>body.login")
				.css({
				  "background-position":
				 bgpx + ' ' + bgpy, });
			});
		});

		var bgpy = wp.customize('login_customizer_options[logincust_bg_image_position_y]')._value;
		wp.customize('login_customizer_options[logincust_bg_image_position_y]', function (value) {
			value.bind(function (newval) {
				bgpy = newval;
				$("#customize-preview iframe")
				.contents()
				.find("html>body.login")
				.css({
					"background-position": bgpx + ' ' + bgpy,
				});
			});
			});

		wp.customize('login_customizer_options[logincust_logo_show]', function (value) {

			value.bind(function (newval) {
				showlogo = newval;
				if (showlogo === true) {
					$("#customize-preview iframe")
					.contents()
					.find('body.login div#login h1 a')
						.css({ "display": "none", });

				}
				if (showlogo === false) {
					$("#customize-preview iframe")
					.contents()
					.find('body.login div#login h1 a')
						.css({ 'display': 'block',});

				}
			});
		});

//-------------------------------------------- Live Preview Logo Section ---------------------------


		wp.customize('login_customizer_options[logincust_logo]', function (value) {
			value.bind(function (newval) {

				$("#customize-preview iframe")
					.contents()
					.find("body.login div#login h1 a")
					.css({
						"background-image": "url(" + newval.toString() + ")",
					});

			});

			});

		var logowidth = wp.customize('login_customizer_options[logincust_logo_width]')._value;
		wp.customize('login_customizer_options[logincust_logo_width]', function (value) {
			value.bind(function (newval) {
				logowidth = newval;

				$("#customize-preview iframe")
					.contents()
					.find("body.login div#login h1 a")
					.css({ 'width': newval });

				$("#customize-preview iframe")
					.contents()
					.find("body.login div#login h1 a")
					.css({ 'background-size': logowidth + ' ' + logoheight });
			});
		});

		var logoheight = wp.customize('login_customizer_options[logincust_logo_height]')._value;
		wp.customize('login_customizer_options[logincust_logo_height]', function (value) {
			value.bind(function (newval) {
				logoheight = newval;
				$("#customize-preview iframe")
				.contents()
				.find("body.login div#login h1 a")
				.css({ 'height': newval });

			$("#customize-preview iframe")
				.contents()
				.find("body.login div#login h1 a")
				.css({ 'background-size': logowidth + ' ' + logoheight })
			});
		});

		wp.customize('login_customizer_options[logincust_logo_padding]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("body.login div#login h1 a")
					.css({ 'padding-bottom': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_logo_link]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("body.login div#login h1 a").attr('href', newval ? String(newval) : 'https://wordpress.org/');
			});
		});


		wp.customize('login_customizer_options[logincust_form_bg_image]', function (value) {
			value.bind(function (newval) {
				value.bind(function (newval) {
					$("#customize-preview iframe")
						.contents()
						.find("#login form#loginform")
						.css({ 'background-image': 'url(' + newval.toString() + ')' });
				});

			});
		});

		wp.customize('login_customizer_options[logincust_form_bg_color]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
						.contents()
						.find("#login form#loginform")
					.css({ 'background-color': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_form_width]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
						.contents()
						.find("div#login")
					.css({ 'width': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_form_height]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
						.contents()
						.find("#login form#loginform")
						// "%" has no effect on min-height (parent has auto height), so treat it as % of screen height.
						.css({ 'min-height': String( newval ).replace( /%$/, 'vh' ) });
			});
		});

		wp.customize('login_customizer_options[logincust_form_padding]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
						.contents()
						.find("#login form#loginform")
						.css({ 'padding': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_form_radius]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("#login form#loginform")
				.css({ 'border-radius': newval });
			});
		});

		var formshadowspread = wp.customize('login_customizer_options[logincust_form_shadow_spread]')._value;
		wp.customize('login_customizer_options[logincust_form_shadow_spread]', function (value) {
			value.bind(function (newval) {
				formshadowspread = newval;
				$("#customize-preview iframe")
				.contents()
				.find("#login form#loginform")
				.css({ 'box-shadow': '0 1px ' + formshadowspread + ' ' + formshadow });
			});
		});

		var formshadow = wp.customize('login_customizer_options[logincust_form_shadow]')._value;
		wp.customize('login_customizer_options[logincust_form_shadow]', function (value) {
			value.bind(function (newval) {
				formshadow = newval;
				$("#customize-preview iframe")
				.contents()
				.find("#login form#loginform")
				.css({ 'box-shadow': '0 1px ' + formshadowspread + ' ' + formshadow });
			});
		});
//-------------------------------------------- Live Preview Others Section ---------------------------
		wp.customize('login_customizer_options[logincust_field_remember_me]', function (value) {
			value.bind(function (newval) {
				if (newval === true) {
					$("#customize-preview iframe")
					.contents()
					.find("#login form .forgetmenot")
						.css({ 'display': 'none' });
				} else {
					$("#customize-preview iframe")
					.contents()
					.find("#login form .forgetmenot")
						.css({ 'display': 'inline' });


						$("#customize-preview iframe")
						.contents()
						.find("#login form#loginform")
							.css({ 'padding': '28px 27px 73px 28px' });



				}
			});
		});

		/**
		 * Rebuild the #nav links (Register | Lost your password?) in the preview
		 * based on the "Disable Register" / "Disable Lost Password" toggles.
		 * The #nav element lives inside the preview iframe, so it must be looked up there.
		 */
		function logincustUpdateNavLinks() {
			var nav = $("#customize-preview iframe").contents().find("#nav");
			if ( ! nav.length ) {
				return;
			}

			var links = nav.data( 'logincustLinks' );
			if ( ! links ) {
				links = nav.find( 'a' ).toArray();
				nav.data( 'logincustLinks', links );
			}

			// A toggle's setting is only registered when its option is shown (e.g. "Disable Register
			// Link?" needs "Anyone can register"), so check it exists before reading it.
			var isOn = function ( id ) {
				return wp.customize.has( id ) && !! wp.customize( id )();
			};

			var hideRegister = isOn( 'login_customizer_options[logincust_field_register_link]' );
			var hideLostPass = isOn( 'login_customizer_options[logincust_field_lost_password]' );

			var visible = links.filter( function ( link ) {
				var href = link.getAttribute( 'href' ) || '';
				// Match on the core classes first so filtered URLs (e.g. WooCommerce) still work.
				if ( link.classList.contains( 'wp-login-lost-password' ) || href.indexOf( 'lostpassword' ) !== -1 ) {
					return ! hideLostPass;
				}
				if ( link.classList.contains( 'wp-login-register' ) || href.indexOf( 'register' ) !== -1 ) {
					return ! hideRegister;
				}
				return true;
			});

			nav.empty();
			visible.forEach( function ( link, i ) {
				if ( i > 0 ) {
					nav.append( nav[0].ownerDocument.createTextNode( ' | ' ) );
				}
				// Override the saved-state CSS (Custom_Code.php) that hides the link until the page is reloaded.
				link.style.setProperty( 'display', 'inline', 'important' );
				nav.append( link );
			});
			nav.css( { 'display': visible.length ? '' : 'none' } );
		}

		wp.customize('login_customizer_options[logincust_field_register_link]', function (value) {
			value.bind( logincustUpdateNavLinks );
		});

		wp.customize('login_customizer_options[logincust_privacy_policy_link]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find(".login .privacy-policy-page-link")
					.css({ 'display': newval ? 'none' : 'block' });
			});
		});

		wp.customize('login_customizer_options[logincust_field_lost_password]', function (value) {
			value.bind( logincustUpdateNavLinks );
		});
//-------------------------------------------- Live Preview Fields Section ---------------------------

		wp.customize('login_customizer_options[logincust_field_width]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({ 'width': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_field_font_size]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({ 'font-size': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_field_border_width]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({'border-width': newval});
			});
		});

		wp.customize('login_customizer_options[logincust_field_border_color]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({'border-color': newval});
			});
		});

		wp.customize('login_customizer_options[logincust_field_radius]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({'border-radius': newval});
			});
		});

		wp.customize('login_customizer_options[logincust_field_box_shadow]', function (value) {
			value.bind(function (newval) {
				if (newval === true) {
					$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
						.css({ 'box-shadow': 'unset' });
				} else {
					$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
						.css({ 'box-shadow': '0 0 0 transparent' });
				}
			});
		});

		wp.customize('login_customizer_options[logincust_field_margin]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({'margin': newval});
				// Keep the show/hide password button centered on the field.
				var marginParts = String( newval ).trim().split( /\s+/ );
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .wp-pwd .wp-hide-pw")
					.css({ 'top': marginParts[0] || '0', 'bottom': marginParts[2] || '16px', 'height': 'auto', 'min-height': '0', 'display': 'flex', 'align-items': 'center', 'justify-content': 'center' });
			});
		});

		wp.customize('login_customizer_options[logincust_field_padding]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({ 'padding': newval });
				// Keep room for the show/hide password button, as the login page does.
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .wp-pwd input.password-input")
					.css({ 'padding-right': '2.5rem' });
			});
		});

		wp.customize('login_customizer_options[logincust_field_bg]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({'background-color': newval});
			});
		});

		wp.customize('login_customizer_options[logincust_field_color]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .input")
					.css({'color': newval});
			});
		});

		wp.customize('login_customizer_options[logincust_field_label]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform label")
					.css({ 'color': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_field_label_font_size]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform label")
					.css({ 'font-size': newval });

				$("#customize-preview iframe")
					.contents()
					.find("#login form#loginform .forgetmenot label")
					.css({ 'font-size': (parseInt(newval) - 2 + 'px')});
			});
		});
//-------------------------------------------- Live Preview Buttons Section ---------------------------


		var buttonbg = wp.customize('login_customizer_options[logincust_button_bg]')._value;
		wp.customize('login_customizer_options[logincust_button_bg]', function (value) {
			value.bind(function (newval) {
				buttonbg = newval;
					$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
						.css({ 'background-color': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_button_hover_bg]', function (value) {
			value.bind(function (newval) {

				$("#customize-preview iframe")
					.contents()
					.find('#login form .submit .button').hover(function () {
						$(this).css({ 'background-color': newval });
				}, function () {
							$(this).css({ 'background-color': buttonbg });
				});
			});
		});

		var customSize = wp.customize('login_customizer_options[logincust_button_height_width]')._value;
		var customWidth = wp.customize('login_customizer_options[logincust_button_width_size]')._value;
		var customHeight = wp.customize('login_customizer_options[logincust_button_height_size]')._value;
		wp.customize('login_customizer_options[logincust_button_height_width]', function (value) {
			value.bind(function (newval) {
				customSize = newval;
				if (customSize === 'auto') {
					$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
						.css({'width': 'auto'});
					$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
						.css({'height': 'auto'});
				} else if (customSize === 'custom') {
					// Read the current values; the width/height may have changed while the size was "auto".
					customWidth = wp.customize('login_customizer_options[logincust_button_width_size]')();
					customHeight = wp.customize('login_customizer_options[logincust_button_height_size]')();
					$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
						.css({'width': customWidth, 'min-width': 'max-content'});
					$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
						.css({'height': customHeight});
				}
			});
		});


		var logincust_logo_show = wp.customize('login_customizer_options[logincust_logo_show]')._value;




		wp.customize('login_customizer_options[logincust_button_width_size]', function (value) {
			value.bind(function (newval) {
				if (customSize === 'custom') {
					customWidth = newval;
					$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
						.css({ 'width': newval });
				}
			});
		});

		wp.customize('login_customizer_options[logincust_button_height_size]', function (value) {
			value.bind(function (newval) {
				if (customSize === 'custom') {
					customHeight = newval;
					$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
						.css({ 'height': newval });
				}
			});
		});

		wp.customize('login_customizer_options[logincust_button_font_size]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find("#login form .submit .button")
					.css({ 'font-size': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_button_color]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'color': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_button_padding]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'padding': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_button_border_width]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'border-width': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_button_border_radius]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'border-radius': newval });
			});
		});

		var buttoncolor = wp.customize('login_customizer_options[logincust_button_border]')._value;
		wp.customize('login_customizer_options[logincust_button_border]', function (value) {
			value.bind(function (newval) {
				buttoncolor = newval;
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'border-color': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_button_hover_border]', function (value) {
			value.bind(function (newval) {


				$("#customize-preview iframe")
					.contents()
					.find('#login form .submit .button').hover(function () {
						$(this).css({ 'border-color': newval });
					}, function () {
						$(this).css({ 'border-color': buttoncolor });

				});
			});
		});

		// Same rule as the frontend: a picked color shows even at spread 0; a spread above 0 falls back to a default color.
		function buttonBoxShadow() {
			var spread = parseFloat( buttonshadowspread ) || 0;
			var color = String( buttonshadow || '' ).replace( /\s/g, '' );
			var clear = ( '' === color || 'transparent' === color || /^rgba\(\d+,\d+,\d+,0*\.?0*\)$/.test( color ) );
			if ( clear && spread > 0 ) {
				color = 'rgba(0,0,0,0.25)';
				clear = false;
			}
			return clear ? 'none' : '0 1px ' + ( buttonshadowspread || '0px' ) + ' ' + color;
		}

		var buttonshadowspread = wp.customize('login_customizer_options[logincust_button_shadow_spread]')._value;
		wp.customize('login_customizer_options[logincust_button_shadow_spread]', function (value) {
			value.bind(function (newval) {
				buttonshadowspread = newval;
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'box-shadow': buttonBoxShadow() });
			});
		});

		var buttonshadow = wp.customize('login_customizer_options[logincust_button_shadow]')._value;
		wp.customize('login_customizer_options[logincust_button_shadow]', function (value) {
			value.bind(function (newval) {
				buttonshadow = newval;
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'box-shadow': buttonBoxShadow() });
			});
		});

		wp.customize('login_customizer_options[logincust_button_text_shadow]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find("#login form .submit .button")
					.css({ 'text-shadow': newval ? '0 -1px 1px ' + newval + ',1px 0 1px ' + newval + ',0 1px 1px ' + newval + ',-1px 0 1px ' + newval : 'none' });
			});
		});
		wp.customize('login_customizer_options[logincust_field_back_blog]', function (value) {
			value.bind(function (newval) {
				if (newval) {
					$("#customize-preview iframe")
				.contents()
				.find(".login #backtoblog")
						.css({ 'display': 'none' });
				} else {
					$("#customize-preview iframe")
					.contents()
					.find(".login #backtoblog")
							.css({ 'display': 'block' });
				}
			});
		});
//-------------------------------------------- Live Preview Other Section Font styling ---------------------------
		wp.customize('login_customizer_options[logincust_other_font_size]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
				.contents()
				.find(".login #nav")
					.css({ 'font-size': newval });

				$("#customize-preview iframe")
				.contents()
				.find(".login #nav a")
				.css({ 'font-size': newval });

				$("#customize-preview iframe")
				.contents()
				.find(".login #backtoblog a")
					.css({ 'font-size': newval });

			});
		});

		var othercolor = wp.customize('login_customizer_options[logincust_other_color]')._value;
		wp.customize('login_customizer_options[logincust_other_color]', function (value) {
			value.bind(function (newval) {
				othercolor = newval;
				$("#customize-preview iframe")
				.contents()
				.find(".login #backtoblog a")
					.css({ 'color': newval });

					$("#customize-preview iframe")
				.contents()
				.find(".login #nav")
					.css({ 'color': newval });

				$("#customize-preview iframe")
				.contents()
				.find(".login #nav a")
				.css({ 'color': newval });

				$("#customize-preview iframe")
				.contents()
				.find(".privacy-policy-page-link a")
				.css({ 'color': newval });

				$("#customize-preview iframe")
				.contents()
				.find(".language-switcher label, .language-switcher label .dashicons")
				.css({ 'color': newval });

				$("#customize-preview iframe")
				.contents()
				.find(".language-switcher .button")
				.css({ 'color': newval, 'border-color': newval });
			});
		});

		wp.customize('login_customizer_options[logincust_other_color_hover]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find('.login #backtoblog a, .login .privacy-policy-page-link a').hover(function () {
						$(this).css({ 'color': newval });
					}, function () {
						$(this).css({ 'color': othercolor });
					});


					$("#customize-preview iframe")
					.contents()
					.find('.login #nav a, .login .privacy-policy-page-link a').hover(function () {
						$(this).css({ 'color': newval });
					}, function () {
						$(this).css({ 'color': othercolor });

			});
			});
		});

		// Hide Labels: toggle the body class that the screen-reader-text rule in Custom_Code.php is scoped to.
		wp.customize('login_customizer_options[logincust_hide_placeholder]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe")
					.contents()
					.find('body.login')
					.toggleClass('logincust-hide-labels', !! newval);
			});
		});

		// Placeholder Text for login , Register and lost password form fields

		wp.customize('login_customizer_options[logincust_uname_email_login]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe").contents().find('#login #user_login').attr('placeholder', newval);
			});
		});

		wp.customize('login_customizer_options[logincust_pass_reg_login]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe").contents().find('#login #user_pass, #registerform #logincust-reg-pass').attr('placeholder', newval);
			});
		});

		wp.customize('login_customizer_options[logincust_uname_register]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe").contents().find('#registerform #user_login').attr('placeholder', newval);
			});
		});

		wp.customize('login_customizer_options[logincust_email_reg]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe").contents().find('#registerform #user_email').attr('placeholder', newval);
			});
		});

		wp.customize('login_customizer_options[logincust_reg_confirm_pass]', function (value) {
			value.bind(function (newval) {
				$("#customize-preview iframe").contents().find('#registerform #logincust-reg-pass-2').attr('placeholder', newval);
			});
		});

	});
})(jQuery);