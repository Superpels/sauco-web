/**
 * Física de las bayas: círculos que caen, chocan entre sí y con las paredes.
 *
 * Funciones puras, sin DOM: las usan la animación y herramientas/generar-dibujos.mjs,
 * que calcula con ellas el montón en reposo que sirve WordPress.
 */

const GRAVEDAD = 0.5;
const VUELTAS = 4;

function chocar( a, b ) {
	const dx = b.x - a.x;
	const dy = b.y - a.y;
	const distancia = Math.hypot( dx, dy );
	const minima = a.r + b.r;
	if ( distancia === 0 || distancia >= minima ) {
		return;
	}
	const nx = dx / distancia;
	const ny = dy / distancia;
	const empuje = ( minima - distancia ) / 2;
	a.x -= nx * empuje;
	a.y -= ny * empuje;
	b.x += nx * empuje;
	b.y += ny * empuje;

	const velocidad = ( b.vx - a.vx ) * nx + ( b.vy - a.vy ) * ny;
	if ( velocidad < 0 ) {
		const impulso = velocidad * 0.6;
		a.vx += nx * impulso;
		a.vy += ny * impulso;
		b.vx -= nx * impulso;
		b.vy -= ny * impulso;
	}
}

function contener( b, { ancho, suelo } ) {
	if ( b.y > suelo - b.r ) {
		b.y = suelo - b.r;
		b.vy = Math.min( b.vy, b.vy * -0.25 );
		b.vx *= 0.96;
	}
	if ( b.x < b.r || b.x > ancho - b.r ) {
		b.x = Math.min( Math.max( b.x, b.r ), ancho - b.r );
		b.vx *= -0.4;
	}
}

/**
 * Avanza un paso.
 *
 * @param {{x: number, y: number, r: number, vx: number, vy: number}[]} monton  Bayas; se modifican.
 * @param {{ancho: number, suelo: number}}                              caja    Paredes y suelo.
 * @param {number}                                                      cuadros Tiempo, en fotogramas de 60 Hz.
 */
export function avanzar( monton, caja, cuadros = 1 ) {
	for ( const b of monton ) {
		b.vy += GRAVEDAD * cuadros;
		b.vx *= 0.992;
		b.x += b.vx * cuadros;
		b.y += b.vy * cuadros;
	}
	for ( let vuelta = 0; vuelta < VUELTAS; vuelta++ ) {
		for ( let i = 0; i < monton.length; i++ ) {
			for ( let j = i + 1; j < monton.length; j++ ) {
				chocar( monton[ i ], monton[ j ] );
			}
		}
		for ( const b of monton ) {
			contener( b, caja );
		}
	}
}
