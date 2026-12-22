<?php
/**
 * Ayudas para las plantillas: categoría principal, consultas por sección,
 * notas relacionadas, menú activo, botones de compartir y año del pie.
 *
 * @package FutbolBO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Categoría principal de una nota: la misma que aparece en su URL.
 *
 * Usa la regla de WordPress (la de menor ID) y el filtro post_link_category,
 * donde Rank Math aplica su "categoría principal". Devuelve null si la nota solo
 * está en la categoría por defecto (Uncategorized).
 *
 * @param int $post_id ID de la nota.
 * @return WP_Term|null
 */
function futbolbo_categoria_principal( $post_id ) {
	$cats = wp_get_object_terms( $post_id, 'category' );
	if ( is_wp_error( $cats ) || ! $cats ) {
		return null;
	}
	$cats = wp_list_sort( $cats, array( 'term_id' => 'ASC' ) );
	$cat  = apply_filters( 'post_link_category', $cats[0], $cats, get_post( $post_id ) );

	if ( ! $cat instanceof WP_Term || (int) get_option( 'default_category' ) === (int) $cat->term_id ) {
		return null;
	}
	return $cat;
}

/**
 * El bloque "Términos de la entrada" de categorías muestra solo la categoría
 * principal. Las notas suelen estar en 2 o 3 categorías y la etiqueta quedaba
 * larga ("FUTBOL MUNDIAL, DEPORTES BOLIVIA, RESULTADOS Y FIXTURES").
 */
function futbolbo_limitar_categorias( $terms, $post_id, $taxonomy ) {
	if ( 'category' !== $taxonomy || ! is_array( $terms ) ) {
		return $terms;
	}
	$principal = futbolbo_categoria_principal( $post_id );
	return $principal ? array( $principal ) : array();
}

add_filter(
	'render_block_data',
	function ( $block ) {
		if ( 'core/post-terms' === $block['blockName'] && 'category' === ( $block['attrs']['term'] ?? '' ) ) {
			add_filter( 'get_the_terms', 'futbolbo_limitar_categorias', 20, 3 );
		}
		return $block;
	}
);

add_filter(
	'render_block_core/post-terms',
	function ( $html ) {
		remove_filter( 'get_the_terms', 'futbolbo_limitar_categorias', 20 );
		return $html;
	}
);

/**
 * Consultas de las plantillas que necesitan datos que el bloque Consulta no
 * guarda por sí solo. Se marcan con claves propias dentro del atributo "query":
 *
 * - "futbolboCategoria": "futbol-nacional"  → notas de esa categoría, por slug.
 *   Se usa el slug porque los ID de categoría cambian entre el sitio local y el
 *   sitio en vivo.
 * - "futbolboRelacionadas": true             → notas de la misma categoría
 *   principal que la nota abierta, sin repetirla.
 * - "futbolboSinPortada": true               → sin notas ya mostradas más
 *   arriba en la portada: las 8 de arriba (5 del carrusel y 3 secundarias) y las de
 *   las secciones anteriores. Una nota en varias categorías aparecía hasta en
 *   tres secciones.
 */
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		$attrs = $block->context['query'] ?? array();

		if ( ! empty( $attrs['futbolboCategoria'] ) ) {
			$cat = get_term_by( 'slug', sanitize_title( $attrs['futbolboCategoria'] ), 'category' );
			// Si la categoría no existe, no mostrar nada en vez de mostrar notas de cualquier sección.
			$query['cat'] = $cat ? (int) $cat->term_id : -1;
		}

		if ( ! empty( $attrs['futbolboSinPortada'] ) ) {
			static $mostradas = null;
			if ( null === $mostradas ) {
				$mostradas = get_posts(
					array(
						'post_type'           => 'post',
						'numberposts'         => 8,
						'fields'              => 'ids',
						'ignore_sticky_posts' => true,
					)
				);
			}
			$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), $mostradas );

			// Las notas de esta sección tampoco se repiten en las siguientes.
			$mostradas = array_merge(
				$mostradas,
				get_posts(
					array_merge(
						$query,
						array(
							'fields'        => 'ids',
							'no_found_rows' => true,
						)
					)
				)
			);
		}

		if ( ! empty( $attrs['futbolboRelacionadas'] ) && is_singular( 'post' ) ) {
			$actual                       = get_queried_object_id();
			$principal                    = futbolbo_categoria_principal( $actual );
			$query['post__not_in']        = array( $actual );
			$query['ignore_sticky_posts'] = true;
			if ( $principal ) {
				$query['cat'] = (int) $principal->term_id;
			}
		}

		return $query;
	},
	10,
	2
);

/**
 * Las páginas 2, 3… de la portada usan home.html (la lista de todas las notas)
 * y no front-page.html, que está pensada solo para la primera página.
 */
add_filter(
	'frontpage_template_hierarchy',
	function ( $templates ) {
		return is_paged() ? array() : $templates;
	}
);

/**
 * Marca en el menú la sección actual: en la página de una categoría y en las
 * notas cuya categoría principal es esa sección.
 */
