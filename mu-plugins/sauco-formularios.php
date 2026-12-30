<?php
/**
 * Plugin Name: Saúco: formularios donde hacen falta
 * Description: Contact Form 7 carga su CSS y su JavaScript en todas las páginas. Aquí, solo en las que tienen un formulario.
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

/**
 * Decide si la página que se pide necesita los ficheros de Contact Form 7.
 */
function sauco_hay_formulario(): bool {
	$pagina = get_queried_object();

	return $pagina instanceof WP_Post && has_shortcode( $pagina->post_content, 'contact-form-7' );
}
add_filter( 'wpcf7_load_js', 'sauco_hay_formulario' );
add_filter( 'wpcf7_load_css', 'sauco_hay_formulario' );
