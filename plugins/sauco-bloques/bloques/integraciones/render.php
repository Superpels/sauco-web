<?php
/**
 * Integraciones: tres orígenes, sus líneas hasta Salesforce y un ejemplo del envío.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

$sauco_origenes = array(
	'gravity_forms' => array( 'Gravity Forms', 'M4 45C190 45 200 150 396 150', __( 'formulario_enviado', 'sauco' ), __( 'demo', 'sauco' ) ),
	'calendly'      => array( 'Calendly', 'M4 150H396', __( 'reunion_reservada', 'sauco' ), __( 'ventas', 'sauco' ) ),
	'livestorm'     => array( 'Livestorm', 'M4 255C190 255 200 150 396 150', __( 'registro_webinar', 'sauco' ), __( 'webinar', 'sauco' ) ),
);

$sauco_envios = array();
foreach ( $sauco_origenes as $sauco_id => list( , , $sauco_evento, $sauco_campana ) ) {
	$sauco_json                = (string) wp_json_encode(
		array(
			__( 'origen', 'sauco' )  => $sauco_id,
			__( 'evento', 'sauco' )  => $sauco_evento,
			'email'                  => __( 'ana@ejemplo.com', 'sauco' ),
			__( 'campana', 'sauco' ) => $sauco_campana,
		),
		JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
	);
	$sauco_envios[ $sauco_id ] = "POST /webhook/salesforce\n" . str_replace( '    ', '  ', $sauco_json );
}

wp_interactivity_state(
	'sauco/integraciones',
	array(
		'envios'     => $sauco_envios,
		'envio'      => reset( $sauco_envios ),
		'textoLeads' => __( 'Sin leads todavía', 'sauco' ),
		'textos'     => array(
			'uno'    => __( '1 lead recibido', 'sauco' ),
			/* translators: %d: número de leads, dos o más. */
			'varios' => __( '%d leads recibidos', 'sauco' ),
		),
	)
);
?>
<div
	<?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/integraciones"
>
	<div class="integraciones__diagrama">
		<ul class="integraciones__origenes">
			<?php foreach ( $sauco_origenes as $sauco_id => list( $sauco_nombre ) ) : ?>
				<li><button type="button" class="integraciones__origen" data-wp-on--click="actions.enviar" <?php echo wp_interactivity_data_wp_context( array( 'origen' => $sauco_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>><?php echo esc_html( $sauco_nombre ); ?></button></li>
			<?php endforeach; ?>
		</ul>
		<div class="integraciones__lineas">
			<svg viewBox="0 0 400 300" preserveAspectRatio="none" aria-hidden="true" focusable="false">
				<?php foreach ( $sauco_origenes as $sauco_id => list( , $sauco_linea ) ) : ?>
					<path data-origen="<?php echo esc_attr( $sauco_id ); ?>" vector-effect="non-scaling-stroke" d="<?php echo esc_attr( $sauco_linea ); ?>"/>
				<?php endforeach; ?>
			</svg>
			<span class="integraciones__lead"></span>
		</div>
		<div class="integraciones__destino">
			<p class="integraciones__crm">Salesforce</p>
			<p class="integraciones__leads" aria-live="polite" data-wp-text="state.textoLeads"></p>
		</div>
	</div>
	<div class="integraciones__ejemplo">
		<pre><code data-wp-text="state.envio"></code></pre>
		<p><?php esc_html_e( 'Datos de ejemplo.', 'sauco' ); ?></p>
	</div>
</div>
