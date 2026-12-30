<?php
/**
 * Botón que para y reanuda las animaciones de la página.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

wp_interactivity_state( 'sauco/pagina', array( 'quieto' => false ) );
?>
<button
	type="button"
	<?php echo get_block_wrapper_attributes( array( 'class' => 'solo-con-js' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/pagina"
	data-wp-on--click="actions.alternarMovimiento"
><span data-wp-bind--hidden="state.quieto"><?php esc_html_e( 'Prueba a parar el movimiento de esta página', 'sauco' ); ?></span><span data-wp-bind--hidden="!state.quieto"><?php esc_html_e( 'Volver a mover esta página', 'sauco' ); ?></span></button>
