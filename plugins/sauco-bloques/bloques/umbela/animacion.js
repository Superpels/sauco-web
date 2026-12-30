/**
 * Movimiento de la umbela: el viento, el muelle de cada flor y los pétalos que caen.
 *
 * Todo se calcula en la pose clara. En oscuro es el CSS quien da la vuelta a la planta,
 * así que aquí solo hay que invertir el cursor y la gravedad.
 */
import { animar, quieta, registrar } from '@sauco/pagina';
import {
	GIRO_INICIAL,
	crearPlanta,
	curva,
	proyectar,
	tamano,
} from '@sauco/umbela-geometria';

const LADO = 900;
const ALCANCE = 150;
const MARGEN_DEL_CLIC = 60;
const MAX_PETALOS = 30;
// Safari solo deja abrir una pestaña durante el segundo que sigue al clic.
const ESPERA_PARA_ABRIR = 900;
const SVG = 'http://www.w3.org/2000/svg';

const raiz = document.documentElement;
const limitar = ( v, tope ) => Math.min( Math.max( v, -tope ), tope );
const enOscuro = () =>
	window.getComputedStyle( raiz ).getPropertyValue( '--flor' ).trim() === '0';

/**
 * Pone en marcha la planta que ha servido WordPress.
 *
 * @param {Element} bloque Bloque sauco/umbela.
 */
