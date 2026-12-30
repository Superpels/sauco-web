<?php
/**
 * Title: Pie
 * Slug: sauco/pie
 * Inserter: no
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

// Los textos legales solo están en español: los dos idiomas enlazan a los mismos.
?>
<!-- wp:group {"align":"full","className":"pie is-style-noche","style":{"spacing":{"padding":{"top":"var:preset|spacing|grande","bottom":"var:preset|spacing|grande"}}},"fontSize":"pequeno","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull pie is-style-noche has-pequeno-font-size" style="padding-top:var(--wp--preset--spacing--grande);padding-bottom:var(--wp--preset--spacing--grande)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|grande"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph -->
<p><?php esc_html_e( '© 2027 Antxon Saúco · Hecho a mano y con cariño con WordPress', 'sauco' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|grande"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( get_home_url( get_main_site_id(), '/aviso-legal/' ) ); ?>" hreflang="es"><?php esc_html_e( 'Aviso legal', 'sauco' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( get_home_url( get_main_site_id(), '/privacidad/' ) ); ?>" hreflang="es"><?php esc_html_e( 'Privacidad', 'sauco' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:sauco/idioma {"formato":"largo"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
