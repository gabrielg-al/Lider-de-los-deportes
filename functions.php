<?php
/**
 * Funciones del tema FutbolBO.
 *
 * @package FutbolBO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_theme_file_path( 'inc/plantillas.php' );
require get_theme_file_path( 'inc/rendimiento.php' );
require get_theme_file_path( 'inc/carrusel.php' );
require get_theme_file_path( 'inc/anuncios.php' );

/**
 * Carga el CSS del tema en el sitio y en el editor. La versión es la fecha del
 * archivo, así los navegadores descargan el CSS nuevo apenas cambia.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'futbolbo-main',
			get_theme_file_uri( 'assets/css/main.css' ),
			array(),
			(string) filemtime( get_theme_file_path( 'assets/css/main.css' ) )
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

		// Píldora roja para categorías y etiquetas. El CSS está en assets/css/main.css.
		register_block_style(
			'core/post-terms',
			array(
				'name'  => 'etiqueta',
				'label' => __( 'Etiqueta', 'futbolbo' ),
			)
		);
	}
);

/**
 * Insertados que WordPress no puede mostrar (videos de Facebook, enlaces de
 * YouTube copiados del código de inserción): en lugar de dejar la dirección
 * suelta como texto, muestra un enlace claro al contenido original.
 */
add_filter(
	'render_block_core/embed',
	function ( $html, $block ) {
		$url = html_entity_decode( $block['attrs']['url'] ?? '' );
		if ( '' === $url || preg_match( '/<(iframe|blockquote|video|a)\b/i', $html ) ) {
			return $html;
		}

		$host   = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
		$labels = array(
			'/(^|\.)facebook\.com$|^fb\.watch$/' => __( 'Ver el video en Facebook', 'futbolbo' ),
			'/(^|\.)youtube\.com$|^youtu\.be$/'  => __( 'Ver en YouTube', 'futbolbo' ),
			'/(^|\.)tiktok\.com$/'               => __( 'Ver en TikTok', 'futbolbo' ),
			'/(^|\.)instagram\.com$/'            => __( 'Ver en Instagram', 'futbolbo' ),
			'/(^|\.)(twitter|x)\.com$/'          => __( 'Ver la publicación en X', 'futbolbo' ),
		);
		$label  = __( 'Ver el contenido original', 'futbolbo' );
		foreach ( $labels as $pattern => $text ) {
			if ( preg_match( $pattern, $host ) ) {
				$label = $text;
				break;
			}
		}

		$link = sprintf(
			'<a class="futbolbo-embed-link" href="%s" target="_blank" rel="noopener">%s</a>',
			esc_url( $url ),
			esc_html( $label )
		);

		return preg_replace_callback(
			'#(<div class="wp-block-embed__wrapper">).*?(</div>)#s',
			fn( $m ) => $m[1] . $link . $m[2],
			$html,
			1
		);
	},
	10,
	2
);
