<?php
/**
 * Embudo: muchas visitas entran por la izquierda y unas pocas florecen.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;
?>
<figure
	<?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/embudo"
	data-wp-watch="callbacks.soltarGota"
>
	<svg viewBox="0 22 1280 206" role="img" aria-label="<?php esc_attr_e( 'Muchas visitas entran por la izquierda y unas pocas llegan a conversión, dibujadas como flores.', 'sauco' ); ?>">
		<?php require __DIR__ . '/dibujo.svg'; ?>
		<circle class="embudo__gota" cx="14" cy="125" r="9"/>
	</svg>
	<figcaption><span><?php esc_html_e( 'Visitas', 'sauco' ); ?></span> <span><?php esc_html_e( 'Eventos', 'sauco' ); ?></span> <span><?php esc_html_e( 'Conversiones', 'sauco' ); ?></span></figcaption>
</figure>
