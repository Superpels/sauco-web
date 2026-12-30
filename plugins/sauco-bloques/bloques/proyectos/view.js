import { getContext, getElement, store } from '@wordpress/interactivity';
import { quieta, registrar } from '@sauco/pagina';

/**
 * Polígono de 72 vértices alrededor del centro. Al tener todos los mismos vértices,
 * el navegador puede pasar de uno a otro.
 *
 * @param {(angulo: number)=>number} radio Distancia al centro en cada ángulo, en %.
 * @return {string} Valor de `clip-path`.
 */
const poligono = ( radio ) => {
	const vertices = Array.from( { length: 72 }, ( _, i ) => {
		const angulo = ( i * Math.PI ) / 36;
		const r = radio( angulo );
		return `${ ( 50 + r * Math.cos( angulo ) ).toFixed( 1 ) }% ${ ( 50 + r * Math.sin( angulo ) ).toFixed( 1 ) }%`;
	} );
	return `polygon(${ vertices.join() })`;
};
const petalos = ( angulo ) => Math.abs( Math.cos( 2.5 * angulo ) );

// Un capullo, una flor de cinco pétalos y el rectángulo entero.
const FLORACION = [
	{ clipPath: poligono( ( a ) => 3 + 3 * petalos( a ) ) },
	{ clipPath: poligono( ( a ) => 26 + 24 * petalos( a ) ), offset: 0.55 },
	{
		clipPath: poligono(
			( a ) => 50 / Math.max( Math.abs( Math.cos( a ) ), Math.abs( Math.sin( a ) ) )
		),
	},
];

let ultimoRegistrado = 0;

const { state, actions } = store( 'sauco/proyectos', {
	state: {
		get esElegido() {
			const { elegido, indice } = getContext();
			return elegido === indice;
		},
	},
	actions: {
		mostrar() {
			if ( state.esElegido ) {
				return;
			}
			const contexto = getContext();
			contexto.elegido = contexto.indice;
			if ( ! quieta() ) {
				getElement()
					.ref.closest( '.wp-block-sauco-proyectos' )
					.querySelectorAll( '.proyectos__imagen' )
					[ contexto.indice ].animate( FLORACION, {
						duration: 750,
						easing: 'cubic-bezier(.2,.7,.2,1)',
					} );
			}
		},
		// Pasar por encima enseña la captura; solo pulsar cuenta como elección.
		elegir() {
			actions.mostrar();
			const { indice } = getContext();
			if ( indice !== ultimoRegistrado ) {
				ultimoRegistrado = indice;
				registrar(
					'select_item',
					getElement().ref.querySelector( '.proyecto__nombre' ).textContent
				);
			}
		},
	},
} );
