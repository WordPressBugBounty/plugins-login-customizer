wp.customize.controlConstructor['o2-range-slider'] = wp.customize.Control.extend({

	ready: function() {
		'use strict';

		const control = this;
		const slider = control.container.find( '.o2-range-slider-range' );
		const output = control.container.find( '.o2-range-slider-value' );
		const maxattr = Number.parseInt( control.params.max, 10 );
		const minattr = Number.parseInt( control.params.min, 10 );
		const hasPercent = control.params.percent !== false;
		const buttonset = hasPercent ? Array.from( control.container.find( '.o2-range-slider-buttonset' ) ) : [];

		/**
		 * Split a stored value such as "84px" or "100%" into number and unit.
		 *
		 * @param {string} value Stored setting value.
		 * @return {{num: number, unit: string}} Parsed value.
		 */
		const parseValue = function( value ) {
			const str = String( value === undefined || value === null ? '' : value ).trim();
			const num = Number.parseInt( str, 10 );
			return {
				num: Number.isNaN( num ) ? 0 : num,
				unit: str.endsWith( '%' ) ? '%' : 'px',
			};
		};

		/**
		 * Min/max range allowed for a unit.
		 *
		 * @param {string} unit 'px' or '%'.
		 * @return {{min: number, max: number}} Range.
		 */
		const getRange = function( unit ) {
			return '%' === unit ? { min: 0, max: 100 } : { min: minattr, max: maxattr };
		};

		const clamp = function( num, unit ) {
			const range = getRange( unit );
			return Math.min( Math.max( num, range.min ), range.max );
		};

		/**
		 * Currently selected unit in the px/% switcher.
		 *
		 * @return {string} Unit.
		 */
		const getUnit = function() {
			if ( ! hasPercent ) {
				return 'px';
			}
			const checked = buttonset.find( function( button ) {
				return button.checked;
			});
			return checked ? checked.value : 'px';
		};

		/**
		 * Reflect a setting value in the slider, number field and unit switcher.
		 * Keeps the UI in sync when the value changes from outside the control
		 * (e.g. template switch or reset).
		 *
		 * @param {string} value Setting value.
		 */
		const syncUI = function( value ) {
			const parsed = parseValue( value );
			const range  = getRange( parsed.unit );

			if ( hasPercent ) {
				buttonset.forEach( function( button ) {
					button.checked = ( button.value === parsed.unit );
				});
			}

			slider[0].min = range.min;
			slider[0].max = range.max;
			slider[0].value = parsed.num;
			// Keep the number field limits in step with the unit (0-100 for %).
			output[0].min = range.min;
			output[0].max = range.max;

			// Don't overwrite the number field while the user is typing in it.
			if ( document.activeElement !== output[0] ) {
				output[0].value = parsed.num;
			}
		};

		syncUI( control.setting.get() );
		control.setting.bind( syncUI );

		slider[0].oninput = function() {
			control.setting.set( Number.parseInt( this.value, 10 ) + getUnit() );
		};

		output[0].oninput = function() {
			// While the field is temporarily empty (user cleared it to type a new value),
			// don't push an invalid value like "px" to the setting.
			const num = Number.parseInt( this.value, 10 );
			if ( Number.isNaN( num ) ) {
				return;
			}
			// Clamp typed values to the unit's range (e.g. 120% -> 100%, 3000px -> max).
			const unit = getUnit();
			control.setting.set( clamp( num, unit ) + unit );
		};

		// When leaving the field, restore the last valid (stored) value if it was left empty.
		output[0].onblur = function() {
			output[0].value = parseValue( control.setting.get() ).num;
		};

		if ( hasPercent ) {
			buttonset.forEach( function( button ) {
				button.onclick = function() {
					// Keep the number inside the new unit's range so the UI and the
					// applied value always match (e.g. 250px -> 100%, not 250%).
					const num = parseValue( control.setting.get() ).num;
					control.setting.set( clamp( num, button.value ) + button.value );
				};
			});
		}

		if ( control.params.default !== false ) {
			const reset = control.container.find( '.o2-range-reset-slider' );

			reset[0].onclick = function() {
				control.setting.set( control.params.default );
			};
		}
	}

});
