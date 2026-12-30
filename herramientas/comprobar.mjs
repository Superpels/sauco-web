/**
 * Comprueba en un navegador real los límites de calidad de la web, en español y en inglés.
 *
 * Uso: npm run comprobar -- https://sauco-web.local [--publicar]
 * Con --publicar, también falla si queda algún dato o enlace por rellenar.
 */
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { gzipSync } from 'node:zlib';
import { chromium } from 'playwright-core';

const KB = 1000;
const LIMITES = { js: 30 * KB, pagina: 150 * KB, cls: 0.05 };
const ANCHOS = [ 320, 360, 390, 600, 601, 768, 1079, 1080, 1440, 1920, 2560 ];
const MODOS = [ 'light', 'dark' ];
const RUTAS = [ '/', '/en/' ];

const [ base = 'https://sauco-web.local' ] = process.argv.slice( 2 ).filter( ( a ) => ! a.startsWith( '--' ) );
const publicar = process.argv.includes( '--publicar' );
const axe = readFileSync( createRequire( import.meta.url ).resolve( 'axe-core/axe.min.js' ), 'utf8' );
const navegador = await chromium.launch( { channel: 'chrome' } );
const fallos = [];

function comprobar( ruta, que, bien, detalle = '' ) {
	console.log( `${ bien ? '✓' : '✗' } ${ ruta } ${ que }${ detalle ? `: ${ detalle }` : '' }` );
	if ( ! bien ) {
		fallos.push( `${ ruta } ${ que }` );
	}
}

async function abrir( ruta, opciones = {} ) {
	const contexto = await navegador.newContext( {
		viewport: { width: 1440, height: 900 },
		ignoreHTTPSErrors: true,
		...opciones,
	} );
	const pagina = await contexto.newPage();
	return { pagina, ir: () => pagina.goto( base + ruta, { waitUntil: 'load' } ) };
}

async function accesibilidad( ruta, colorScheme, width ) {
	const { pagina, ir } = await abrir( ruta, { colorScheme, reducedMotion: 'reduce', viewport: { width, height: 900 } } );
	await ir();
	await pagina.evaluate( axe );
	const errores = () =>
		pagina.evaluate( async () => ( await window.axe.run() ).violations.map( ( { id, nodes } ) => `${ id } (${ nodes[ 0 ].target })` ) );

	const enReposo = await errores();
	for ( const boton of [ '.medicion__permiso', '.wp-block-sauco-movimiento', '.integraciones__origen', '.wp-block-sauco-rayos-x button' ] ) {
		await pagina.locator( boton ).first().click();
	}
	const trasPulsar = await errores();
	const caso = `${ width } px, ${ colorScheme }`;
	comprobar( ruta, `axe en reposo (${ caso })`, ! enReposo.length, enReposo.join( ', ' ) );
	comprobar( ruta, `axe tras pulsar los botones (${ caso })`, ! trasPulsar.length, trasPulsar.join( ', ' ) );
	comprobar( ruta, `quieta con movimiento reducido (${ caso })`, 0 === ( await pagina.evaluate( () => document.getAnimations().length ) ) );
}

async function peso( ruta ) {
	const { pagina, ir } = await abrir( ruta, { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true } );
	const respuestas = [];
	const errores = [];
	pagina.on( 'response', ( respuesta ) => respuestas.push( respuesta ) );
	pagina.on( 'pageerror', ( error ) => errores.push( error.message ) );
	await pagina.addInitScript( () => {
		window.cls = 0;
		new PerformanceObserver( ( lista ) =>
			lista.getEntries().forEach( ( { hadRecentInput, value } ) => ( window.cls += hadRecentInput ? 0 : value ) )
		).observe( { type: 'layout-shift', buffered: true } );
	} );
	await ir();
	await pagina.waitForTimeout( 2000 );

	// Se comprime aquí: así la medida no depende de cómo esté configurado el servidor.
	const pesos = await Promise.all(
		respuestas.map( async ( r ) => [ r.request().resourceType(), gzipSync( await r.body().catch( () => '' ) ).length ] )
	);
	const suma = ( lista ) => lista.reduce( ( total, [ , bytes ] ) => total + bytes, 0 );
	const js = suma( pesos.filter( ( [ tipo ] ) => 'script' === tipo ) );
	const ajenas = respuestas.map( ( r ) => r.url() ).filter( ( url ) => new URL( url ).origin !== new URL( base ).origin );
	const rotas = respuestas.filter( ( r ) => r.status() >= 400 ).map( ( r ) => r.url() );

	comprobar( ruta, 'JavaScript inicial', js <= LIMITES.js, `${ js } de ${ LIMITES.js } bytes` );
	comprobar( ruta, 'peso de la página', suma( pesos ) <= LIMITES.pagina, `${ suma( pesos ) } de ${ LIMITES.pagina } bytes` );
	comprobar( ruta, 'sin peticiones a terceros', ! ajenas.length, ajenas.join( ', ' ) );
	comprobar( ruta, 'sin ficheros rotos', ! rotas.length, rotas.join( ', ' ) );
	comprobar( ruta, 'sin errores de JavaScript', ! errores.length, errores.join( ', ' ) );

	const alto = await pagina.evaluate( () => document.documentElement.scrollHeight );
	for ( let y = 0; y < alto; y += 800 ) {
		await pagina.evaluate( ( arriba ) => window.scrollTo( { top: arriba, behavior: 'instant' } ), y );
		await pagina.waitForTimeout( 80 );
	}
	const cls = await pagina.evaluate( () => window.cls );
	comprobar( ruta, 'CLS', cls <= LIMITES.cls, cls.toFixed( 3 ) );
}

