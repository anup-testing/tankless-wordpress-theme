/**
 * Sizing estimator. Peak flow = sum of the fixtures running at once (GPM). Required BTU = GPM x 500 x temperature
 * rise (F) / efficiency.
 */
import { $, $$ } from '../../../blocks-shared/view-helpers';

const TARGET_C = 41; // About 105F delivered temperature, usual for showers and faucets.
const EFFICIENCY = 0.95; // Condensing gas unit.
const CIRCUMFERENCE = 2 * Math.PI * 80;
const MAX_PER_FIXTURE = 6;
const SIZES = [
	[
		120000,
		'Compact',
		'A compact unit or point-of-use heater may cover this. Common for condos and smaller homes.',
	],
	[
		160000,
		'Mid-size',
		'A mid-capacity whole-home unit (roughly 150–160k BTU) is a typical fit.',
	],
	[
		199000,
		'Whole-home',
		'A full-capacity residential unit (about 199k BTU) is likely needed. Gas line and meter capacity should be checked.',
	],
	[
		Infinity,
		'High demand',
		'This exceeds a single residential unit. Two units in cascade, or staggering use, is usually the answer.',
	],
];
const NOTHING = [
	0,
	'–',
	'Add the fixtures you run at the same time during your busiest moment.',
];

function initCalculator( root ) {
	const temperature = $( 'input[type="range"]', root );
	const bar = $( '.gauge .bar', root );

	if ( ! temperature || ! bar ) {
		return;
	}

	const output = ( name, value ) => {
		const element = $( `[data-out="${ name }"]`, root );

		if ( element ) {
			element.textContent = value;
		}
	};

	bar.style.strokeDasharray = CIRCUMFERENCE;

	const update = () => {
		const flow = $$( '.fixture', root ).reduce(
			( sum, fixture ) =>
				sum +
				parseFloat( fixture.dataset.gpm ) *
					parseInt( $( 'output', fixture ).value, 10 ),
			0
		);
		const inlet = parseInt( temperature.value, 10 );
		const rise = Math.round( ( TARGET_C - inlet ) * 1.8 );
		const btu = ( flow * 500 * rise ) / EFFICIENCY;
		const [ , size, description ] =
			flow === 0 ? NOTHING : SIZES.find( ( [ max ] ) => btu <= max );

		output( 'gpm', flow.toFixed( 1 ) );
		output( 'rise', rise );
		output( 'size', size );
		output( 'desc', description );
		output( 'inlet', `${ inlet }°C` );
		bar.style.strokeDashoffset =
			CIRCUMFERENCE * ( 1 - Math.min( flow / 10, 1 ) );
		const fill =
			( ( inlet - temperature.min ) /
				( temperature.max - temperature.min ) ) *
			100;
		temperature.style.setProperty( '--fill', `${ fill }%` );
	};

	root.addEventListener( 'click', ( event ) => {
		const step = event.target.closest( '[data-step]' );

		if ( ! step ) {
			return;
		}

		const field = $( 'output', step.closest( '.stepper' ) );
		const value = Math.max(
			0,
			Math.min(
				MAX_PER_FIXTURE,
				parseInt( field.value, 10 ) + parseInt( step.dataset.step, 10 )
			)
		);
		field.value = value;
		field.textContent = value;
		update();
	} );
	temperature.addEventListener( 'input', update );
	update();
}

$$( '.calc' ).forEach( initCalculator );
