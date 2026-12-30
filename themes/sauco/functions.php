<?php
/**
 * Tema Saúco: solo presentación. La lógica vive en plugins/sauco-bloques.
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

const SAUCO_HOJAS = array( 'roles', 'estados', 'estructura', 'secciones' );

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		foreach ( SAUCO_HOJAS as $hoja ) {
			$ruta    = "assets/css/{$hoja}.css";
			$fichero = get_theme_file_path( $ruta );

			wp_enqueue_style( "sauco-{$hoja}", get_theme_file_uri( $ruta ), array(), (string) filemtime( $fichero ) );
			// Con «path», WordPress incrusta la hoja en el HTML y ahorra una petición que bloquea el pintado.
			wp_style_add_data( "sauco-{$hoja}", 'path', $fichero );
		}
	}
);

// El límite de WordPress (40 KB) dejaría fuera alguna hoja; comprimidas pesan menos que lo que cuesta ir a por ellas.
add_filter( 'styles_inline_size_limit', static fn(): int => 80_000 );

add_action(
	'after_setup_theme',
	static function (): void {
		// Los textos están en español en el código; en languages/ van los demás idiomas.
		load_textdomain( 'sauco', get_theme_file_path( 'languages/sauco-' . determine_locale() . '.mo' ) );

		add_editor_style(
			array_map(
				static fn( string $hoja ): string => "assets/css/{$hoja}.css",
				SAUCO_HOJAS
			)
		);
	}
);

add_action(
	'init',
	static function (): void {
		$superficies = array(
			'hoja'  => __( 'Hoja', 'sauco' ),
			'noche' => __( 'Noche', 'sauco' ),
			'vino'  => __( 'Vino', 'sauco' ),
		);
		foreach ( $superficies as $nombre => $etiqueta ) {
			register_block_style(
				'core/group',
				array(
					'name'  => $nombre,
					'label' => $etiqueta,
				)
			);
		}

		register_block_pattern_category( 'sauco', array( 'label' => __( 'Saúco', 'sauco' ) ) );
	}
);

/*
 * Cada sección toma su nombre accesible de su título: #stack busca #stack-titulo.
 * Se añade al servir porque el bloque Grupo no permite guardar aria-labelledby.
 */
add_filter(
	'render_block_core/group',
	static function ( string $html, array $bloque ): string {
		if ( 'section' !== ( $bloque['attrs']['tagName'] ?? '' ) ) {
			return $html;
		}

		$etiqueta = new WP_HTML_Tag_Processor( $html );
		$id       = $etiqueta->next_tag( 'section' ) ? $etiqueta->get_attribute( 'id' ) : null;
		if ( is_string( $id ) && str_contains( $html, "id=\"{$id}-titulo\"" ) ) {
			$etiqueta->set_attribute( 'aria-labelledby', "{$id}-titulo" );
		}

		return $etiqueta->get_updated_html();
	},
	10,
	2
);

/*
 * El menú de la cabecera es un popover: en pantallas estrechas lo abre un botón, sin JavaScript.
 * En las anchas, estructura.css lo deja siempre a la vista. El bloque no permite guardar estos atributos.
 */
add_filter(
	'render_block_core/navigation',
	static function ( string $html ): string {
		$menu = new WP_HTML_Tag_Processor( $html );
		if ( $menu->next_tag( 'nav' ) && $menu->has_class( 'cabecera__menu' ) ) {
			$menu->set_attribute( 'id', 'menu' );
			$menu->set_attribute( 'popover', 'auto' );
		}

		return $menu->get_updated_html();
	}
);

// Las imágenes del tema no pasan por la biblioteca y WordPress no les pone carga diferida. Ninguna sale en la primera pantalla.
add_filter(
	'render_block_core/image',
	static function ( string $html ): string {
		$imagen = new WP_HTML_Tag_Processor( $html );
		if ( $imagen->next_tag( 'img' ) && null === $imagen->get_attribute( 'loading' ) && str_starts_with( (string) $imagen->get_attribute( 'src' ), get_theme_file_uri() ) ) {
			$imagen->set_attribute( 'loading', 'lazy' );
		}

		return $imagen->get_updated_html();
	}
);

// Las dos fuentes se usan en la primera pantalla: se piden antes de que el navegador lea el CSS.
add_action(
	'wp_head',
	static function (): void {
		foreach ( array( 'funnel-display', 'funnel-sans' ) as $fuente ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( "assets/fonts/{$fuente}-latin-wght-normal.woff2" ) )
			);
		}
	},
	1
);

// El icono del sitio elegido en los ajustes manda; si no hay, se usa la flor del tema.
add_action(
	'wp_head',
	static function (): void {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/logo/favicon.svg' ) ) );
		}
	}
);
