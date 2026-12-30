<?php
/**
 * Title: Cabecera
 * Slug: sauco/cabecera
 * Inserter: no
 *
 * @package sauco
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"cabecera is-style-hoja","style":{"spacing":{"padding":{"top":"var:preset|spacing|grande","bottom":"var:preset|spacing|grande"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull cabecera is-style-hoja" style="padding-top:var(--wp--preset--spacing--grande);padding-bottom:var(--wp--preset--spacing--grande)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:html -->
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><svg viewBox="-15 -15 30 30" aria-hidden="true" focusable="false"><g class="logo__flor"><path class="logo__petalos" d="M0 0C-5.69 -4.07 -8.62 -12.08 -0.84 -13.97Q0.00 -13.02 0.84 -13.97C8.62 -12.08 5.69 -4.07 0 0ZM0 0C2.11 -6.67 8.82 -11.93 13.03 -5.12Q12.38 -4.02 13.55 -3.52C14.15 4.47 5.63 4.16 0 0ZM0 0C7.00 -0.05 14.08 4.70 8.89 10.81Q7.65 10.53 7.54 11.80C0.12 14.84 -2.21 6.64 0 0ZM0 0C2.21 6.64 -0.12 14.84 -7.54 11.80Q-7.65 10.53 -8.89 10.81C-14.08 4.70 -7.00 -0.05 0 0ZM0 0C-5.63 4.16 -14.15 4.47 -13.55 -3.52Q-12.38 -4.02 -13.03 -5.12C-8.82 -11.93 -2.11 -6.67 0 0Z"/><circle class="logo__centro" r="3.2"/></g><g class="logo__bayas"><path class="logo__tallos" stroke-width="1.7" stroke-linecap="round" d="M0-14.4V1.6M0 1.6L0 10.2M0 1.6L8.18 4.26M0 1.6L-8.18 4.26M0 1.6L5.05 -5.36M0 1.6L-5.05 -5.36"/><circle class="logo__baya" cx="0" cy="10.2" r="4.3"/><path class="logo__reflejo" stroke-width=".9" stroke-linecap="round" d="M-2.30 9.70A2.4 2.4 0 0 1 -0.30 7.80"/><circle class="logo__baya" cx="8.18" cy="4.26" r="4.3"/><path class="logo__reflejo" stroke-width=".9" stroke-linecap="round" d="M5.88 3.76A2.4 2.4 0 0 1 7.88 1.86"/><circle class="logo__baya" cx="-8.18" cy="4.26" r="4.3"/><path class="logo__reflejo" stroke-width=".9" stroke-linecap="round" d="M-10.48 3.76A2.4 2.4 0 0 1 -8.48 1.86"/><circle class="logo__baya" cx="5.05" cy="-5.36" r="4.3"/><path class="logo__reflejo" stroke-width=".9" stroke-linecap="round" d="M2.75 -5.86A2.4 2.4 0 0 1 4.75 -7.76"/><circle class="logo__baya" cx="-5.05" cy="-5.36" r="4.3"/><path class="logo__reflejo" stroke-width=".9" stroke-linecap="round" d="M-7.35 -5.86A2.4 2.4 0 0 1 -5.35 -7.76"/></g></svg><span class="logo__nombre">Saúco</span></a>
<!-- /wp:html -->

<!-- wp:navigation {"overlayMenu":"never","className":"cabecera__menu","ariaLabel":"<?php esc_attr_e( 'Principal', 'sauco' ); ?>","style":{"spacing":{"blockGap":"var:preset|spacing|muy-grande"}}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Integraciones', 'sauco' ); ?>","url":"<?php echo esc_url( home_url( '/#integraciones' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Trayectoria', 'sauco' ); ?>","url":"<?php echo esc_url( home_url( '/#trayectoria' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Stack', 'sauco' ); ?>","url":"<?php echo esc_url( home_url( '/#stack' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Analítica', 'sauco' ); ?>","url":"<?php echo esc_url( home_url( '/#analitica' ) ); ?>","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contacto', 'sauco' ); ?>","url":"<?php echo esc_url( home_url( '/#contacto' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pequeno"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:sauco/idioma {"className":"cabecera__idioma"} /-->

<!-- wp:sauco/rayos-x /-->

<!-- wp:sauco/tema /-->

<!-- wp:html -->
<button type="button" class="boton control control--icono cabecera__abrir" popovertarget="menu"><svg viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 5h16M2 10h16M2 15h16"/></svg><span class="control__texto"><?php esc_html_e( 'Menú', 'sauco' ); ?></span></button>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
