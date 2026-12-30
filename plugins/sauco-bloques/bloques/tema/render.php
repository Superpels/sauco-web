<?php
/**
 * Botón de modo claro y oscuro.
 *
 * El servidor no sabe qué modo se ve, así que envía los dos textos y el CSS
 * enseña el que toca. El que se oculta tampoco lo lee un lector de pantalla.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;
?>
<button
	type="button"
	<?php echo get_block_wrapper_attributes( array( 'class' => 'boton control control--icono solo-con-js' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/tema"
	data-wp-on--click="actions.cambiar"
>
	<svg viewBox="-10 -10 20 20" aria-hidden="true" focusable="false"><circle class="tema__baya" r="8"/><g class="tema__flor"><circle cy="-5" r="4"/><circle cx="4.76" cy="-1.55" r="4"/><circle cx="2.94" cy="4.05" r="4"/><circle cx="-2.94" cy="4.05" r="4"/><circle cx="-4.76" cy="-1.55" r="4"/><circle class="tema__polen" r="2.6"/></g></svg>
	<span class="control__texto"><span class="solo-lectores"><?php esc_html_e( 'Cambiar a modo', 'sauco' ); ?> </span><span class="tema__a-oscuro"><?php esc_html_e( 'Oscuro', 'sauco' ); ?></span><span class="tema__a-claro"><?php esc_html_e( 'Claro', 'sauco' ); ?></span></span>
</button>
