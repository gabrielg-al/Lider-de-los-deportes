<?php
/**
 * Title: Portada: secciones
 * Slug: futbolbo/secciones-portada
 * Categories: futbolbo
 * Inserter: no
 * Description: Un bloque por sección con sus últimas notas. Para cambiar las secciones de la portada, edita la lista de abajo.
 *
 * @package FutbolBO
 */

/*
 * Secciones de la portada, en orden. Elegidas por cuánto publican: en los
 * últimos 60 días (a dic. 2026) Fútbol Nacional tuvo 11 notas, Fútbol Mundial
 * 10, Selección 5 y Multideportivo 2, por eso esta última muestra solo 3.
 * Se buscan por slug porque los ID de categoría cambian entre local y producción.
 */
$secciones = array(
	array( 'slug' => 'futbol-nacional',   'titulo' => __( 'Fútbol Nacional', 'futbolbo' ), 'notas' => 4 ),
	array( 'slug' => 'seleccion-bolivia', 'titulo' => __( 'Selección', 'futbolbo' ),       'notas' => 4 ),
	array( 'slug' => 'futbol-mundial',    'titulo' => __( 'Fútbol Mundial', 'futbolbo' ),  'notas' => 4 ),
	array( 'slug' => 'multideportivo',    'titulo' => __( 'Multideportivo', 'futbolbo' ),  'notas' => 3 ),
);

$query_id  = 20;
$mostradas = 0;
foreach ( $secciones as $seccion ) :
	$categoria = get_term_by( 'slug', $seccion['slug'], 'category' );
	if ( ! $categoria ) {
		continue;
	}
	$enlace = get_term_link( $categoria );
	++$query_id;
	?>
<!-- wp:group {"tagName":"section","className":"seccion-portada","layout":{"type":"default"}} -->
<section class="wp-block-group seccion-portada">
	<!-- wp:group {"className":"seccion-portada__cabecera","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group seccion-portada__cabecera">
		<!-- wp:heading {"className":"seccion-titulo"} -->
		<h2 class="wp-block-heading seccion-titulo"><a href="<?php echo esc_url( $enlace ); ?>"><?php echo esc_html( $seccion['titulo'] ); ?></a></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"seccion-portada__ver-todo"} -->
		<p class="seccion-portada__ver-todo"><a href="<?php echo esc_url( $enlace ); ?>"><?php esc_html_e( 'Ver todo', 'futbolbo' ); ?><span class="screen-reader-text"> <?php echo esc_html( $seccion['titulo'] ); ?></span></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":<?php echo (int) $query_id; ?>,"query":{"perPage":<?php echo (int) $seccion['notas']; ?>,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"futbolboCategoria":"<?php echo esc_attr( $seccion['slug'] ); ?>","futbolboSinPortada":true}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"news-grid","layout":{"type":"grid","columnCount":<?php echo (int) $seccion['notas']; ?>,"minimumColumnWidth":"14rem"}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","sizeSlug":"medium_large"} /-->
			<!-- wp:post-terms {"term":"category"} /-->
			<!-- wp:post-title {"isLink":true,"level":3} /-->
			<!-- wp:post-date /-->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
	<?php
	// Espacio B: entre la 2.ª sección (Selección) y la 3.ª (Fútbol Mundial).
	if ( 2 === ++$mostradas ) :
		?>
<!-- wp:template-part {"slug":"anuncio-entre-secciones","area":"uncategorized"} /-->
		<?php
	endif;
endforeach;
