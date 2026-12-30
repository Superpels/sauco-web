<?php
/**
 * Title: Portada: sobre mí
 * Slug: sauco/sobre-mi
 * Categories: sauco
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"seccion","style":{"spacing":{"padding":{"top":"var:preset|spacing|seccion","bottom":"var:preset|spacing|seccion"},"blockGap":"var:preset|spacing|bloque"}},"layout":{"type":"constrained"}} -->
<section id="sobre-mi" class="wp-block-group alignfull seccion" style="padding-top:var(--wp--preset--spacing--seccion);padding-bottom:var(--wp--preset--spacing--seccion)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|bloque"}},"layout":{"type":"grid","minimumColumnWidth":"28.75rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|muy-grande"}}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 id="sobre-mi-titulo" class="wp-block-heading"><?php esc_html_e( 'Desarrollador WordPress, con mentalidad de producto.', 'sauco' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:image {"width":"300px","aspectRatio":"4/5","scale":"cover","className":"foto"} -->
<figure class="wp-block-image is-resized foto"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/fotos/antxon-sauco.webp' ) ); ?>" alt="<?php esc_attr_e( 'Antxon Saúco, sonriente y con los brazos cruzados', 'sauco' ); ?>" style="aspect-ratio:4/5;object-fit:cover;width:300px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|enorme"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"space-between","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|medio"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"intro"} -->
<p class="has-intro-font-size"><?php esc_html_e( 'Soy Antxon, desarrollador WordPress senior en El Campello (Alicante). Llevo más de 16 años construyendo webs a medida: primero por mi cuenta, después en agencia y ahora in-house en Facephi.', 'sauco' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"intro"} -->
<p class="has-intro-font-size"><?php esc_html_e( 'No uso temas comprados ni constructores visuales. Escribo el tema, los bloques y los plugins que cada proyecto necesita, y conecto WordPress con el resto de herramientas de la empresa mediante APIs y webhooks.', 'sauco' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"intro"} -->
<p class="has-intro-font-size"><?php esc_html_e( 'Me obsesionan tres cosas: que la web cargue rápido, que la pueda usar todo el mundo y que cada cambio se mida. Por eso además de desarrollador soy CRO engineer.', 'sauco' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"con-linea","style":{"spacing":{"padding":{"top":"var:preset|spacing|muy-grande"},"blockGap":"var:preset|spacing|grande"}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group con-linea" style="padding-top:var(--wp--preset--spacing--muy-grande)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pequeno"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cifra","fontSize":"cifra"} -->
<p class="cifra has-cifra-font-size">16</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"pequeno"} -->
<p class="has-pequeno-font-size"><?php esc_html_e( 'años de experiencia', 'sauco' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pequeno"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cifra","fontSize":"cifra"} -->
<p class="cifra has-cifra-font-size">60+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"pequeno"} -->
<p class="has-pequeno-font-size"><?php esc_html_e( 'webs entregadas', 'sauco' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pequeno"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"cifra","fontSize":"cifra"} -->
<p class="cifra has-cifra-font-size">3</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"pequeno"} -->
<p class="has-pequeno-font-size"><?php esc_html_e( 'años como único desarrollador de una web corporativa internacional', 'sauco' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
