wp.customize.controlConstructor['o2-toggle'] = wp.customize.Control.extend({

	ready: function() {
		'use strict';

		const control = this;
		const button = control.container.find( '.o2-btn-toggle' );
		const checkbox = control.container.find( '.o2-toggle-checkbox' );

		button[0].onclick = function() {
			checkbox[0].checked = !checkbox[0].checked;
			control.setting.set( checkbox[0].checked );
		};

		// Keep the toggle UI in sync when the value changes from outside (e.g. template switch).
		control.setting.bind( function( value ) {
			checkbox[0].checked = !! value && '0' !== value;
		});
	}

});
