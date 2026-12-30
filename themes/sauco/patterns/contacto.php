<?php
/**
 * Title: Portada: contacto
 * Slug: sauco/contacto
 * Categories: sauco
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

// Escrito con entidades HTML: se lee igual y lo recogen menos los robots de spam.
$sauco_email = antispambot( 'antxon@sauco-web.com' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"seccion is-style-vino","style":{"spacing":{"blockGap":"var:preset|spacing|bloque"}},"layout":{"type":"constrained"}} -->
<section id="contacto" class="wp-block-group alignfull seccion is-style-vino"><!-- wp:group {"align":"wide","className":"contacto__cuerpo","style":{"spacing":{"blockGap":"var:preset|spacing|grande"}}} -->
<div class="wp-block-group alignwide contacto__cuerpo"><!-- wp:heading {"className":"titulo-largo"} -->
<h2 id="contacto-titulo" class="wp-block-heading titulo-largo"><?php esc_html_e( '¿Buscas un desarrollador senior que se haga cargo de tus proyectos de WordPress?', 'sauco' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"contacto__texto","fontSize":"intro"} -->
<p class="contacto__texto has-intro-font-size"><?php esc_html_e( 'Estoy abierto a nuevas oportunidades laborales como desarrollador WordPress senior. Escríbeme y te respondo en menos de 48 horas.', 'sauco' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"contacto__email","fontSize":"destacado"} -->
<p class="contacto__email has-destacado-font-size"><a href="<?php echo esc_url( "mailto:{$sauco_email}" ); ?>"><?php echo esc_html( $sauco_email ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|muy-grande"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"intro"} -->
<p class="has-intro-font-size"><a href="https://www.linkedin.com/in/garciasaucoiglesias/" rel="me">LinkedIn</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"intro"} -->
<p class="has-intro-font-size"><a href="https://github.com/Superpels" rel="me">GitHub</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"intro"} -->
<p class="has-intro-font-size"><a href="<?php echo esc_url( home_url( '/cv/' ) ); ?>" rel="nofollow"><?php esc_html_e( 'Descargar CV (PDF)', 'sauco' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:sauco/bayas /--></section>
<!-- /wp:group -->
