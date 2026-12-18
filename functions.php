<?php
/**
 * Funciones del tema FutbolBO.
 *
 * @package FutbolBO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carga el CSS del tema en el sitio y en el editor.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'futbolbo-main',
			get_theme_file_uri( 'assets/css/main.css' ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
);

add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'assets/css/main.css' );
	}
);

/**
 * Categoría propia para los patterns del tema.
 */
add_action(
	'init',
	function () {
		register_block_pattern_category(
			'futbolbo',
			array( 'label' => __( 'FutbolBO', 'futbolbo' ) )
		);
	}
);
