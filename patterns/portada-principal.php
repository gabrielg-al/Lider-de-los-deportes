<?php
/**
 * Title: Portada: carrusel y lo último
 * Slug: futbolbo/portada-principal
 * Categories: futbolbo
 * Inserter: no
 * Description: Carrusel con las 5 notas más recientes, las 3 siguientes debajo y la columna "Lo último" con las 6 posteriores (notas 9 a 14).
 *
 * @package FutbolBO
 */

$siguientes = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/page/2/' );
?>
<!-- wp:columns {"className":"portada-principal"} -->
<div class="wp-block-columns portada-principal">
	<!-- wp:column {"width":"66.66%"} -->
	<div class="wp-block-column" style="flex-basis:66.66%">
		<!-- wp:query {"queryId":11,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"portada-principal__destacada carrusel"} -->
		<div class="wp-block-query portada-principal__destacada carrusel">
			<!-- wp:post-template -->
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","sizeSlug":"large"} /-->
				<!-- wp:post-terms {"term":"category"} /-->
				<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"xx-large"} /-->
				<!-- wp:post-date /-->
			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->

		<!-- wp:query {"queryId":12,"query":{"perPage":3,"pages":0,"offset":5,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"portada-principal__secundarias"} -->
		<div class="wp-block-query portada-principal__secundarias">
			<!-- wp:post-template {"className":"news-grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"12rem"}} -->
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","sizeSlug":"medium_large"} /-->
				<!-- wp:post-terms {"term":"category"} /-->
				<!-- wp:post-title {"isLink":true,"level":3} /-->
				<!-- wp:post-date /-->
			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"33.33%"} -->
	<div class="wp-block-column" style="flex-basis:33.33%">
		<!-- wp:group {"tagName":"aside","className":"is-style-superficie lo-ultimo","layout":{"type":"default"}} -->
		<aside class="wp-block-group is-style-superficie lo-ultimo">
			<!-- wp:heading {"className":"seccion-titulo"} -->
			<h2 class="wp-block-heading seccion-titulo"><?php esc_html_e( 'Lo último', 'futbolbo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:query {"queryId":13,"query":{"perPage":6,"pages":0,"offset":8,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
			<div class="wp-block-query">
				<!-- wp:post-template -->
					<!-- wp:post-terms {"term":"category"} /-->
					<!-- wp:post-title {"isLink":true,"level":3} /-->
					<!-- wp:post-date /-->
				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"width":100} -->
				<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $siguientes ); ?>"><?php esc_html_e( 'Ver más noticias', 'futbolbo' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</aside>
		<!-- /wp:group -->

		<!-- wp:template-part {"slug":"anuncio-lo-ultimo","area":"uncategorized"} /-->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
