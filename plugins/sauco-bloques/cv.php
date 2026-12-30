<?php
/**
 * El CV: /cv/ entrega el PDF elegido en Ajustes › CV y cuenta la descarga.
 *
 * Solo se guarda un número por día. Nada de quien descarga: ni IP, ni navegador, ni cookies.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

const SAUCO_CV           = 'sauco_cv';
const SAUCO_CV_DESCARGAS = 'sauco_cv_descargas';

/**
 * Ruta del PDF de un sitio.
 *
 * @return string Vacía si no hay ninguno elegido o el fichero ya no está.
 */
function sauco_cv_fichero(): string {
	$ruta = (string) get_attached_file( absint( get_option( SAUCO_CV ) ) );

	return is_readable( $ruta ) ? $ruta : '';
}

/**
 * Ruta del PDF que toca entregar: el del idioma que se ve o, si no hay, el del sitio principal.
 */
function sauco_cv_a_entregar(): string {
	$ruta = sauco_cv_fichero();
	if ( '' === $ruta && ! is_main_site() ) {
		switch_to_blog( get_main_site_id() );
		$ruta = sauco_cv_fichero();
		restore_current_blog();
	}

	return $ruta;
}

/**
 * Decide si la petición es de una persona. Lo que se mira aquí no se guarda.
 */
function sauco_cv_cuenta(): bool {
	$metodo    = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) );
	$navegador = sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ?? '' ) );
	$proposito = sanitize_text_field( wp_unslash( $_SERVER['HTTP_SEC_PURPOSE'] ?? '' ) );

	return 'GET' === $metodo
		&& '' !== $navegador
		&& ! preg_match( '/bot|crawl|spider|slurp|preview|headless|facebookexternalhit|curl|wget|python|monitor/i', $navegador )
		&& ! str_contains( $proposito, 'prefetch' )
		&& ! current_user_can( 'edit_posts' );
}

/**
 * Suma una descarga al día de hoy. Dos a la vez podrían contar como una: con este tráfico no importa.
 */
function sauco_cv_sumar(): void {
	$descargas         = (array) get_option( SAUCO_CV_DESCARGAS, array() );
	$hoy               = wp_date( 'Y-m-d' );
	$descargas[ $hoy ] = ( $descargas[ $hoy ] ?? 0 ) + 1;
	update_option( SAUCO_CV_DESCARGAS, $descargas, false );
}

add_action(
	'init',
	static function (): void {
		add_rewrite_rule( '^cv/?$', 'index.php?sauco_cv=1', 'top' );
	}
);

add_filter( 'query_vars', static fn( array $variables ): array => array( ...$variables, 'sauco_cv' ) );

