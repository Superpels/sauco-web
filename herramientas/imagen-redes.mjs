/**
 * Hace la imagen que enseñan LinkedIn y las demás redes al compartir la portada, una por idioma.
 * Es la propia portada a 1200 × 630, sin lo que sobra en una imagen.
 *
 * Uso: npm run redes -- https://sauco-web.local
 */
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright-core';

const base = process.argv[ 2 ] ?? 'https://sauco-web.local';
const destino = fileURLToPath( new URL( '../plugins/sauco-bloques/redes/', import.meta.url ) );

const ESTILOS = `
	#wpadminbar, .cabecera nav, .cabecera .wp-block-group .wp-block-group, .inicio__entradilla,
	#inicio .wp-block-buttons, .disponible, .umbela__lista, .umbela__nota, .umbela__etiqueta { display: none !important; }
	#inicio .inicio__titulo { font-size: 66px; }
	#inicio .inicio__texto { padding-block: 0 48px !important; }
	#inicio { min-height: 630px !important; }
`;

const navegador = await chromium.launch( { channel: 'chrome' } );
for ( const [ idioma, ruta ] of [ [ 'es', '/' ], [ 'en', '/en/' ] ] ) {
	const pagina = await navegador.newPage( {
		viewport: { width: 1200, height: 630 },
		colorScheme: 'light',
		reducedMotion: 'reduce',
		ignoreHTTPSErrors: true,
	} );
	await pagina.goto( base + ruta );
	await pagina.addStyleTag( { content: ESTILOS } );
	await pagina.evaluate( () => document.fonts.ready );
	await pagina.screenshot( { path: `${ destino }portada-${ idioma }.png` } );
}
await navegador.close();
