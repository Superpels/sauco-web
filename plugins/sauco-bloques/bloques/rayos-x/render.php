<?php
/**
 * Rayos X: enseña qué hay detrás de cada sección y lo que mide la página en ese momento.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

// Por cada sección, su bloque o patrón y cómo está hecho.
wp_interactivity_config(
	'sauco/rayos-x',
	array(
		'notas' => array(
			'inicio'        => array( 'sauco/umbela', __( 'SVG calculado en 3D con JavaScript propio. Cada flor es un muelle que responde al cursor. Se para cuando no se ve.', 'sauco' ) ),
			'sobre-mi'      => array( 'sauco/sobre-mi', __( 'HTML que sirve WordPress. Cero JavaScript. El tallo que crece al bajar es solo CSS.', 'sauco' ) ),
			'integraciones' => array( 'sauco/integraciones', __( 'Interactivity API de WordPress. El lead sigue una curva SVG.', 'sauco' ) ),
			'trayectoria'   => array( 'sauco/proyectos', __( 'Cada proyecto es una entrada que se edita en WordPress. La captura florece con clip-path.', 'sauco' ) ),
			'stack'         => array( 'sauco/stack', __( 'Lista semántica. Colores, tipos y espacios salen de theme.json.', 'sauco' ) ),
			'analitica'     => array( 'sauco/medicion', __( 'Una capa de datos real. Los eventos se quedan en tu navegador.', 'sauco' ) ),
			'como-trabajo'  => array( 'sauco/movimiento', __( 'Se maneja con teclado y respeta «reducir movimiento».', 'sauco' ) ),
			'contacto'      => array( 'sauco/bayas', __( 'Física de colisiones escrita a mano, sin librerías.', 'sauco' ) ),
		),
	)
);
wp_interactivity_state(
	'sauco/rayos-x',
	array(
		'activo'       => false,
		'fotogramas'   => '…',
		'elementos'    => '…',
		'contraste'    => '…',
		'hayLibrerias' => false,
	)
);
wp_interactivity_state( 'sauco/pagina', array( 'total' => 0 ) );
?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'solo-con-js' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/rayos-x"
>
	<button
		type="button"
		class="boton control control--icono"
		data-wp-bind--aria-pressed="state.activo"
		data-wp-on--click="actions.alternar"
	>
		<svg viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 6V2h4M14 2h4v4M18 14v4h-4M6 18H2v-4M5 10h10"/></svg>
		<span class="control__texto"><?php esc_html_e( 'Rayos X', 'sauco' ); ?><span class="solo-lectores"><?php esc_html_e( ': ver cómo está hecha esta web', 'sauco' ); ?></span></span>
	</button>
	<div class="rayos-x__panel" popover="manual" role="region" aria-label="<?php esc_attr_e( 'Rayos X', 'sauco' ); ?>">
		<p><b data-wp-text="state.fotogramas"></b> <?php esc_html_e( 'fotogramas por segundo', 'sauco' ); ?></p>
		<p><b data-wp-text="state.elementos"></b> <?php esc_html_e( 'elementos en la página', 'sauco' ); ?></p>
		<p data-wp-bind--hidden="state.hayLibrerias"><b>0</b> <?php esc_html_e( 'librerías externas', 'sauco' ); ?></p>
		<p><b data-wp-text="state.contraste"></b> <?php esc_html_e( 'contraste del texto', 'sauco' ); ?></p>
		<p><b data-wp-text="sauco/pagina::state.total"></b> <?php esc_html_e( 'eventos medidos', 'sauco' ); ?></p>
	</div>
</div>
