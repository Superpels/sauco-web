/**
 * Lo que comparten los bloques: el registro de eventos y el permiso para moverse.
 */
import { store } from '@wordpress/interactivity';

const EVENTOS_VISIBLES = 6;
const UN_CUADRO = 1000 / 60;

const raiz = document.documentElement;
const reducir = window.matchMedia( '(prefers-reduced-motion: reduce)' );
const alCambiarMovimiento = new Set();
const avisar = () => alCambiarMovimiento.forEach( ( aviso ) => aviso() );
reducir.addEventListener( 'change', avisar );

const { state } = store( 'sauco/pagina', {
	state: {
		permiso: true,
		quieto: false,
		eventos: [],
		total: 0,
		get hayEventos() {
			return state.total > 0;
		},
	},
	actions: {
		alternarPermiso() {
			state.permiso = ! state.permiso;
			state.eventos = [];
			state.total = 0;
		},
		alternarMovimiento() {
			state.quieto = ! state.quieto;
			raiz.toggleAttribute( 'data-quieto', state.quieto );
			// Lo que esté a medias salta al final: así también llegan los leads en camino.
			document.getAnimations().forEach( ( animacion ) => animacion.finish() );
			avisar();
		},
	},
} );

/**
 * Indica si la página tiene que estar quieta: lo pide el sistema o el botón de parar.
 *
 * @return {boolean} Verdadero si no se puede animar nada.
 */
export const quieta = () => state.quieto || reducir.matches;

/**
 * Anota un evento. No sale del navegador, y sin permiso no se anota.
 *
 * @param {string} nombre  Nombre del evento, con la nomenclatura de GA4.
 * @param {string} detalle A qué se refiere.
 */
export function registrar( nombre, detalle ) {
	if ( ! state.permiso ) {
		return;
	}
	const segundos = ( window.performance.now() / 1000 ).toLocaleString(
		raiz.lang,
		{ minimumFractionDigits: 1, maximumFractionDigits: 1 }
	);
	state.total++;
	state.eventos = [
		...state.eventos,
		{ id: state.total, momento: `${ segundos } s`, nombre, detalle },
	].slice( -EVENTOS_VISIBLES );
}

/**
 * Llama a `paso` en cada fotograma mientras el elemento se vea y la página pueda moverse.
 *
 * @param {Element}                                elemento Elemento que se anima.
 * @param {(cuadros: number, ahora: number)=>void} paso     Recibe los fotogramas de 60 Hz transcurridos.
 * @param {()=>void}                               reposar  Deja el dibujo quieto cuando se pide parar.
 */
export function animar( elemento, paso, reposar ) {
	let visible = false;
	let peticion = 0;
	let anterior = 0;

	const cuadro = ( ahora ) => {
		// Tras una pausa no se intenta recuperar el tiempo perdido.
		const cuadros = Math.min( Math.max( ( ahora - anterior ) / UN_CUADRO, 0.2 ), 2.2 );
		anterior = ahora;
		peticion = window.requestAnimationFrame( cuadro );
		paso( cuadros, ahora );
	};
	const revisar = () => {
		const seguir = visible && ! quieta();
		if ( seguir && ! peticion ) {
			anterior = window.performance.now();
			peticion = window.requestAnimationFrame( cuadro );
		} else if ( ! seguir && peticion ) {
			window.cancelAnimationFrame( peticion );
			peticion = 0;
		}
	};

	new window.IntersectionObserver( ( entradas ) => {
		visible = entradas.at( -1 ).isIntersecting;
		revisar();
	} ).observe( elemento );
	alCambiarMovimiento.add( () => {
		revisar();
		if ( quieta() ) {
			reposar();
		}
	} );
}
