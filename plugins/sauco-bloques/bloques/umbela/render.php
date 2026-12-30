<?php
/**
 * Umbela de la portada: la planta y, como texto, la lista de webs que representa.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

// La primera es la destacada.
$sauco_webs = wp_json_file_decode( __DIR__ . '/webs.json', array( 'associative' => true ) );
?>
<div
	<?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/umbela"
	data-wp-init="callbacks.despertar"
>
	<div class="umbela__marco">
		<svg viewBox="0 0 900 900" role="img" aria-label="<?php esc_attr_e( 'Umbela de saúco dibujada con código. Cada flor es una web desarrollada por Antxon.', 'sauco' ); ?>">
			<?php require __DIR__ . '/planta.svg'; ?>
		</svg>
		<p class="umbela__etiqueta" aria-hidden="true"><?php echo esc_html( $sauco_webs[0]['nombre'] ); ?></p>
	</div>
	<details class="umbela__lista">
		<summary><?php esc_html_e( 'Lista de webs', 'sauco' ); ?></summary>
		<div class="umbela__panel" role="region" aria-label="<?php esc_attr_e( 'Lista de webs. Los enlaces se abren en otra pestaña.', 'sauco' ); ?>">
			<ul>
				<?php foreach ( $sauco_webs as $sauco_web ) : ?>
					<li<?php echo $sauco_web['nivel'] > 1 ? ' data-nivel="' . absint( $sauco_web['nivel'] ) . '"' : ''; ?>>
						<?php
						// Con «enlace: false» en webs.json: la web ya no existe o se ha preferido no enlazarla.
						if ( $sauco_web['enlace'] ?? true ) {
							printf( '<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url( "https://{$sauco_web['nombre']}" ), esc_html( $sauco_web['nombre'] ) );
						} else {
							echo esc_html( $sauco_web['nombre'] );
						}
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</details>
	<p class="umbela__nota"><span class="solo-claro"><?php esc_html_e( 'Cada flor es una web entregada.', 'sauco' ); ?></span><span class="solo-oscuro"><?php esc_html_e( 'Cada baya es una web entregada.', 'sauco' ); ?></span> <span class="solo-con-js"><?php esc_html_e( 'Pulsa una.', 'sauco' ); ?></span></p>
</div>
