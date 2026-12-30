<?php
/**
 * Title: Página no encontrada
 * Slug: sauco/no-encontrada
 * Inserter: no
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:heading {"level":1,"align":"wide"} -->
<h1 class="wp-block-heading alignwide"><?php esc_html_e( 'Esta página no existe', 'sauco' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"alignwide"} -->
<p class="alignwide"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'sauco' ); ?></a></p>
<!-- /wp:paragraph -->
