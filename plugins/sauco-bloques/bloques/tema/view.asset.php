<?php
/**
 * Dependencias del módulo de vista.
 *
 * @package sauco-bloques
 */

return array(
	'dependencies' => array( '@wordpress/interactivity', '@sauco/pagina' ),
	'version'      => (string) filemtime( __DIR__ . '/view.js' ),
);