add_filter(
	'render_block_core/navigation-link',
	function ( $html, $block ) {
		// "Apóyanos" solo aparece si existe la página, y apunta a su dirección real.
		if ( str_contains( ' ' . ( $block['attrs']['className'] ?? '' ) . ' ', ' menu-apoyanos ' ) ) {
			$pagina = futbolbo_pagina_apoyanos();
			if ( ! $pagina ) {
				return '';
			}
			$p = new WP_HTML_Tag_Processor( $html );
			if ( $p->next_tag( 'a' ) ) {
				$p->set_attribute( 'href', get_permalink( $pagina ) );
				if ( is_page( $pagina->ID ) ) {
					$p->set_attribute( 'aria-current', 'page' );
				}
			}
			return $p->get_updated_html();
		}

		$url = $block['attrs']['url'] ?? '';
		if ( '' === $url ) {
			return $html;
		}

		$actual = null;
		if ( is_category() ) {
			$actual = get_queried_object();
		} elseif ( is_singular( 'post' ) ) {
			$actual = futbolbo_categoria_principal( get_queried_object_id() );
		}
		if ( ! $actual instanceof WP_Term ) {
			return $html;
		}

		$ruta_enlace = untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		$ruta_actual = untrailingslashit( (string) wp_parse_url( get_term_link( $actual ), PHP_URL_PATH ) );
		if ( $ruta_enlace !== $ruta_actual ) {
			return $html;
		}

		// WordPress escribe class=" wp-block-navigation-item …" con un espacio al inicio.
		$html = preg_replace( '/class="\s*wp-block-navigation-item(?=[\s"])/', 'class="wp-block-navigation-item is-seccion-actual', $html, 1 );
		if ( is_category() ) {
			$html = preg_replace( '/<a /', '<a aria-current="page" ', $html, 1 );
		}
		return $html;
	},
	10,
	2
);

/**
 * Enlaces para compartir la nota en WhatsApp, Facebook y X. Son enlaces
 * normales, sin JavaScript ni código de terceros.
 *
 * @return string HTML, o vacío fuera de una nota.
 */
function futbolbo_html_compartir() {
	if ( ! is_singular() ) {
		return '';
	}
	$id     = get_queried_object_id();
	$url    = rawurlencode( get_permalink( $id ) );
	$titulo = rawurlencode( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) );
	$redes  = array(
		'whatsapp' => array( 'WhatsApp', "https://wa.me/?text={$titulo}%20{$url}" ),
		'facebook' => array( 'Facebook', "https://www.facebook.com/sharer/sharer.php?u={$url}" ),
		'x'        => array( 'X', "https://x.com/intent/post?text={$titulo}&url={$url}" ),
	);

	$enlaces = '';
	foreach ( $redes as $clave => list( $nombre, $destino ) ) {
		$enlaces .= sprintf(
			'<a class="compartir__enlace compartir__enlace--%1$s" href="%2$s" target="_blank" rel="noopener nofollow">%3$s<span class="screen-reader-text"> %4$s</span></a>',
			esc_attr( $clave ),
			esc_url( $destino ),
			esc_html( $nombre ),
			esc_html__( '(se abre en una pestaña nueva)', 'futbolbo' )
		);
	}

	return '<div class="compartir"><span class="compartir__titulo">' . esc_html__( 'Compartir', 'futbolbo' ) . '</span>' . $enlaces . '</div>';
}

/**
 * Ruta de navegación de la nota ("Inicio › Fútbol Nacional").
 *
 * Usa las migas de Rank Math cuando están activadas (Rank Math → Ajustes
 * generales → Migas de pan), así el texto visible coincide con los datos
 * estructurados que lee Google. Si no lo están, muestra la misma ruta armada por
 * el tema, sin datos estructurados.
 *
 * @return string HTML, o vacío fuera de una nota.
 */
function futbolbo_html_migas() {
	$abrir  = '<nav aria-label="' . esc_attr__( 'Ruta de navegación', 'futbolbo' ) . '" class="migas"><p>';
	$cerrar = '</p></nav>';

	if ( function_exists( 'rank_math_get_breadcrumbs' ) ) {
		$migas = rank_math_get_breadcrumbs(
			array(
				'wrap_before' => $abrir,
				'wrap_after'  => $cerrar,
			)
		);
		if ( '' !== trim( wp_strip_all_tags( $migas ) ) ) {
			return $migas;
		}
	}

	if ( ! is_singular( 'post' ) ) {
		return '';
	}
	$principal = futbolbo_categoria_principal( get_queried_object_id() );
	$html      = sprintf( '<a href="%s">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Inicio', 'futbolbo' ) );
	if ( $principal ) {
		$html .= '<span class="separator"> › </span>' . sprintf( '<a href="%s">%s</a>', esc_url( get_term_link( $principal ) ), esc_html( $principal->name ) );
	}
	return $abrir . $html . $cerrar;
}

