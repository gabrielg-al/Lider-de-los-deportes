<?php
/**
 * Rendimiento: lo que hace que la página cargue rápido en un teléfono con
 * datos móviles.
 *
 * @package FutbolBO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Quita el script de emojis de WordPress (unos 6 KB por página). Todos los
 * teléfonos y navegadores actuales muestran emojis sin ayuda.
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
);

/**
 * Precarga las dos fuentes que usa toda página (titulares y texto). Sin esto,
 * el navegador las pide recién después de leer el CSS. La cursiva no se
 * precarga: solo la usan algunas notas.
 */
add_action(
	'wp_head',
	function () {
		$fuentes = array(
			'assets/fonts/oswald-latin-500-700.woff2',
			'assets/fonts/source-sans-3-latin-400-700.woff2',
		);
		foreach ( $fuentes as $fuente ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( $fuente ) )
			);
		}
	},
	2
);

/**
 * Fotos de las tarjetas: prioridad y tamaño real en pantalla.
 *
 * - La foto principal de la portada y la primera de una sección se cargan
 *   primero (fetchpriority="high", sin lazy). Son el elemento más grande de la
 *   pantalla, el que Google mide como LCP.
 * - Al resto se le indica cuánto mide de verdad. WordPress decía "hasta
 *   768 px" y un teléfono bajaba la foto de 768 px para una miniatura de
 *   120 px.
 */
/**
 * Consulta (bloque Consulta) que se está mostrando en este momento. Los bloques
 * de dentro de cada nota no reciben el queryId de su consulta, así que el tema
 * lo lleva: entra al empezar una consulta y sale al terminarla.
 *
 * @param string     $accion   'ver', 'entrar', 'salir' o 'siguiente' (avanza a la
 *                             siguiente nota de la consulta actual).
 * @param array|null $consulta Atributos del bloque Consulta al entrar.
 * @return array|null Atributos de la consulta actual, con '_posicion' (1 para la
 *                    primera nota), o null fuera de una consulta.
 */
function futbolbo_consulta_actual( $accion = 'ver', $consulta = null ) {
	static $pila = array();
	if ( 'entrar' === $accion ) {
		$consulta['_posicion'] = 0;
		$pila[]                = $consulta;
	} elseif ( 'salir' === $accion ) {
		array_pop( $pila );
	} elseif ( 'siguiente' === $accion && $pila ) {
		++$pila[ array_key_last( $pila ) ]['_posicion'];
	}
	return $pila ? end( $pila ) : null;
}

add_filter(
	'render_block_data',
	function ( $block ) {
		if ( 'core/query' === $block['blockName'] ) {
			futbolbo_consulta_actual( 'entrar', $block['attrs'] );
		}
		return $block;
	}
);

add_filter(
	'render_block_core/query',
	function ( $html ) {
		futbolbo_consulta_actual( 'salir' );
		return $html;
	}
);

add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block, $instance ) {
		$consulta = futbolbo_consulta_actual( 'siguiente' );
		if ( null === $consulta || '' === $html ) {
			return $html; // Foto de la nota abierta (single): WordPress ya la prioriza bien.
		}
		$query_id  = (int) ( $consulta['queryId'] ?? 0 );
		$heredada  = ! empty( $consulta['query']['inherit'] );
		$post_id   = (int) ( $instance->context['postId'] ?? 0 );

		$principal = false;
		if ( 11 === $query_id && is_front_page() && ! is_paged() ) {
			// Carrusel de la portada (patterns/portada-principal.php): solo la primera
			// diapositiva se ve al cargar; las otras 4 esperan a que el lector deslice.
			$principal = 1 === (int) $consulta['_posicion'];
			$sizes     = '(min-width: 1240px) 790px, (min-width: 782px) 64vw, calc(100vw - 32px)';
			if ( ! $principal ) {
				$heredada = false;
			}
		} elseif ( ( is_category() || is_tag() ) && ! is_paged() && $post_id === (int) ( $GLOBALS['wp_query']->posts[0]->ID ?? 0 ) ) {
			// Primera nota de una sección o tema: foto a la izquierda, 3/5 del ancho.
			$principal = true;
			$sizes     = '(min-width: 1240px) 700px, (min-width: 782px) 57vw, calc(100vw - 32px)';
		} else {
			// Tarjetas: miniatura de 120 px en teléfono, 2 columnas en tableta, 3–4 en escritorio.
			$sizes = '(max-width: 599px) 120px, (max-width: 1079px) 45vw, 390px';
		}

		$p = new WP_HTML_Tag_Processor( $html );
		if ( ! $p->next_tag( 'img' ) ) {
			return $html;
		}

		if ( $principal ) {
			$p->remove_attribute( 'loading' );
			$p->set_attribute( 'fetchpriority', 'high' );
		} else {
			// Fuera de la grilla principal de una sección (portada, relacionadas, 404)
			// las fotos se cargan solo al acercarse a la pantalla.
			if ( ! $heredada ) {
				$p->set_attribute( 'loading', 'lazy' );
				$p->remove_attribute( 'fetchpriority' );
			}
			if ( 'lazy' === $p->get_attribute( 'loading' ) ) {
				// "auto" deja que el navegador use el ancho real; solo vale con lazy.
				$sizes = 'auto, ' . $sizes;
			}
		}
		$p->set_attribute( 'decoding', 'async' );
		$p->set_attribute( 'sizes', $sizes );

		return $p->get_updated_html();
	},
	10,
	3
);
