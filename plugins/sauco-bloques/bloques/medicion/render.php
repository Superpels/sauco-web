<?php
/**
 * Medición: el registro de eventos y su permiso. Sin JavaScript no hay nada que registrar.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

wp_interactivity_state(
	'sauco/pagina',
	array(
		'permiso'    => true,
		'eventos'    => array(),
		'total'      => 0,
		'hayEventos' => false,
	)
);
?>
<div
	<?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/pagina"
	data-wp-init="sauco/medicion::callbacks.observar"
>
	<button
		type="button"
		class="boton control medicion__permiso solo-con-js"
		data-wp-class--dado="state.permiso"
		data-wp-on--click="actions.alternarPermiso"
	><span data-wp-bind--hidden="!state.permiso"><?php esc_html_e( 'Medición permitida', 'sauco' ); ?></span><span data-wp-bind--hidden="state.permiso"><?php esc_html_e( 'Medición denegada', 'sauco' ); ?></span></button>
	<ol class="medicion__eventos">
		<li data-wp-bind--hidden="state.hayEventos"><span>–</span> <span data-wp-bind--hidden="!state.permiso"><?php esc_html_e( 'Esperando eventos', 'sauco' ); ?></span><span data-wp-bind--hidden="state.permiso"><?php esc_html_e( 'Sin permiso no se registra nada', 'sauco' ); ?></span></li>
		<template data-wp-each--evento="state.eventos" data-wp-each-key="context.evento.id">
			<li><span data-wp-text="context.evento.momento"></span> <span data-wp-text="context.evento.nombre"></span> <span data-wp-text="context.evento.detalle"></span></li>
		</template>
	</ol>
</div>
