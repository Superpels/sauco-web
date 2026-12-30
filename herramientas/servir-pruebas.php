<?php
/**
 * Hace de .htaccess en el servidor de PHP: ficheros estáticos y subdirectorios de Multisite.
 *
 * Uso, desde la carpeta de WordPress: PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8080 ruta/servir-pruebas.php
 * Solo para pruebas.
 *
 * @package sauco
 */

declare( strict_types=1 );

if ( 'cli-server' !== PHP_SAPI ) {
	exit;
}

$sauco_raiz = (string) getcwd();
// phpcs:ignore WordPress.Security.ValidatedSanitizedInput, WordPress.WP.AlternativeFunctions.parse_url_parse_url -- WordPress aún no se ha cargado y la ruta solo se busca en el disco.
$sauco_ruta = (string) parse_url( rawurldecode( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
$sauco_ruta = (string) preg_replace( '#^/en/(wp-(?:content|admin|includes)/|[^/]+\.php$)#', '/$1', $sauco_ruta );

if ( ! str_contains( $sauco_ruta, '..' ) && is_file( $sauco_raiz . $sauco_ruta ) && ! str_ends_with( $sauco_ruta, '.php' ) ) {
	$sauco_tipos = array(
		'css'   => 'text/css',
		'js'    => 'text/javascript',
		'svg'   => 'image/svg+xml',
		'webp'  => 'image/webp',
		'png'   => 'image/png',
		'jpg'   => 'image/jpeg',
		'woff2' => 'font/woff2',
	);
	$sauco_tipo  = $sauco_tipos[ pathinfo( $sauco_ruta, PATHINFO_EXTENSION ) ] ?? 'application/octet-stream';
	header( "Content-Type: {$sauco_tipo}" );
	header( 'Cache-Control: max-age=31536000' );
	readfile( $sauco_raiz . $sauco_ruta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
	return;
}

$sauco_guion = str_ends_with( $sauco_ruta, '.php' ) && is_file( $sauco_raiz . $sauco_ruta ) ? $sauco_ruta : '/index.php';

$_SERVER['SCRIPT_NAME']     = $sauco_guion;
$_SERVER['PHP_SELF']        = $sauco_guion;
$_SERVER['SCRIPT_FILENAME'] = $sauco_raiz . $sauco_guion;
chdir( dirname( $sauco_raiz . $sauco_guion ) );
// Comprimido, como en el servidor de verdad: sin esto, Lighthouse mediría otra cosa.
ob_start( 'ob_gzhandler' );
require $sauco_raiz . $sauco_guion;