/**
 * Bloques que el tema completa al mostrarse. En las plantillas son grupos
 * vacíos con una clase propia (y un nombre en la vista de lista del editor):
 *
 * - "futbolbo-compartir" → botones para compartir.
 * - "futbolbo-migas"     → ruta de navegación.
 * - "futbolbo-apoya"     → banner "Apoya al Líder" (solo si existe la página Apóyanos).
 *
 * Se usa esto y no shortcodes porque los shortcodes son terreno de plugins: si
 * alguien los pegara en una nota, dejarían de funcionar al cambiar de tema.
 */
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		$clases = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
		if ( str_contains( $clases, ' futbolbo-compartir ' ) ) {
			return futbolbo_html_compartir();
		}
		if ( str_contains( $clases, ' futbolbo-migas ' ) ) {
			return futbolbo_html_migas();
		}
		if ( str_contains( $clases, ' futbolbo-apoya ' ) ) {
			return futbolbo_html_apoya();
		}
		return $html;
	},
	10,
	2
);

/**
 * Datos del tema para conectar a bloques de texto (Block Bindings): el editor
 * muestra el valor real y la plantilla queda editable.
 *
 * - "anio"                → año actual.
 * - "legal"               → "© 2026 El Líder de los Deportes. Todos los derechos reservados."
 * - "relacionadas-titulo" → "Más de Fútbol Nacional", o "Más noticias" si la nota
 *                           no tiene categoría principal.
 */
add_action(
	'init',
	function () {
		if ( ! function_exists( 'register_block_bindings_source' ) ) {
			return;
		}
		register_block_bindings_source(
			'futbolbo/datos',
			array(
				'label'              => __( 'FutbolBO', 'futbolbo' ),
				'get_value_callback' => function ( $args ) {
					switch ( $args['clave'] ?? '' ) {
						case 'anio':
							return esc_html( wp_date( 'Y' ) );
						case 'legal':
							/* translators: %s: año actual. */
							return esc_html( sprintf( __( '© %s El Líder de los Deportes. Todos los derechos reservados.', 'futbolbo' ), wp_date( 'Y' ) ) );
						case 'relacionadas-titulo':
							$principal = is_singular( 'post' ) ? futbolbo_categoria_principal( get_queried_object_id() ) : null;
							/* translators: %s: nombre de la sección. */
							return $principal ? esc_html( sprintf( __( 'Más de %s', 'futbolbo' ), $principal->name ) ) : esc_html__( 'Más noticias', 'futbolbo' );
					}
					return null;
				},
			)
		);
	}
);

/**
 * La página Apóyanos (dirección /apoyanos/), si está publicada.
 *
 * @return WP_Post|null
 */
function futbolbo_pagina_apoyanos() {
	static $pagina = false;
	if ( false === $pagina ) {
		$encontrada = get_page_by_path( 'apoyanos' );
		$pagina     = ( $encontrada && 'publish' === $encontrada->post_status ) ? $encontrada : null;
	}
	return $pagina;
}

/**
 * Banner "Apoya al Líder" (espacio F) al final de cada nota. No se vende: es la
 * campaña propia de donaciones y lleva a la página Apóyanos.
 *
 * @return string HTML, o vacío si la página no existe todavía.
 */
function futbolbo_html_apoya() {
	$pagina = futbolbo_pagina_apoyanos();
	if ( ! $pagina || ! is_singular( 'post' ) ) {
		return '';
	}
	return sprintf(
		'<aside class="apoya" aria-label="%1$s"><div class="apoya__texto"><p class="apoya__titulo">%1$s</p><p>%2$s</p></div><a class="wp-element-button apoya__boton" href="%3$s">%4$s</a></aside>',
		esc_html__( 'Apoya al Líder de los Deportes', 'futbolbo' ),
		esc_html__( '¿Te gustó la nota? Ayúdanos a seguir con una donación por QR desde tu banco.', 'futbolbo' ),
		esc_url( get_permalink( $pagina ) ),
		esc_html__( 'Apoyar con QR', 'futbolbo' )
	);
}

/**
 * Botón "Descargar QR" debajo de la imagen con la clase "qr-apoyanos". En el
 * teléfono no se puede escanear la propia pantalla: se guarda la imagen y se
 * sube desde la galería en la app del banco.
 */
add_filter(
	'render_block_core/image',
	function ( $html, $block ) {
		if ( ! str_contains( ' ' . ( $block['attrs']['className'] ?? '' ) . ' ', ' qr-apoyanos ' ) ) {
			return $html;
		}
		$p = new WP_HTML_Tag_Processor( $html );
		if ( ! $p->next_tag( 'img' ) || ! $p->get_attribute( 'src' ) ) {
			return ''; // Todavía no se subió el QR.
		}
		$archivo = ! empty( $block['attrs']['id'] ) ? wp_get_attachment_url( (int) $block['attrs']['id'] ) : $p->get_attribute( 'src' );
		return $html . sprintf(
			'<p class="apoyanos__descargar"><a class="wp-element-button" href="%1$s" download="qr-el-lider-de-los-deportes">%2$s</a></p>',
			esc_url( $archivo ),
			esc_html__( 'Descargar QR', 'futbolbo' )
		);
	},
	10,
	2
);
