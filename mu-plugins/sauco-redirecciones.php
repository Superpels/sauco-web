<?php
/**
 * Plugin Name: Saúco: redirecciones de la web anterior
 * Description: Lleva las páginas retiradas a la que ocupa su lugar.
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

/**
 * Páginas retiradas de la web anterior y su destino.
 */
const SAUCO_REDIRECCIONES = array(
	'contacto'                  => '/#contacto',
	'gracias'                   => '/',
	'informacion-sobre-cookies' => '/privacidad/',
	'inicio'                    => '/',
	'pagos'                     => '/',
	'politica-cookies'          => '/privacidad/',
);

// Antes de que WordPress busque una dirección parecida a la que redirigir.
add_action(
	'template_redirect',
	static function (): void {
		global $wp;

		$destino = SAUCO_REDIRECCIONES[ $wp->request ] ?? '';
		if ( '' === $destino || ! is_404() || ! is_main_site() ) {
			return;
		}

		wp_safe_redirect( home_url( $destino ), 301 );
		exit;
	},
	0
);