// Antes de que WordPress busque una dirección parecida a la que redirigir.
add_action(
	'template_redirect',
	static function (): void {
		if ( ! get_query_var( 'sauco_cv' ) ) {
			return;
		}

		nocache_headers();
		// LiteSpeed no hace caso de las cabeceras: si guardara el PDF, las descargas no se contarían.
		do_action( 'litespeed_control_set_nocache', 'sauco-cv' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Es de LiteSpeed Cache.
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
		$ruta = sauco_cv_a_entregar();
		if ( '' === $ruta ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			return;
		}

		if ( sauco_cv_cuenta() ) {
			sauco_cv_sumar();
		}

		status_header( 200 );
		header( 'Content-Type: application/pdf' );
		header( 'Content-Length: ' . filesize( $ruta ) );
		header( 'Content-Disposition: inline; filename="' . sanitize_file_name( basename( $ruta ) ) . '"' );
		header( 'X-Content-Type-Options: nosniff' );
		// Lleva datos personales: que se llegue a él desde la web, no desde un buscador.
		header( 'X-Robots-Tag: noindex' );
		// Lo que haya en el búfer estropearía el PDF.
		while ( ob_get_level() ) {
			ob_end_clean();
		}
		readfile( $ruta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- Se envía tal cual, sin cargarlo en memoria.
		exit;
	},
	0
);

/**
 * Acepta solo un PDF de la biblioteca de medios.
 *
 * @param mixed $valor Lo que llega del formulario.
 */
function sauco_cv_validar( mixed $valor ): int {
	$id = absint( $valor );

	return 'application/pdf' === get_post_mime_type( $id ) ? $id : 0;
}

add_action(
	'admin_init',
	static function (): void {
		register_setting(
			SAUCO_CV,
			SAUCO_CV,
			array(
				'type'              => 'integer',
				'sanitize_callback' => 'sauco_cv_validar',
			)
		);
	}
);

add_action(
	'admin_menu',
	static function (): void {
		add_options_page( __( 'CV', 'sauco' ), __( 'CV', 'sauco' ), 'manage_options', 'sauco-cv', 'sauco_cv_pantalla' );
	}
);

/**
 * Descargas por día de todos los idiomas, de la más reciente a la más antigua.
 *
 * @return array{0: array<int, string>, 1: array<string, array<int, int>>} Nombre de cada sitio y, por día, su número.
 */
function sauco_cv_resumen(): array {
	$sitios = array( get_current_blog_id() => home_url( '/cv/' ) );
	if ( is_multisite() ) {
		$ids    = get_sites( array( 'fields' => 'ids' ) );
		$sitios = array_combine( $ids, array_map( static fn( int $id ): string => get_home_url( $id, '/cv/' ), $ids ) );
	}

	$dias = array();
	foreach ( array_keys( $sitios ) as $id ) {
		$descargas = is_multisite() ? get_blog_option( $id, SAUCO_CV_DESCARGAS, array() ) : get_option( SAUCO_CV_DESCARGAS, array() );
		foreach ( (array) $descargas as $dia => $total ) {
			$dias[ $dia ][ $id ] = (int) $total;
		}
	}
	krsort( $dias );

	return array( $sitios, $dias );
}

/**
 * Pantalla de Ajustes › CV: elegir el PDF y ver las descargas.
 */
function sauco_cv_pantalla(): void {
	$pdfs                  = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_mime_type' => 'application/pdf',
			'posts_per_page' => 50,
		)
	);
	list( $sitios, $dias ) = sauco_cv_resumen();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'CV', 'sauco' ); ?></h1>
		<form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
			<?php settings_fields( SAUCO_CV ); ?>
			<p>
				<label for="sauco-cv"><?php esc_html_e( 'PDF que se entrega en este idioma', 'sauco' ); ?></label><br>
				<select id="sauco-cv" name="<?php echo esc_attr( SAUCO_CV ); ?>" aria-describedby="sauco-cv-ayuda">
					<option value="0"><?php esc_html_e( 'Ninguno', 'sauco' ); ?></option>
					<?php foreach ( $pdfs as $pdf ) : ?>
						<option value="<?php echo absint( $pdf->ID ); ?>" <?php selected( absint( get_option( SAUCO_CV ) ), $pdf->ID ); ?>><?php echo esc_html( basename( (string) get_attached_file( $pdf->ID ) ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p id="sauco-cv-ayuda" class="description"><?php esc_html_e( 'Primero súbelo a Medios. Si el sitio en inglés no tiene el suyo, entrega el del español.', 'sauco' ); ?></p>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Descargas', 'sauco' ); ?></h2>
		<p><?php esc_html_e( 'No cuentan los robots conocidos ni las tuyas con la sesión iniciada.', 'sauco' ); ?></p>
		<table class="widefat striped">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Día', 'sauco' ); ?></th>
					<?php foreach ( $sitios as $sitio ) : ?>
						<th scope="col"><?php echo esc_html( $sitio ); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( array_slice( $dias, 0, 90 ) as $dia => $totales ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( wp_date( (string) get_option( 'date_format' ), (int) strtotime( "{$dia} 12:00" ) ) ); ?></th>
						<?php foreach ( array_keys( $sitios ) as $id ) : ?>
							<td><?php echo absint( $totales[ $id ] ?? 0 ); ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr>
					<th scope="row"><?php esc_html_e( 'Total', 'sauco' ); ?></th>
					<?php foreach ( array_keys( $sitios ) as $id ) : ?>
						<td><?php echo absint( array_sum( array_column( $dias, $id ) ) ); ?></td>
					<?php endforeach; ?>
				</tr>
			</tfoot>
		</table>
	</div>
	<?php
}
