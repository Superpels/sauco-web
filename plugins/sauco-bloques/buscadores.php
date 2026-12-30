<?php
/**
 * Lo que leen los buscadores y las redes en la portada: título, descripción, imagen y datos de la persona.
 *
 * Yoast sigue a cargo del resto de páginas. En la portada solo conserva la dirección canónica y la directiva robots.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

const SAUCO_TITULO = 'Antxon Saúco · Senior WordPress Developer & CRO Engineer';

/**
 * Descripción de la portada: la misma entradilla que se lee en ella.
 */
function sauco_descripcion(): string {
	return __( 'Más de 16 años creando temas, plugins e integraciones a medida. Los últimos 3, como único desarrollador de una web corporativa internacional.', 'sauco' );
}

/**
 * Pone el título propio en la portada y deja los demás como están.
 *
 * @param string $titulo Título que traía la página.
 */
function sauco_titulo_portada( string $titulo ): string {
	return is_front_page() ? SAUCO_TITULO : $titulo;
}
// WordPress imprime este título tal cual; Yoast escapa el suyo.
add_filter( 'pre_get_document_title', static fn( string $titulo ): string => esc_html( sauco_titulo_portada( $titulo ) ) );
add_filter( 'wpseo_title', 'sauco_titulo_portada' );

add_filter(
	'wpseo_frontend_presenters',
	static function ( array $presentadores ): array {
		if ( ! is_front_page() ) {
			return $presentadores;
		}
		return array_filter(
			$presentadores,
			static fn( object $presentador ): bool => (bool) preg_match( '/\\\\Presenters\\\\(Title|Canonical|Robots)_Presenter$/', $presentador::class )
		);
	}
);

add_action(
	'wp_head',
	static function (): void {
		if ( ! is_front_page() ) {
			return;
		}

		$url    = home_url( '/' );
		$idioma = str_starts_with( get_locale(), 'en' ) ? 'en' : 'es';
		$redes  = array(
			'og:type'         => 'profile',
			'og:locale'       => get_locale(),
			'og:site_name'    => 'Antxon Saúco',
			'og:title'        => SAUCO_TITULO,
			'og:description'  => sauco_descripcion(),
			'og:url'          => $url,
			'og:image'        => plugins_url( "redes/portada-{$idioma}.png", __FILE__ ),
			'og:image:width'  => '1200',
			'og:image:height' => '630',
			'og:image:alt'    => __( 'Umbela de saúco dibujada con código. Cada flor es una web desarrollada por Antxon.', 'sauco' ),
		);

		printf( '<meta name="description" content="%s">' . "\n", esc_attr( sauco_descripcion() ) );
		foreach ( $redes as $propiedad => $valor ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $propiedad ), esc_attr( $valor ) );
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

		wp_print_inline_script_tag(
			(string) wp_json_encode( sauco_datos_persona( $url ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ),
			array( 'type' => 'application/ld+json' )
		);
	},
	5
);

/**
 * Datos estructurados de la página de perfil. Solo contienen lo que ya se lee en ella.
 *
 * @param string $url Dirección de la portada en el idioma que se ve.
 * @return array<string, mixed>
 */
function sauco_datos_persona( string $url ): array {
	return array(
		'@context'    => 'https://schema.org',
		'@type'       => 'ProfilePage',
		'@id'         => "{$url}#pagina",
		'url'         => $url,
		'name'        => SAUCO_TITULO,
		'description' => sauco_descripcion(),
		'inLanguage'  => get_bloginfo( 'language' ),
		'mainEntity'  => array(
			'@type'      => 'Person',
			// La persona es la misma en los dos idiomas.
			'@id'        => network_home_url( '/#antxon' ),
			'name'       => 'Antxon Saúco',
			'jobTitle'   => 'Senior WordPress Developer & CRO Engineer',
			'url'        => network_home_url( '/' ),
			'image'      => get_theme_file_uri( 'assets/fotos/antxon-sauco.webp' ),
			'address'    => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'El Campello',
				'addressRegion'   => 'Alicante',
				'addressCountry'  => 'ES',
			),
			'knowsAbout' => array( 'WordPress', 'WooCommerce', 'PHP', 'JavaScript', 'CRO', 'Web performance', 'Web accessibility' ),
			'sameAs'     => array( 'https://www.linkedin.com/in/garciasaucoiglesias/', 'https://github.com/Superpels' ),
		),
	);
}