async function anchos( ruta ) {
	const { pagina, ir } = await abrir( ruta );
	await ir();
	const desbordan = [];
	for ( const width of ANCHOS ) {
		await pagina.setViewportSize( { width, height: 900 } );
		if ( await pagina.evaluate( () => document.documentElement.scrollWidth > window.innerWidth ) ) {
			desbordan.push( width );
		}
	}
	comprobar( ruta, 'nada se desborda', ! desbordan.length, desbordan.join( ', ' ) );
}

async function sinJavaScript( ruta ) {
	const { pagina, ir } = await abrir( ruta, { javaScriptEnabled: false } );
	await ir();
	const inertes = await pagina.locator( '.solo-con-js:visible' ).count();
	const ocultas = await pagina.locator( 'main section:not(:visible), .proyectos__captura:not(:visible)' ).count();
	comprobar( ruta, 'se lee entera sin JavaScript', ! inertes && ! ocultas, `${ inertes } controles inertes, ${ ocultas } partes ocultas` );
}

async function cabeza( ruta ) {
	const { pagina, ir } = await abrir( ruta );
	await ir();
	const datos = await pagina.evaluate( () => {
		const valor = ( selector, atributo ) => document.querySelector( selector )?.getAttribute( atributo );
		return {
			lang: document.documentElement.lang,
			canonica: valor( 'link[rel=canonical]', 'href' ),
			descripciones: document.querySelectorAll( 'meta[name=description]' ).length,
			titulosRedes: document.querySelectorAll( 'meta[property="og:title"]' ).length,
			imagen: valor( 'meta[property="og:image"]', 'content' ),
			parejas: [ ...document.querySelectorAll( 'link[hreflang]' ) ].map( ( { hreflang, href } ) => `${ hreflang } ${ href }` ),
			persona: JSON.parse( document.querySelector( 'script[type="application/ld+json"]' )?.textContent ?? '{}' ).mainEntity?.[ '@type' ],
			pendientes: [ ...document.querySelectorAll( '.falta, a[href*="#falta-"]' ) ].map( ( { innerText } ) => innerText ),
		};
	} );
	const imagen = datos.imagen ? await pagina.request.get( datos.imagen ) : null;
	const parejas = [ `es ${ base }/`, `en ${ base }/en/`, `x-default ${ base }/` ];

	comprobar( ruta, 'idioma', datos.lang.startsWith( '/' === ruta ? 'es' : 'en' ), datos.lang );
	comprobar( ruta, 'dirección canónica', datos.canonica === base + ruta, datos.canonica );
	comprobar( ruta, 'hreflang', datos.parejas.join() === parejas.join() );
	comprobar( ruta, 'descripción y datos para redes, una vez', 1 === datos.descripciones && 1 === datos.titulosRedes );
	comprobar( ruta, 'imagen para redes', Boolean( imagen?.ok() ), datos.imagen );
	comprobar( ruta, 'datos estructurados Person', 'Person' === datos.persona );
	const cv = await pagina.request.get( `${ base }${ ruta }cv/` );
	if ( ! cv.ok() || 'application/pdf' !== cv.headers()[ 'content-type' ] ) {
		datos.pendientes.push( 'CV en PDF' );
	}
	if ( publicar ) {
		comprobar( ruta, 'nada por rellenar', ! datos.pendientes.length, datos.pendientes.join( ', ' ) );
	} else if ( datos.pendientes.length ) {
		console.log( `· ${ ruta } por rellenar antes de publicar: ${ datos.pendientes.join( ', ' ) }` );
	}
}

for ( const ruta of RUTAS ) {
	await peso( ruta );
	await Promise.all( [
		...MODOS.flatMap( ( modo ) => [ 390, 1440 ].map( ( ancho ) => accesibilidad( ruta, modo, ancho ) ) ),
		anchos( ruta ),
		sinJavaScript( ruta ),
		cabeza( ruta ),
	] );
}
await navegador.close();

if ( fallos.length ) {
	console.error( `\n${ fallos.length } fallos:\n- ${ fallos.join( '\n- ' ) }` );
	process.exit( 1 );
}
console.log( '\nTodo dentro de los límites.' );
