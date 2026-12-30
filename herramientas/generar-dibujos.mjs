/**
 * Genera los SVG que WordPress sirve ya dibujados: umbela, embudo y bayas.
 *
 * Uso: npm run dibujos. El resultado se guarda en el repositorio; solo hay que
 * repetirlo si cambian las webs (webs.json) o la geometría.
 */
import { readFile, writeFile } from 'node:fs/promises';
import {
	GIRO_INICIAL,
	crearPlanta,
	curva,
	proyectar,
	tamano,
} from '../plugins/sauco-bloques/bloques/umbela/geometria.js';
import { avanzar } from '../plugins/sauco-bloques/bloques/bayas/fisica.js';

const BLOQUES = new URL( '../plugins/sauco-bloques/bloques/', import.meta.url );
const n = ( valor, decimales = 1 ) => +valor.toFixed( decimales );

/** Cinco pétalos de radio 1. */
const PETALOS = Array.from( { length: 5 }, ( _, k ) => {
	const angulo = ( ( k * 72 - 90 ) * Math.PI ) / 180;
	const p = ( r, giro ) =>
		`${ n( r * Math.cos( angulo + giro ), 3 ) } ${ n( r * Math.sin( angulo + giro ), 3 ) }`;
	return `M0 0C${ p( 0.5, -0.95 ) } ${ p( 1.06, -0.62 ) } ${ p( 1, -0.06 ) }Q${ p( 0.93, 0 ) } ${ p( 1, 0.06 ) }C${ p( 1.06, 0.62 ) } ${ p( 0.5, 0.95 ) } 0 0Z`;
} ).join( '' );

/** El primero, suelto: es el que cae al deshojar una flor. */
const UN_PETALO = PETALOS.slice( 0, PETALOS.indexOf( 'Z' ) + 1 );

/** Cinco estambres: puntos dibujados como trazos de longitud cero. */
const ESTAMBRES = Array.from( { length: 5 }, ( _, k ) => {
	const angulo = ( ( k * 72 - 54 ) * Math.PI ) / 180;
	return `M${ n( 0.42 * Math.cos( angulo ), 3 ) } ${ n( 0.42 * Math.sin( angulo ), 3 ) }h0`;
} ).join( '' );

const REFLEJO = 'M-.42-.12A.44.44 0 0 1-.05-.46';

async function umbela() {
	const webs = JSON.parse( await readFile( new URL( 'umbela/webs.json', BLOQUES ) ) );
	const { tallos, flores } = crearPlanta( webs );
	const ver = ( punto ) => proyectar( punto, GIRO_INICIAL );

	// Un trazo por grosor en vez de uno por tallo.
	const porGrosor = Map.groupBy( tallos, ( { grosor } ) => grosor );
	const trazos = [ ...porGrosor ].map(
		( [ grosor, grupo ] ) =>
			`<path stroke-width="${ grosor }" d="${ grupo.map( ( t ) => curva( ver( t.desde ), ver( t.hasta ) ) ).join( '' ) }"/>`
	);
	const usos = flores.map( ( flor ) => {
		const [ x, y, z ] = ver( flor.punto );
		let clase = '';
		if ( flor.nivel === 3 ) {
			clase = ' class="umbela__principal"';
		} else if ( flor.punto[ 2 ] < -90 ) {
			clase = ' class="umbela__lejos"';
		}
		return `<use href="#umbela-flor"${ clase } transform="translate(${ n( x ) } ${ n( y ) })rotate(${ n( flor.giro, 0 ) })scale(${ n( tamano( flor, z ) ) })"/>`;
	} );

	await writeFile(
		new URL( 'umbela/planta.svg', BLOQUES ),
		`<defs><path id="umbela-petalo" d="${ UN_PETALO }"/><g id="umbela-flor"><g class="umbela__flor"><path class="umbela__petalos" d="${ PETALOS }"/><path class="umbela__estambres" d="${ ESTAMBRES }"/><circle class="umbela__centro" r=".13"/></g><g class="umbela__baya"><circle class="umbela__piel" r=".72"/><path class="umbela__reflejo" d="${ REFLEJO }"/></g></g></defs>
<g class="umbela__planta"><g class="umbela__tallos">${ trazos.join( '' ) }</g>
${ usos.join( '\n' ) }</g>
`
	);
}

