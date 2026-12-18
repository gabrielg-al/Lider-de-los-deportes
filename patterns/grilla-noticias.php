<?php
/**
 * Title: Grilla de noticias
 * Slug: futbolbo/grilla-noticias
 * Categories: futbolbo
 * Inserter: no
 * Description: Grilla responsive de noticias que usa la consulta principal de la página (portada, categoría, etiqueta o búsqueda).
 *
 * @package FutbolBO
 */

?>
<!-- wp:query {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true}} -->
<div class="wp-block-query">
	<!-- wp:post-template {"className":"news-grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
		<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
		<!-- wp:post-terms {"term":"category"} /-->
		<!-- wp:post-title {"isLink":true,"level":2} /-->
		<!-- wp:post-date /-->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
		<!-- wp:query-pagination-previous {"label":"Anteriores"} /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next {"label":"Siguientes"} /-->
	<!-- /wp:query-pagination -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p>No encontramos noticias aquí todavía.</p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
