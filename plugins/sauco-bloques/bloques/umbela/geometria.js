/**
 * Geometría de la umbela: un tallo, 6 radios, 22 ramas y una flor por web, en 3D.
 *
 * Funciones puras, sin DOM: las usan la animación y herramientas/generar-dibujos.mjs,
 * que calcula con ellas la pose inicial que sirve WordPress.
 */

const ANGULO_AUREO = 2.39996;
const TAMANO_POR_NIVEL = [ 0, 33, 41, 52 ];

/** Giro de la pose inicial, en radianes. */
export const GIRO_INICIAL = 0.25;

/**
 * Coloca los tallos y las flores en el espacio.
 *
 * Cada tallo sabe de qué punto sale (`desde`, `ramaDesde`) y a cuál llega
 * (`hasta`, `ramaHasta`, `flor`), para poder moverlos juntos.
 *
 * @param {{nombre: string, nivel: number}[]} webs Webs, de más a menos destacada.
 * @return {{tallos: Object[], flores: Object[], ramas: number}} Planta.
 */
export function crearPlanta( webs ) {
	const base = [ 0, 0, 0 ];
	// El tallo es tan largo para que llegue al borde también en pantallas muy altas.
	const tallos = [ { desde: [ 0, -1700, 0 ], hasta: base, grosor: 10 } ];

	const centros = [ [ 0, 0 ] ];
	for ( let k = 0; k < 5; k++ ) {
		const angulo = k * 1.2566 + 0.4;
		centros.push( [ 255 * Math.cos( angulo ), 255 * Math.sin( angulo ) ] );
	}
	const radios = centros.map( ( [ x, z ] ) => [ x * 0.52, 150, z * 0.52 ] );
	radios.forEach( ( hasta ) => tallos.push( { desde: base, hasta, grosor: 6.5 } ) );

	const totalRamas = Math.ceil( webs.length / 3 );
	const ramas = [];
	const sitios = [];
	for ( let i = 0; i < totalRamas; i++ ) {
		const r = 355 * Math.sqrt( ( i + 0.35 ) / totalRamas );
		const x = r * Math.cos( i * ANGULO_AUREO );
		const z = r * Math.sin( i * ANGULO_AUREO );
		const distancias = centros.map( ( [ cx, cz ] ) => Math.hypot( cx - x, cz - z ) );
		const cercano = distancias.indexOf( Math.min( ...distancias ) );

		ramas.push( [ x * 0.9, 262 - r * 0.05, z * 0.9 ] );
		tallos.push( { desde: radios[ cercano ], hasta: ramas[ i ], ramaHasta: i, grosor: 3.8 } );

		for ( let k = 0; k < 3; k++ ) {
			const angulo = i * 1.7 + k * 2.094;
			const fx = x + 48 * Math.cos( angulo );
			const fz = z + 48 * Math.sin( angulo );
			const lejania = Math.hypot( fx, fz );
			sitios.push( { punto: [ fx, 352 - lejania * lejania * 0.00034, fz ], rama: i, lejania } );
		}
	}

	// Las más destacadas se reparten del centro hacia fuera; el resto rellena los huecos.
	const destacadas = webs.filter( ( { nivel } ) => nivel > 1 ).length;
	sitios.sort( ( a, b ) => a.lejania - b.lejania );
	webs.slice( 0, destacadas ).forEach( ( web, i ) => {
		sitios[ i * 4 ].web = web;
	} );
	sitios[ 0 ].punto[ 1 ] += 26;
	const resto = webs.slice( destacadas );
	sitios.filter( ( sitio ) => ! sitio.web ).forEach( ( sitio, i ) => {
		sitio.web = resto[ i ];
	} );

	// Se dibujan de atrás hacia delante, con la principal encima de todas.
	const flores = sitios
		.filter( ( sitio ) => sitio.web )
		.sort(
			( a, b ) =>
				( a.web.nivel === 3 ) - ( b.web.nivel === 3 ) ||
				a.punto[ 2 ] - b.punto[ 2 ]
		)
		.map( ( { punto, rama, web } ) => ( {
			...web,
			punto,
			rama,
			giro: ( punto[ 0 ] * 7 + punto[ 2 ] * 3 ) % 72,
		} ) );
	flores.forEach( ( { punto, rama }, i ) =>
		tallos.push( { desde: ramas[ rama ], ramaDesde: rama, hasta: punto, flor: i, grosor: 2 } )
	);

	return { tallos, flores, ramas: totalRamas };
}

/**
 * Proyecta un punto 3D en el lienzo de 900 × 900.
 *
 * @param {number[]} punto Punto [x, y, z].
 * @param {number}   giro  Giro de la planta, en radianes.
 * @return {number[]} Punto [x, y, profundidad].
 */
export function proyectar( [ px, py, pz ], giro ) {
	const cos = Math.cos( giro );
	const sen = Math.sin( giro );
	const z = pz * cos - px * sen;
	return [ 450 + px * cos + pz * sen, 640 - py * 0.92 + z * 0.44, z ];
}

/**
 * Curva de un tallo entre dos puntos ya proyectados.
 *
 * @param {number[]} a Origen.
 * @param {number[]} b Destino.
 * @return {string} Atributo `d`.
 */
export function curva( a, b ) {
	const n = ( valor ) => +valor.toFixed( 1 );
	const cx = a[ 0 ] + ( b[ 0 ] - a[ 0 ] ) * 0.72;
	const cy = a[ 1 ] + ( b[ 1 ] - a[ 1 ] ) * 0.38;
	return `M${ n( a[ 0 ] ) } ${ n( a[ 1 ] ) }Q${ n( cx ) } ${ n( cy ) } ${ n( b[ 0 ] ) } ${ n( b[ 1 ] ) }`;
}

/**
 * Tamaño de una flor: las cercanas se ven algo mayores.
 *
 * @param {{nivel: number}} flor        Flor.
 * @param {number}          profundidad Profundidad proyectada.
 * @return {number} Escala.
 */
export function tamano( { nivel }, profundidad ) {
	return TAMANO_POR_NIVEL[ nivel ] * ( 1 + profundidad / 1700 );
}
