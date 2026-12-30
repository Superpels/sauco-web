<?php
/**
 * Tipo de contenido «proyecto»: lo que enseña el bloque sauco/proyectos.
 *
 * El título es el dominio; la imagen destacada, la captura; y el orden, el de la lista.
 * No tiene página propia: por ahora los proyectos solo se ven en la portada.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

/**
 * Campos propios de un proyecto y su etiqueta.
 *
 * @return array<string, string>
 */
function sauco_campos_proyecto(): array {
	return array(
		'sauco_sector' => __( 'Tipo de web', 'sauco' ),
		'sauco_papel'  => __( 'Mi papel', 'sauco' ),
	);
}

add_action(
	'init',
	static function (): void {
		register_post_type(
			'proyecto',
			array(
				'labels'               => array(
					'name'          => __( 'Proyectos', 'sauco' ),
					'singular_name' => __( 'Proyecto', 'sauco' ),
					'add_new_item'  => __( 'Añadir proyecto', 'sauco' ),
					'edit_item'     => __( 'Editar proyecto', 'sauco' ),
				),
				'public'               => false,
				'show_ui'              => true,
				'menu_icon'            => 'dashicons-portfolio',
				'supports'             => array( 'title', 'thumbnail', 'page-attributes' ),
				'register_meta_box_cb' => static function (): void {
					add_meta_box( 'sauco-proyecto', __( 'Datos del proyecto', 'sauco' ), 'sauco_caja_proyecto', 'proyecto', 'normal' );
				},
			)
		);

		foreach ( array_keys( sauco_campos_proyecto() ) as $campo ) {
			register_post_meta(
				'proyecto',
				$campo,
				array(
					'type'              => 'string',
					'single'            => true,
					'sanitize_callback' => 'sanitize_text_field',
				)
			);
		}
	}
);

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'post-thumbnails' );
	}
);

/**
 * Pinta los campos propios en la pantalla de edición.
 *
 * @param WP_Post $proyecto Proyecto que se edita.
 */
function sauco_caja_proyecto( WP_Post $proyecto ): void {
	wp_nonce_field( 'sauco_guardar_proyecto', 'sauco_nonce' );
	foreach ( sauco_campos_proyecto() as $campo => $etiqueta ) {
		printf(
			'<p><label for="%1$s">%2$s</label><br><input class="widefat" type="text" id="%1$s" name="%1$s" value="%3$s"></p>',
			esc_attr( $campo ),
			esc_html( $etiqueta ),
			esc_attr( get_post_meta( $proyecto->ID, $campo, true ) )
		);
	}
}

add_action(
	'save_post_proyecto',
	static function ( int $id ): void {
		$nonce = sanitize_text_field( wp_unslash( $_POST['sauco_nonce'] ?? '' ) );
		if ( ! wp_verify_nonce( $nonce, 'sauco_guardar_proyecto' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		foreach ( array_keys( sauco_campos_proyecto() ) as $campo ) {
			if ( isset( $_POST[ $campo ] ) ) {
				update_post_meta( $id, $campo, sanitize_text_field( wp_unslash( $_POST[ $campo ] ) ) );
			}
		}
	}
);
