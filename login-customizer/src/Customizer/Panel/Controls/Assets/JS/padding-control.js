wp.customize.controlConstructor['logincust-padding'] = wp.customize.Control.extend({

	ready: function() {
		'use strict';

		const control = this;
		const value = control.setting._value;
		let fields = control.container.find( 'input[type=number]' );
		const values = String( value ).trim().split( /\s+/ );
		fields = Array.from( fields );

		// Convert a stored/typed value to a safe integer (empty or invalid becomes 0).
		const toInt = function( val ) {
			const num = Number.parseInt( val, 10 );
			return Number.isNaN( num ) ? 0 : num;
		};

		if ( values.length === 1 ) {
			fields.forEach( function( field ) {
				field.value = toInt( values[0] );
			});
		} else if ( values.length === 2 ) {
			fields[0].value = toInt( values[0] );
			fields[1].value = toInt( values[1] );
			fields[2].value = toInt( values[0] );
			fields[3].value = toInt( values[1] );
		} else if ( values.length === 3 ) {
			fields[0].value = toInt( values[0] );
			fields[1].value = toInt( values[1] );
			fields[2].value = toInt( values[2] );
			fields[3].value = toInt( values[1] );
		} else if ( values.length === 4 ) {
			fields[0].value = toInt( values[0] );
			fields[1].value = toInt( values[1] );
			fields[2].value = toInt( values[2] );
			fields[3].value = toInt( values[3] );
		}

		fields.forEach( function( field ) {
			field.oninput = function() {
				// Empty fields are treated as 0 so the padding shorthand stays valid CSS.
				control.setting.set( fields.map( function( item ) {
					return toInt( item.value ) + 'px';
				}).join( ' ' ) );
			};

			// Show 0 instead of an empty box once the user leaves a cleared field.
			field.onblur = function() {
				if ( field.value === '' ) {
					field.value = 0;
				}
			};
		});

	}

});
