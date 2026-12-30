import { getContext, getElement, store } from '@wordpress/interactivity';
import { quieta, registrar } from '@sauco/pagina';

const PUNTOS = 24;
let leads = 0;

/**
 * Lleva un punto a lo largo de una línea del diagrama.
 *
 * La línea se estira con la página, así que se mide en cada envío. Se anima con
 * `transform` para no obligar al navegador a recalcular la página.
 *
 * @param {SVGPathElement} linea Línea que sigue.
 * @param {Element}        punto Punto que se mueve.
 * @return {Promise} Termina cuando el punto llega.
 */
function recorrer( linea, punto ) {
	const { width, height } = linea.ownerSVGElement.getBoundingClientRect();
	const total = linea.getTotalLength();
	const cuadros = Array.from( { length: PUNTOS + 1 }, ( _, i ) => {
		const { x, y } = linea.getPointAtLength( ( total * i ) / PUNTOS );
		return {
			opacity: 1,
			transform: `translate(${ ( x * width ) / 400 }px,${ ( y * height ) / 300 }px)`,
		};
	} );
	return punto.animate( cuadros, {
		duration: 950,
		easing: 'cubic-bezier(.5,0,.3,1)',
	} ).finished;
}

const { state } = store( 'sauco/integraciones', {
	actions: {
		*enviar() {
			const { origen } = getContext();
			const bloque = getElement().ref.closest( '.wp-block-sauco-integraciones' );
			state.envio = state.envios[ origen ];
			registrar( 'generate_lead', origen );

			if ( ! quieta() ) {
				// Cada envío lleva su punto: se pueden lanzar varios a la vez.
				const molde = bloque.querySelector( '.integraciones__lead' );
				const punto = molde.cloneNode();
				molde.after( punto );
				yield recorrer( bloque.querySelector( `[data-origen="${ origen }"]` ), punto );
				punto.remove();
			}
			// Se vuelve a preguntar: la página puede haberse parado con el lead en camino.
			if ( ! quieta() ) {
				bloque.querySelector( '.integraciones__crm' ).animate(
					{ transform: [ 'scale(1)', 'scale(1.09)', 'scale(1)' ] },
					{ duration: 420, easing: 'ease-out' }
				);
			}

			leads++;
			state.textoLeads =
				leads === 1
					? state.textos.uno
					: state.textos.varios.replace( '%d', leads );
		},
	},
} );
