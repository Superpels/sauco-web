<?php
/**
 * Plugin Name: Saúco: idiomas
 * Description: Une los sitios en español (/) y en inglés (/en/): etiquetas hreflang, mapas del sitio y selector de idioma.
 *
 * Cada idioma es un sitio de la red. Por ahora solo tiene pareja la portada: desde
 * cualquier otra página, el selector lleva a la portada del otro idioma.
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

const SAUCO_IDIOMAS = array(
	'es' => array(
		'ruta'    => '/',
		'nombre'  => 'Español',
		'version' => 'Versión en español',
	),
	'en' => array(
		'ruta'    => '/en/',
		'nombre'  => 'English',
		'version' => 'English version',
	),
);

/**
 * Código del idioma del sitio que se está viendo.
 */
function sauco_idioma_actual(): string {
	return is_main_site() ? 'es' : 'en';
}

// Google pide que las dos páginas se citen entre sí y a sí mismas. El español es la versión por defecto.
add_action(
	'wp_head',
	static function (): void {
		if ( ! is_multisite() || ! is_front_page() ) {
			return;
		}
		foreach ( SAUCO_IDIOMAS as $codigo => $idioma ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $codigo ), esc_url( network_home_url( $idioma['ruta'] ) ) );
		}
		printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( network_home_url( '/' ) ) );
	}
);

// Los buscadores solo leen el robots.txt de la raíz: ahí se anuncian los mapas de los demás idiomas.
add_filter(
	'robots_txt',
	static function ( string $texto ): string {
		if ( is_multisite() ) {
			foreach ( SAUCO_IDIOMAS as $idioma ) {
				if ( '/' !== $idioma['ruta'] ) {
					$texto = rtrim( $texto ) . "\nSitemap: " . esc_url_raw( network_home_url( "{$idioma['ruta']}wp-sitemap.xml" ) ) . "\n";
				}
			}
		}
		return $texto;
	},
	PHP_INT_MAX
);

/**
 * Pinta el selector: corto para la cabecera («EN») y largo para el pie («Español / English»).
 *
 * @param array{formato: string} $atributos Atributos del bloque.
 */
function sauco_pintar_idioma( array $atributos ): string {
	if ( ! is_multisite() ) {
		return '';
	}

	$actual = sauco_idioma_actual();
	$partes = array();
	foreach ( SAUCO_IDIOMAS as $codigo => $idioma ) {
		$url = esc_url( network_home_url( $idioma['ruta'] ) );
		if ( 'largo' === $atributos['formato'] ) {
			$partes[] = $codigo === $actual
				? esc_html( $idioma['nombre'] )
				: sprintf( '<a href="%1$s" hreflang="%2$s" lang="%2$s">%3$s</a>', $url, esc_attr( $codigo ), esc_html( $idioma['nombre'] ) );
		} elseif ( $codigo !== $actual ) {
			$partes[] = sprintf(
				'<a href="%1$s" hreflang="%2$s"><span aria-hidden="true">%3$s</span><span class="solo-lectores" lang="%2$s">%4$s</span></a>',
				$url,
				esc_attr( $codigo ),
				esc_html( strtoupper( $codigo ) ),
				esc_html( $idioma['version'] )
			);
		}
	}

	return sprintf( '<p %s>%s</p>', get_block_wrapper_attributes(), implode( ' / ', $partes ) );
}

add_action(
	'init',
	static function (): void {
		register_block_type(
			'sauco/idioma',
			array(
				'api_version'     => 3,
				'title'           => __( 'Selector de idioma', 'sauco' ),
				'category'        => 'widgets',
				'attributes'      => array(
					'formato' => array(
						'type'    => 'string',
						'enum'    => array( 'corto', 'largo' ),
						'default' => 'corto',
					),
				),
				'supports'        => array(
					'autoRegister' => true,
					'html'         => false,
				),
				'render_callback' => 'sauco_pintar_idioma',
			)
		);
	}
);
