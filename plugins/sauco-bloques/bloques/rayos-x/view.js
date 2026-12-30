import { getConfig, getElement, store } from '@wordpress/interactivity';
import { registrar } from '@sauco/pagina';

const raiz = document.documentElement;
const enIdioma = ( numero, decimales = 0 ) =>
	numero.toLocaleString( raiz.lang, {
		minimumFractionDigits: decimales,
		maximumFractionDigits: decimales,
	} );

/**
 * Luminancia relativa de un color, según WCAG.
 *
 * @param {string} color Color ya calculado por el navegador: `rgb(…)`.
 * @return {number} De 0 (negro) a 1 (blanco).
 */
function luminancia( color ) {
	const [ r, g, b ] = color
		.match( /[\d.]+/g )
		.slice( 0, 3 )
		.map( ( valor ) => valor / 255 )
		.map( ( v ) => ( v <= 0.04045 ? v / 12.92 : ( ( v + 0.055 ) / 1.055 ) ** 2.4 ) );
	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

function contrasteDelTexto() {
	const { color, backgroundColor } = window.getComputedStyle( document.body );
	const [ claro, oscuro ] = [ luminancia( color ), luminancia( backgroundColor ) ].sort(
		( a, b ) => b - a
	);
	return `${ enIdioma( ( claro + 0.05 ) / ( oscuro + 0.05 ), 1 ) }:1`;
}

// Todo guion que no sea del núcleo de WordPress ni de esta web cuenta como librería externa.
const hayLibrerias = () =>
	window.performance
		.getEntriesByType( 'resource' )
		.map( ( { name } ) => new URL( name ) )
		.some(
			( { origin, pathname } ) =>
				/\.m?js$/.test( pathname ) &&
				( origin !== window.location.origin ||
					! /\/(wp-includes|plugins\/sauco-bloques)\//.test( pathname ) )
		);

function ponerNotas( notas ) {
	for ( const [ id, [ bloque, explicacion ] ] of Object.entries( notas ) ) {
		const nombre = document.createElement( 'b' );
		nombre.textContent = bloque;
		const nota = document.createElement( 'p' );
		nota.className = 'rayos-x__nota';
		nota.append( nombre, ' ', explicacion );
		document.getElementById( id )?.append( nota );
	}
}

const { state } = store( 'sauco/rayos-x', {
	actions: {
		alternar() {
			const panel = getElement().ref.nextElementSibling;
			state.activo = ! state.activo;
			registrar( 'rayos_x', state.activo ? 'abrir' : 'cerrar' );
			raiz.toggleAttribute( 'data-rayos-x', state.activo );
			panel.togglePopover( state.activo );

			if ( ! state.activo ) {
				document.querySelectorAll( '.rayos-x__nota' ).forEach( ( nota ) => nota.remove() );
				return;
			}
			medir();
			window.requestAnimationFrame( contarFotogramas );
			ponerNotas( getConfig().notas );
		},
	},
} );

function medir() {
	state.elementos = enIdioma( document.querySelectorAll( '*' ).length );
	state.contraste = contrasteDelTexto();
	state.hayLibrerias = hayLibrerias();
}

let cuenta = 0;
let desde = 0;

function contarFotogramas( ahora ) {
	if ( ! state.activo ) {
		desde = 0;
		return;
	}
	if ( ! desde ) {
		desde = ahora;
		cuenta = 0;
	} else if ( ahora - desde >= 1000 ) {
		state.fotogramas = enIdioma( ( cuenta * 1000 ) / ( ahora - desde ) );
		medir();
		desde = ahora;
		cuenta = 0;
	}
	cuenta++;
	window.requestAnimationFrame( contarFotogramas );
}
