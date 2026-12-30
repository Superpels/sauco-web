<?php
/**
 * Selección de proyectos: la lista y la captura del elegido.
 *
 * Salen todas las capturas del servidor. Con JavaScript se ve la elegida; sin él, todas.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

$sauco_proyectos = get_posts(
	array(
		'post_type'      => 'proyecto',
		'posts_per_page' => 12,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);
if ( ! $sauco_proyectos ) {
	return;
}

wp_interactivity_state(
	'sauco/proyectos',
	array(
		'esElegido' => static function (): bool {
			$contexto = wp_interactivity_get_context();
			return $contexto['elegido'] === $contexto['indice'];
		},
	)
);
?>
<div
	<?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/proyectos"
	<?php echo wp_interactivity_data_wp_context( array( 'elegido' => 0 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
>
	<div>
		<h3><?php esc_html_e( 'Selección de proyectos', 'sauco' ); ?></h3>
		<ul class="proyectos__lista">
			<?php foreach ( $sauco_proyectos as $sauco_indice => $sauco_proyecto ) : ?>
				<li <?php echo wp_interactivity_data_wp_context( array( 'indice' => $sauco_indice ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>>
					<button
						type="button"
						class="proyecto proyectos__fila"
						data-wp-bind--aria-pressed="state.esElegido"
						data-wp-on--click="actions.elegir"
						data-wp-on--focus="actions.mostrar"
						data-wp-on--pointerenter="actions.mostrar"
					><span class="proyecto__nombre proyectos__nombre"><?php echo str_replace( '.', '<wbr>.', esc_html( $sauco_proyecto->post_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado antes de añadir el corte de línea. ?></span> <span class="suave"><?php echo esc_html( get_post_meta( $sauco_proyecto->ID, 'sauco_sector', true ) ); ?></span></button>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="proyectos__capturas" aria-live="polite">
		<?php foreach ( $sauco_proyectos as $sauco_indice => $sauco_proyecto ) : ?>
			<figure
				class="proyectos__captura"
				<?php echo wp_interactivity_data_wp_context( array( 'indice' => $sauco_indice ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
				data-wp-bind--hidden="!state.esElegido"
			>
				<?php
				/* translators: %s: nombre del proyecto. */
				$sauco_texto = sprintf( __( 'Captura de %s', 'sauco' ), $sauco_proyecto->post_title );
				if ( has_post_thumbnail( $sauco_proyecto ) ) {
					echo get_the_post_thumbnail(
						$sauco_proyecto,
						'large',
						array(
							'alt'     => $sauco_texto,
							'class'   => 'proyectos__imagen',
							'loading' => 'lazy',
							'sizes'   => '(min-width: 64rem) 38rem, 100vw',
						)
					);
				} else {
					printf( '<p class="hueco proyectos__imagen">%s</p>', esc_html( $sauco_texto ) );
				}
				?>
				<figcaption class="suave"><?php echo esc_html( get_post_meta( $sauco_proyecto->ID, 'sauco_papel', true ) ); ?></figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</div>