async function embudo() {
	let semilla = 7;
	const azar = () => ( semilla = ( semilla * 16807 ) % 2147483647 ) / 2147483647;
	const puntos = [];
	for ( let i = 0; i < 46; i++ ) {
		const alto = 98 * Math.pow( 1 - i / 50, 1.7 ) + 5;
		const cuantos = Math.max( 1, Math.round( alto / 8.5 ) );
		for ( let k = 0; k < cuantos; k++ ) {
			const centro = cuantos === 1 ? 0 : ( k / ( cuantos - 1 ) - 0.5 ) * 2 * alto;
			puntos.push( {
				x: 10 + i * 23 + azar() * 9,
				y: 125 + centro + ( azar() - 0.5 ) * 8,
				radio: 2.6 + azar() * 1.8,
			} );
		}
	}
	const porGrosor = Map.groupBy( puntos, ( { radio } ) => Math.round( radio * 2 ) );
	const trazos = [ ...porGrosor ].map(
		( [ grosor, grupo ] ) =>
			`<path stroke-width="${ grosor }" d="${ grupo.map( ( { x, y } ) => `M${ n( x, 0 ) } ${ n( y, 0 ) }h0` ).join( '' ) }"/>`
	);
	const conversiones = [ [ 1096, 122, 25 ], [ 1160, 134, 31 ], [ 1238, 120, 40 ] ].map(
		( [ x, y, escala ], i ) =>
			`<use href="#embudo-flor" transform="translate(${ x } ${ y })rotate(${ i * 25 })scale(${ escala })"/>`
	);
	await writeFile(
		new URL( 'embudo/dibujo.svg', BLOQUES ),
		`<defs><g id="embudo-flor"><g class="embudo__flor"><path class="embudo__petalos" d="${ PETALOS }"/><circle class="embudo__centro" r=".2"/></g><g class="embudo__baya"><circle class="embudo__piel" r=".75"/><path class="embudo__reflejo" d="${ REFLEJO }"/></g></g></defs>
<g class="embudo__visitas">${ trazos.join( '' ) }</g>
${ conversiones.join( '' ) }
`
	);
}

async function bayas() {
	const ANCHO = 576;
	const SUELO = 600;
	const monton = Array.from( { length: 26 }, ( _, i ) => ( {
		r: 36 * ( 0.72 + ( ( ( i * 47 ) % 100 ) / 100 ) * 0.75 ),
		x: ANCHO * ( ( ( i * 61 ) % 97 ) / 97 ),
		y: SUELO - 60 - i * 24,
		vx: 0,
		vy: 0,
	} ) );

	// Se dejan caer hasta que reposan.
	for ( let paso = 0; paso < 600; paso++ ) {
		avanzar( monton, { ancho: ANCHO, suelo: SUELO } );
	}
	const techo = Math.floor( Math.min( ...monton.map( ( { y, r } ) => y - r ) ) );
	const TONOS = [ 'baya', 'honda', 'viva' ];
	const usos = monton.map(
		( { x, y, r }, i ) =>
			`<use href="#bayas-baya" class="bayas__${ TONOS[ i % 3 ] }" transform="translate(${ n( x ) } ${ n( y - techo ) })scale(${ n( r ) })"/>`
	);
	await writeFile(
		new URL( 'bayas/dibujo.svg', BLOQUES ),
		`<svg viewBox="0 0 ${ ANCHO } ${ SUELO - techo }" aria-hidden="true" focusable="false"><defs><g id="bayas-baya"><circle r="1"/><path class="bayas__reflejo" d="M-.6-.14A.62.62 0 0 1-.1-.62"/></g></defs>
${ usos.join( '\n' ) }</svg>
`
	);
}

await Promise.all( [ umbela(), embudo(), bayas() ] );
