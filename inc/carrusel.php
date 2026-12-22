<?php
/**
 * Carrusel de la portada: las 5 notas más recientes.
 *
 * Es una consulta normal (patterns/portada-principal.php) con la clase
 * "carrusel". El CSS la convierte en una fila con desplazamiento horizontal y
 * puntos de anclaje (scroll-snap), así que deslizar funciona aunque no cargue
 * JavaScript. assets/js/carrusel.js agrega flechas, puntos y teclado. No gira
 * solo: los carruseles automáticos son difíciles de leer y de usar con lector de
 * pantalla.
 *
 * @package FutbolBO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		wp_register_script(
			'futbolbo-carrusel',
			get_theme_file_uri( 'assets/js/carrusel.js' ),
			array(),
			(string) filemtime( get_theme_file_path( 'assets/js/carrusel.js' ) ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

add_filter(
	'render_block_core/query',
	function ( $html, $block ) {
		$clases = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
		if ( ! str_contains( $clases, ' carrusel ' ) || '' === $html ) {
			return $html;
		}

		// La región se anuncia como carrusel a los lectores de pantalla.
		$p = new WP_HTML_Tag_Processor( $html );
		if ( $p->next_tag() ) {
			$p->set_attribute( 'role', 'region' );
			$p->set_attribute( 'aria-roledescription', __( 'carrusel', 'futbolbo' ) );
			$p->set_attribute( 'aria-label', __( 'Últimas noticias', 'futbolbo' ) );
		}
		$html = $p->get_updated_html();

		$flecha    = '<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		$controles = sprintf(
			'<div class="carrusel__controles"><button type="button" class="carrusel__flecha carrusel__flecha--atras" data-dir="-1" aria-label="%1$s">%3$s</button><div class="carrusel__puntos" role="group" aria-label="%4$s"></div><button type="button" class="carrusel__flecha" data-dir="1" aria-label="%2$s">%3$s</button></div>',
			esc_attr__( 'Nota anterior', 'futbolbo' ),
			esc_attr__( 'Nota siguiente', 'futbolbo' ),
			$flecha,
			esc_attr__( 'Elegir nota', 'futbolbo' )
		);

		// Los controles van al final, dentro del bloque Consulta.
		$cierre = strrpos( $html, '</div>' );
		if ( false !== $cierre ) {
			$html = substr_replace( $html, $controles . '</div>', $cierre, strlen( '</div>' ) );
		}

		wp_enqueue_script( 'futbolbo-carrusel' );
		return $html;
	},
	10,
	2
);