export function animarUmbela( bloque ) {
	const svg = bloque.querySelector( 'svg' );
	const planta = svg.querySelector( '.umbela__planta' );
	const etiqueta = bloque.querySelector( '.umbela__etiqueta' );
	const dibujos = [ ...planta.querySelectorAll( 'use' ) ];

	// La lista de webs que se lee en la página es también la fuente de los datos.
	const webs = [ ...bloque.querySelectorAll( '.umbela__lista li' ) ].map(
		( elemento ) => ( {
			nombre: elemento.textContent.trim(),
			nivel: Number( elemento.dataset.nivel ?? 1 ),
			enlace: elemento.querySelector( 'a' )?.href,
		} )
	);
	const { tallos, flores, ramas } = crearPlanta( webs );
	const trazos = [ ...planta.querySelectorAll( '.umbela__tallos path' ) ].map(
		( trazo ) => ( {
			trazo,
			grupo: tallos.filter(
				( { grosor } ) => String( grosor ) === trazo.getAttribute( 'stroke-width' )
			),
		} )
	);

	const muelles = flores.map( () => ( { x: 0, y: 0, vx: 0, vy: 0, escala: 1, espera: 0 } ) );
	const petalos = [];
	let destacada = flores.findIndex( ( { nivel } ) => nivel === 3 );
	let cursor = null;
	let apertura = 0;
	let objetivo = 0;
	let inclinacion = 0;
	let tiempo = 0;
	let giro = GIRO_INICIAL;

	const situarEtiqueta = ( [ x, y ], alto ) => {
		etiqueta.style.setProperty( '--x', ( x / LADO ).toFixed( 4 ) );
		etiqueta.style.setProperty( '--y', ( y / LADO ).toFixed( 4 ) );
		etiqueta.style.setProperty( '--alto', ( alto / LADO ).toFixed( 4 ) );
	};

	const pintar = () => {
		// Cada rama acompaña a la media de sus flores.
		const empuje = Array.from( { length: ramas }, () => ( { x: 0, y: 0, n: 0 } ) );
		flores.forEach( ( { rama }, i ) => {
			empuje[ rama ].x += muelles[ i ].x;
			empuje[ rama ].y += muelles[ i ].y;
			empuje[ rama ].n++;
		} );
		const situar = ( punto, rama, flor ) => {
			const [ x, y, z ] = proyectar( punto, giro );
			if ( flor !== undefined ) {
				return [ x + muelles[ flor ].x, y + muelles[ flor ].y, z ];
			}
			const { x: ex, y: ey, n } = empuje[ rama ] ?? { n: 0 };
			return n ? [ x + ( ex / n ) * 0.5, y + ( ey / n ) * 0.5, z ] : [ x, y, z ];
		};

		for ( const { trazo, grupo } of trazos ) {
			trazo.setAttribute(
				'd',
				grupo
					.map( ( t ) =>
						curva(
							situar( t.desde, t.ramaDesde ),
							situar( t.hasta, t.ramaHasta, t.flor )
						)
					)
					.join( '' )
			);
		}
		flores.forEach( ( flor, i ) => {
			const [ x, y, z ] = situar( flor.punto, undefined, i );
			const lado = tamano( flor, z );
			dibujos[ i ].setAttribute(
				'transform',
				`translate(${ x.toFixed( 1 ) } ${ y.toFixed( 1 ) })rotate(${ flor.giro.toFixed( 0 ) })scale(${ ( lado * muelles[ i ].escala ).toFixed( 2 ) })`
			);
			if ( i === destacada ) {
				situarEtiqueta( [ x, y ], lado * 0.9 );
			}
		} );
		for ( const { dibujo, vida, x, y, angulo, lado } of petalos ) {
			dibujo.setAttribute(
				'transform',
				`translate(${ x.toFixed( 1 ) } ${ y.toFixed( 1 ) })rotate(${ angulo.toFixed( 0 ) })scale(${ ( lado * Math.min( 1, vida * 2 ) ).toFixed( 2 ) })`
			);
		}
	};

	const moverFlores = ( cuadros ) => {
		flores.forEach( ( { punto }, i ) => {
			const m = muelles[ i ];
			const [ x, y ] = proyectar( punto, giro );
			let fx = -0.045 * m.x + Math.sin( tiempo / 1100 + x * 0.009 ) * 0.09;
			let fy = -0.045 * m.y + Math.cos( tiempo / 1400 + x * 0.007 ) * 0.04;
			if ( cursor ) {
				const dx = x + m.x - cursor.x;
				const dy = y + m.y - cursor.y;
				const distancia = Math.hypot( dx, dy ) || 1;
				if ( distancia < ALCANCE ) {
					const fuerza = 1 - distancia / ALCANCE;
					fx += ( dx / distancia ) * fuerza * 2.1 + cursor.vx * fuerza * 0.05;
					fy += ( dy / distancia ) * fuerza * 1.5 + cursor.vy * fuerza * 0.05;
				}
			}
			const freno = Math.pow( 0.9, cuadros );
			m.vx = ( m.vx + fx * cuadros ) * freno;
			m.vy = ( m.vy + fy * cuadros ) * freno;
			m.x += m.vx * cuadros;
			m.y += m.vy * cuadros;
			if ( m.espera > 0 ) {
				m.espera -= cuadros;
			} else {
				m.escala = Math.min( 1, m.escala + 0.022 * cuadros );
			}
		} );
		if ( cursor ) {
			cursor.vx *= 0.8;
			cursor.vy *= 0.8;
		}
	};

	const moverPetalos = ( cuadros ) => {
		for ( const p of petalos ) {
			p.vida -= 0.009 * cuadros;
			p.vy += p.gravedad * cuadros;
			p.vx *= 0.985;
			p.x += ( p.vx + Math.sin( tiempo / 260 + p.angulo ) * 0.6 ) * cuadros;
			p.y += p.vy * cuadros;
			p.angulo += p.vuelta * cuadros;
		}
		while ( petalos[ 0 ]?.vida <= 0 ) {
			petalos.shift().dibujo.remove();
		}
	};

	const deshojar = ( i ) => {
		const flor = flores[ i ];
		const [ x, y, z ] = proyectar( flor.punto, giro );
		const sentido = enOscuro() ? -1 : 1;
		for ( let k = 0; k < 5; k++ ) {
			const angulo = ( ( k * 72 - 90 + flor.giro ) * Math.PI ) / 180;
			const dibujo = document.createElementNS( SVG, 'use' );
			dibujo.setAttribute( 'href', '#umbela-petalo' );
			dibujo.setAttribute( 'class', 'umbela__petalo' );
			planta.append( dibujo );
			petalos.push( {
				dibujo,
				vida: 1,
				x: x + muelles[ i ].x,
				y: y + muelles[ i ].y,
				vx: Math.cos( angulo ) * 4,
				vy: Math.sin( angulo ) * 4 - 2 * sentido,
				gravedad: 0.11 * sentido,
				angulo: k * 72,
				vuelta: ( k - 2 ) * 1.6,
				lado: tamano( flor, z ),
			} );
		}
		while ( petalos.length > MAX_PETALOS ) {
			petalos.shift().dibujo.remove();
		}
		// Desaparece, espera un momento y vuelve a brotar.
		muelles[ i ].escala = 0;
		muelles[ i ].espera = 45;
	};

	const destacar = ( i ) => {
		if ( i < 0 || i === destacada ) {
			return;
		}
		dibujos[ destacada ].classList.remove( 'umbela__principal' );
		dibujos[ i ].classList.add( 'umbela__principal' );
		destacada = i;
		etiqueta.textContent = flores[ i ].nombre;
		if ( quieta() ) {
			pintar();
		}
	};

	const situarPuntero = ( { clientX, clientY } ) => {
		const caja = svg.getBoundingClientRect();
		const escala = LADO / caja.width;
		const y = ( clientY - caja.top ) * escala;
		return {
			x: ( clientX - caja.left ) * escala,
			y: enOscuro() ? LADO - y : y,
		};
	};

	svg.addEventListener( 'pointerover', ( { target } ) => {
		// Mientras una flor se deshoja, la etiqueta no salta a la que queda detrás.
		if ( ! apertura ) {
			destacar( dibujos.indexOf( target ) );
		}
	} );
	svg.addEventListener( 'click', ( evento ) => {
		// Las flores se apartan del cursor: cuenta la más cercana, no la que está justo debajo.
		const punto = situarPuntero( evento );
		const distancias = flores.map( ( flor, i ) => {
			const [ x, y ] = proyectar( flor.punto, giro );
			return Math.hypot( x + muelles[ i ].x - punto.x, y + muelles[ i ].y - punto.y );
		} );
		const i = distancias.indexOf( Math.min( ...distancias ) );
		if ( distancias[ i ] > MARGEN_DEL_CLIC ) {
			return;
		}
		destacar( i );
		registrar( 'select_content', flores[ i ].nombre );
		const { enlace } = flores[ i ];
		const abrir = () => {
			apertura = 0;
			if ( enlace ) {
				window.open( enlace, '_blank', 'noopener' );
			}
		};
		window.clearTimeout( apertura );
		if ( quieta() ) {
			abrir();
		} else {
			deshojar( i );
			apertura = window.setTimeout( abrir, ESPERA_PARA_ABRIR );
		}
	} );

	// Solo el ratón empuja las flores: en táctil el dedo está desplazando la página.
	bloque.addEventListener( 'pointermove', ( evento ) => {
		if ( evento.pointerType !== 'mouse' ) {
			return;
		}
		const { x, y } = situarPuntero( evento );
		objetivo = limitar( x / LADO - 0.5, 0.5 ) * 0.3;
		cursor = {
			x,
			y,
			vx: cursor ? limitar( x - cursor.x, 40 ) : 0,
			vy: cursor ? limitar( y - cursor.y, 40 ) : 0,
		};
	} );
	bloque.addEventListener( 'pointerleave', () => {
		cursor = null;
		objetivo = 0;
	} );

	animar(
		bloque,
		( cuadros ) => {
			tiempo += ( cuadros * 1000 ) / 60;
			inclinacion += ( objetivo - inclinacion ) * 0.05 * cuadros;
			giro = GIRO_INICIAL + Math.sin( tiempo / 5200 ) * 0.12 + inclinacion;
			moverFlores( cuadros );
			moverPetalos( cuadros );
			pintar();
		},
		() => {
			tiempo = 0;
			inclinacion = 0;
			giro = GIRO_INICIAL;
			muelles.forEach( ( m ) =>
				Object.assign( m, { x: 0, y: 0, vx: 0, vy: 0, escala: 1, espera: 0 } )
			);
			petalos.splice( 0 ).forEach( ( { dibujo } ) => dibujo.remove() );
			pintar();
		}
	);
}
