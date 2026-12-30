/**
 * Las bayas del contacto: dan un salto al aparecer y se apartan del cursor.
 */
import { animar } from '@sauco/pagina';
import { avanzar } from '@sauco/bayas-fisica';

const ALCANCE = 46;
const SIN_CAMBIO = 0.2;
const CUADROS_PARA_DORMIR = 40;

/**
 * Pone en marcha el montón a partir del dibujo que ha servido WordPress.
 *
 * @param {Element} bloque Bloque sauco/bayas.
 */
export function animarBayas( bloque ) {
	const svg = bloque.querySelector( 'svg' );
	const { width: ancho, height: suelo } = svg.viewBox.baseVal;
	const dibujos = [ ...svg.querySelectorAll( 'use' ) ];
	const monton = dibujos.map( ( dibujo, i ) => {
		const { a, e, f } = dibujo.transform.baseVal.consolidate().matrix;
		return { x: e, y: f, r: a, vx: ( ( i % 5 ) - 2 ) * 0.8, vy: -6 - ( ( i * 7 ) % 6 ) };
	} );

	let cursor = null;
	let quietas = 0;

	const pintar = () =>
		monton.forEach( ( { x, y, r }, i ) =>
			dibujos[ i ].setAttribute(
				'transform',
				`translate(${ x.toFixed( 1 ) } ${ y.toFixed( 1 ) })scale(${ r })`
			)
		);

	const empujar = () => {
		for ( const b of monton ) {
			const dx = b.x - cursor.x;
			const dy = b.y - cursor.y;
			const distancia = Math.hypot( dx, dy ) || 1;
			const entra = b.r + ALCANCE - distancia;
			if ( entra > 0 ) {
				const nx = dx / distancia;
				const ny = dy / distancia;
				b.x += nx * entra * 0.5;
				b.y += ny * entra * 0.5;
				b.vx += nx * 1.6 + cursor.vx * 0.06;
				b.vy += ny * 1.6 + cursor.vy * 0.06;
			}
		}
		cursor.vx *= 0.7;
		cursor.vy *= 0.7;
	};

	// El dibujo no recibe el puntero, para no tapar los enlaces: se escucha en la sección.
	const seccion = bloque.closest( 'section' ) ?? bloque;
	seccion.addEventListener( 'pointermove', ( { clientX, clientY, pointerType } ) => {
		if ( pointerType !== 'mouse' ) {
			return;
		}
		const caja = svg.getBoundingClientRect();
		const escala = ancho / caja.width;
		const x = ( clientX - caja.left ) * escala;
		const y = ( clientY - caja.top ) * escala;
		const limitar = ( v ) => Math.min( Math.max( v, -50 ), 50 );
		cursor = {
			x,
			y,
			vx: cursor ? limitar( x - cursor.x ) : 0,
			vy: cursor ? limitar( y - cursor.y ) : 0,
		};
		quietas = 0;
	} );
	seccion.addEventListener( 'pointerleave', () => {
		cursor = null;
		quietas = 0;
	} );

	animar(
		bloque,
		( cuadros ) => {
			// Un montón en reposo no gasta batería: despierta con el cursor.
			if ( quietas > CUADROS_PARA_DORMIR ) {
				return;
			}
			const antes = monton.map( ( { x, y } ) => [ x, y ] );
			if ( cursor ) {
				empujar();
			}
			avanzar( monton, { ancho, suelo }, Math.min( cuadros, 1.4 ) );
			const cambio = Math.max(
				...monton.map( ( { x, y }, i ) =>
					Math.hypot( x - antes[ i ][ 0 ], y - antes[ i ][ 1 ] )
				)
			);
			quietas = cambio < SIN_CAMBIO ? quietas + 1 : 0;
			pintar();
		},
		() => {
			// Al parar se quedan donde iban a caer, no en el aire.
			for ( let i = 0; i < 200; i++ ) {
				avanzar( monton, { ancho, suelo } );
			}
			pintar();
		}
	);
}
