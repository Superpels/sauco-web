<?php
/**
 * Montón de bayas del contacto. Es decoración: los lectores de pantalla no lo ven.
 *
 * @package sauco-bloques
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;
?>
<div
	<?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- La función ya escapa. ?>
	data-wp-interactive="sauco/bayas"
	data-wp-init="callbacks.esperar"
>
	<?php require __DIR__ . '/dibujo.svg'; ?>
</div>
