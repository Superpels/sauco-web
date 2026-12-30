<?php
/**
 * Crea los proyectos de la portada en un sitio que aún no tenga ninguno.
 *
 * Uso: wp eval-file herramientas/cargar-proyectos.php [--url=…/en/]
 * En el sitio en inglés copia también las capturas del sitio en español.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

if ( get_posts( array( 'post_type' => 'proyecto' ) ) ) {
	WP_CLI::error( 'Ya hay proyectos: no se toca nada.' );
}

// Dominio, tipo de web y papel: primero en español y después en inglés.
$sauco_seleccion = array(
	array( 'bahiabags.com', 'Tienda WooCommerce', 'Desarrollador web sobre diseño', 'WooCommerce store', 'Web developer, from a supplied design' ),
	array( 'seaclinic.es', 'Clínica', 'Responsable de proyecto', 'Clinic', 'Project lead' ),
	array( 'restaurantbonvent.com', 'Restaurante', 'Responsable de proyecto', 'Restaurant', 'Project lead' ),
	array( 'codelen.es', 'Industria', 'Responsable de proyecto', 'Industry', 'Project lead' ),
	array( 'fliving.es', 'Flex living', 'Responsable de proyecto', 'Flex living', 'Project lead' ),
);

/**
 * Busca en el sitio principal el fichero de la captura de un proyecto.
 *
 * @param string $nombre Título del proyecto.
 * @return string Ruta del original, o vacío si no hay.
 */
function sauco_captura_principal( string $nombre ): string {
	switch_to_blog( get_main_site_id() );
	$proyectos = get_posts(
		array(
			'post_type'   => 'proyecto',
			'title'       => $nombre,
			'numberposts' => 1,
		)
	);
	$captura   = $proyectos ? get_post_thumbnail_id( $proyectos[0] ) : 0;
	$ruta      = $captura ? (string) get_attached_file( $captura ) : '';
	restore_current_blog();

	return $ruta;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$sauco_en_ingles = ! is_main_site();
foreach ( $sauco_seleccion as $sauco_orden => $sauco_datos ) {
	$sauco_id = wp_insert_post(
		array(
			'post_type'   => 'proyecto',
			'post_status' => 'publish',
			'post_title'  => $sauco_datos[0],
			'menu_order'  => $sauco_orden,
			'meta_input'  => array(
				'sauco_sector' => $sauco_datos[ $sauco_en_ingles ? 3 : 1 ],
				'sauco_papel'  => $sauco_datos[ $sauco_en_ingles ? 4 : 2 ],
			),
		)
	);

	$sauco_captura = $sauco_en_ingles ? sauco_captura_principal( $sauco_datos[0] ) : '';
	if ( '' === $sauco_captura ) {
		continue;
	}
	// WordPress mueve el fichero que recibe: se le da una copia.
	$sauco_copia = wp_tempnam( $sauco_captura );
	copy( $sauco_captura, $sauco_copia );
	$sauco_imagen = media_handle_sideload(
		array(
			'name'     => basename( $sauco_captura ),
			'tmp_name' => $sauco_copia,
		),
		$sauco_id
	);
	if ( is_wp_error( $sauco_imagen ) ) {
		WP_CLI::warning( "{$sauco_datos[0]}: {$sauco_imagen->get_error_message()}" );
	} else {
		set_post_thumbnail( $sauco_id, $sauco_imagen );
	}
}

WP_CLI::success( count( $sauco_seleccion ) . ' proyectos creados.' );
