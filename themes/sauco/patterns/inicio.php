<?php
/**
 * Title: Portada: presentación
 * Slug: sauco/inicio
 * Categories: sauco
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"seccion is-style-hoja","style":{"spacing":{"blockGap":"var:preset|spacing|bloque"}},"layout":{"type":"constrained"}} -->
<section id="inicio" class="wp-block-group alignfull seccion is-style-hoja"><!-- wp:group {"align":"wide","className":"al-centro","style":{"spacing":{"blockGap":{"top":"0","left":"var:preset|spacing|grande"}}},"layout":{"type":"grid","minimumColumnWidth":"30rem"}} -->
<div class="wp-block-group alignwide al-centro"><!-- wp:group {"className":"inicio__texto","style":{"spacing":{"padding":{"top":"var:preset|spacing|enorme","bottom":"var:preset|spacing|enorme"},"blockGap":"var:preset|spacing|grande"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group inicio__texto" style="padding-top:var(--wp--preset--spacing--enorme);padding-bottom:var(--wp--preset--spacing--enorme)"><!-- wp:paragraph {"className":"fuerte"} -->
<p class="fuerte">Antxon Saúco · Senior WordPress Developer &amp; CRO Engineer</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"inicio__titulo"} -->
<h1 id="inicio-titulo" class="wp-block-heading inicio__titulo"><?php esc_html_e( 'Código WordPress hecho a mano, medido y pensado para vender.', 'sauco' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"inicio__entradilla","fontSize":"intro"} -->
<p class="inicio__entradilla has-intro-font-size"><?php esc_html_e( 'Más de 16 años creando temas, plugins e integraciones a medida. Los últimos 3, como único desarrollador de una web corporativa internacional.', 'sauco' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|pequeno"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contacto"><?php esc_html_e( 'Hablemos', 'sauco' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/cv/' ) ); ?>"><?php esc_html_e( 'Descargar CV', 'sauco' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"disponible","fontSize":"pequeno"} -->
<p class="disponible has-pequeno-font-size"><?php esc_html_e( 'Abierto a nuevas oportunidades laborales.', 'sauco' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:sauco/umbela /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
