<?php
/**
 * Espacios publicitarios A, B, D y E.
 *
 * Cada espacio es una parte de plantilla (parts/anuncio-*.html) que empieza
 * vacía. Se llena en Apariencia → Editor → Patrones → Partes de plantilla con
 * una imagen del patrocinador y su enlace, o con el código de Google en un
 * bloque HTML personalizado.
 *
 * - Un espacio vacío no se muestra: ni etiqueta ni hueco.
 * - Uno lleno lleva la etiqueta "Publicidad" y reserva su alto, así la página
 *   no salta mientras carga.
 * - Sus imágenes cargan en diferido y con prioridad baja: nunca le quitan la
 *   prioridad a la foto principal de la página.
 * - E se agrega solo en las notas de 5 párrafos o más, después del 3.º.
 *
 * Las medidas de cada espacio están en DESIGN.md.
 *
 * @package FutbolBO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Partes de plantilla de publicidad y la letra de cada espacio.
 *
 * @return array<string,string> slug => letra.
 */
function futbolbo_espacios_publicitarios() {
	return array(
		'anuncio-cabecera'        => 'a',
		'anuncio-entre-secciones' => 'b',
		'anuncio-lo-ultimo'       => 'd',
		'anuncio-nota'            => 'e',
	);
}

/**
 * Cuántas partes de publicidad se están mostrando ahora (para las imágenes de dentro).
 *
 * @param int $cambio +1 al entrar en una, -1 al salir.
 * @return int
 */
function futbolbo_dentro_de_anuncio( $cambio = 0 ) {
	static $nivel = 0;
	$nivel = max( 0, $nivel + $cambio );
	return $nivel;
}

add_filter(
	'render_block_data',
	function ( $block ) {
		if ( 'core/template-part' === $block['blockName'] && isset( futbolbo_espacios_publicitarios()[ $block['attrs']['slug'] ?? '' ] ) ) {
			futbolbo_dentro_de_anuncio( 1 );
		}
		return $block;
	}
);

/*
 * Imágenes dentro de un espacio: diferidas y con prioridad baja. Se marcan antes
 * de que WordPress decida qué imagen va primero, así la foto principal sigue
 * siendo la que carga antes.
 */
add_filter(
	'render_block_core/image',
	function ( $html ) {
		if ( ! futbolbo_dentro_de_anuncio() ) {
			return $html;
		}
		$p = new WP_HTML_Tag_Processor( $html );
		while ( $p->next_tag( 'img' ) ) {
			$p->set_attribute( 'loading', 'lazy' );
			$p->set_attribute( 'decoding', 'async' );
			$p->set_attribute( 'fetchpriority', 'low' );
		}
		return $p->get_updated_html();
	}
);

add_filter(
	'render_block_core/template-part',
	function ( $html, $block ) {
		$letra = futbolbo_espacios_publicitarios()[ $block['attrs']['slug'] ?? '' ] ?? null;
		if ( null === $letra ) {
			return $html;
		}
		futbolbo_dentro_de_anuncio( -1 );

		// Vacío (o solo con texto): no se muestra nada.
		if ( ! preg_match( '/<(img|picture|iframe|ins|script|video)\b/i', $html ) ) {
			return '';
		}

		return sprintf(
			'<aside class="espacio-publicitario espacio-publicitario--%1$s" aria-label="%2$s"><p class="espacio-publicitario__etiqueta">%2$s</p><div class="espacio-publicitario__contenido">%3$s</div></aside>',
			esc_attr( $letra ),
			esc_html__( 'Publicidad', 'futbolbo' ),
			$html
		);
	},
	10,
	2
);

/**
 * Espacio E: dentro de la nota, después del 3.er párrafo, solo en notas de 5
 * párrafos o más (hoy, 3 de cada 4 notas). Nadie tiene que insertarlo a mano.
 *
 * Se cuentan solo los párrafos sueltos del texto de la nota, no los que están
 * dentro de citas, columnas o grupos.
 */
function futbolbo_nota_en_curso( $accion = 'ver', $datos = null ) {
	static $nota = null;
	if ( 'empezar' === $accion ) {
		$nota = $datos;
	} elseif ( 'terminar' === $accion ) {
		$nota = null;
	} elseif ( 'parrafo' === $accion && $nota ) {
		++$nota['vistos'];
	} elseif ( 'insertado' === $accion && $nota ) {
		$nota['insertado'] = true;
	}
	return $nota;
}

add_filter(
	'render_block_data',
	function ( $block, $source_block, $parent_block = null ) {
		if ( 'core/post-content' === $block['blockName'] && is_singular( 'post' ) && ! futbolbo_nota_en_curso() ) {
			$parrafos = 0;
			foreach ( parse_blocks( (string) get_post_field( 'post_content', get_queried_object_id() ) ) as $b ) {
				if ( 'core/paragraph' === $b['blockName'] && '' !== trim( wp_strip_all_tags( $b['innerHTML'] ) ) ) {
					++$parrafos;
				}
			}
			futbolbo_nota_en_curso(
				'empezar',
				array(
					'parrafos'  => $parrafos,
					'vistos'    => 0,
					'insertado' => false,
				)
			);
		} elseif ( 'core/paragraph' === $block['blockName'] && null === $parent_block && futbolbo_nota_en_curso() && '' !== trim( wp_strip_all_tags( $block['innerHTML'] ) ) ) {
			futbolbo_nota_en_curso( 'parrafo' );
		}
		return $block;
	},
	10,
	3
);

add_filter(
	'render_block_core/paragraph',
	function ( $html ) {
		$nota = futbolbo_nota_en_curso();
		if ( ! $nota || $nota['insertado'] || 3 !== $nota['vistos'] || $nota['parrafos'] < 5 ) {
			return $html;
		}
		futbolbo_nota_en_curso( 'insertado' ); // una sola vez por nota
		return $html . do_blocks( '<!-- wp:template-part {"slug":"anuncio-nota","area":"uncategorized"} /-->' );
	}
);

add_filter(
	'render_block_core/post-content',
	function ( $html ) {
		futbolbo_nota_en_curso( 'terminar' );
		return $html;
	}
);

/**
 * Dos estilos de imagen para los espacios: "Solo computadora" y "Solo
 * teléfono". Así un patrocinador puede tener un banner para cada pantalla
 * (por ejemplo 728 × 90 y 320 × 100 en el espacio A). La oculta no se descarga,
 * porque las imágenes de los espacios cargan en diferido.
 */
add_action(
	'init',
	function () {
		register_block_style(
			'core/image',
			array(
				'name'  => 'solo-computadora',
				'label' => __( 'Solo computadora', 'futbolbo' ),
			)
		);
		register_block_style(
			'core/image',
			array(
				'name'  => 'solo-telefono',
				'label' => __( 'Solo teléfono', 'futbolbo' ),
			)
		);
	}
);
