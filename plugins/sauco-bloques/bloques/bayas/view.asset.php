<?php
/**
 * Dependencias del módulo de vista.
 *
 * @package sauco-bloques
 */

return array(
	'dependencies' => array(
		'@wordpress/interactivity',
		array(
			'id'     => '@sauco/bayas',
			'import' => 'dynamic',
		),
	),
	'version'      => (string) filemtime( __DIR__ . '/view.js' ),
);
