<?php
/**
 * Plugin Name:       Saúco Bloques
 * Description:       Bloques propios de sauco-web.com. La presentación general vive en el tema.
 * Version:           0.1.0
 * Requires at least: 7.0
 * Requires PHP:      8.3
 * Author:            Antxon Saúco
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sauco
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/tipo-proyecto.php';
require __DIR__ . '/buscadores.php';
require __DIR__ . '/cv.php';

// El tema comparte el dominio «sauco» y carga su propio fichero: WordPress junta los dos.
add_action(
	'init',
	static function (): void {
		load_textdomain( 'sauco', __DIR__ . '/languages/sauco-' . determine_locale() . '.mo' );
	},
	0
);

/*
 * Cada carpeta de bloques/ es un bloque. No hay compilación: PHP en el servidor y módulos nativos en el navegador.
 * Los dos dibujos con física son módulos aparte: cada bloque los pide cuando le hacen falta, no al cargar la página.
 */
add_action(
	'init',
	static function (): void {
		$modulos = array(
			'cabecera'         => array( 'compartido/cabecera.js', array() ),
			'pagina'           => array( 'compartido/pagina.js', array( '@wordpress/interactivity' ) ),
			'umbela-geometria' => array( 'bloques/umbela/geometria.js', array() ),
			'umbela'           => array( 'bloques/umbela/animacion.js', array( '@sauco/pagina', '@sauco/umbela-geometria' ) ),
			'bayas-fisica'     => array( 'bloques/bayas/fisica.js', array() ),
			'bayas'            => array( 'bloques/bayas/animacion.js', array( '@sauco/pagina', '@sauco/bayas-fisica' ) ),
		);
		foreach ( $modulos as $nombre => list( $ruta, $dependencias ) ) {
			wp_register_script_module(
				"@sauco/{$nombre}",
				plugins_url( $ruta, __FILE__ ),
				$dependencias,
				(string) filemtime( __DIR__ . "/{$ruta}" ),
				array( 'fetchpriority' => 'low' )
			);
		}

		foreach ( array( 'tema', 'umbela', 'integraciones', 'proyectos', 'embudo', 'medicion', 'movimiento', 'bayas', 'rayos-x' ) as $bloque ) {
			register_block_type( __DIR__ . "/bloques/{$bloque}" );
		}
	}
);

add_action( 'wp_enqueue_scripts', static fn() => wp_enqueue_script_module( '@sauco/cabecera' ) );

/*
 * Aplica el modo guardado antes del primer pintado, para que no haya parpadeo.
 * Va en línea a propósito: un fichero aparte llegaría tarde. Sin elección guardada manda el sistema.
 */
add_action(
	'wp_head',
	static function (): void {
		wp_print_inline_script_tag(
			"try{const t=localStorage.getItem('sauco-tema');if(t==='claro'||t==='oscuro')document.documentElement.dataset.tema=t}catch{}"
		);
	},
	0
);

// Todos los navegadores que atendemos pintan emojis: sobra el script que los sustituye por imágenes.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
