<?php
/**
 * Title: Página: Apóyanos
 * Slug: futbolbo/pagina-apoyanos
 * Categories: futbolbo
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1200
 * Description: Página de donaciones con QR. Crea una página llamada "Apóyanos" (dirección /apoyanos/), elige este diseño, sube el QR de tu banco y completa el titular. Los textos en gris son ayudas que solo se ven en el editor.
 *
 * @package FutbolBO
 */

?>
<!-- wp:paragraph {"className":"apoyanos__intro","fontSize":"large"} -->
<p class="apoyanos__intro has-large-font-size"><?php esc_html_e( 'El deporte siempre tiene una historia que contar. En El Líder de los Deportes trabajamos día a día para llevarte la actualidad, las noticias y las historias que hacen vibrar al mundo deportivo.', 'futbolbo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tu aporte nos ayuda a seguir creciendo, mejorar nuestro contenido y llegar a más personas. Cada colaboración cuenta y nos impulsa a continuar.', 'futbolbo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '¡Gracias por apoyar nuestro trabajo y ser parte de El Líder!', 'futbolbo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"apoyanos"} -->
<div class="wp-block-columns apoyanos">
	<!-- wp:column {"width":"42%"} -->
	<div class="wp-block-column" style="flex-basis:42%">
		<!-- wp:group {"className":"is-style-tarjeta apoyanos__qr","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-tarjeta apoyanos__qr">
			<!-- wp:image {"sizeSlug":"full","className":"qr-apoyanos"} -->
			<figure class="wp-block-image size-full qr-apoyanos"><img alt=""/><figcaption class="wp-element-caption"><?php esc_html_e( 'Escanéalo con la app de tu banco', 'futbolbo' ); ?></figcaption></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"placeholder":"<?php echo esc_attr__( 'Titular: nombre completo, tal como lo muestra tu banco al pagar', 'futbolbo' ); ?>","className":"apoyanos__titular"} -->
			<p class="apoyanos__titular"></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"placeholder":"<?php echo esc_attr__( 'Banco (opcional)', 'futbolbo' ); ?>","fontSize":"small"} -->
			<p class="has-small-font-size"></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"58%"} -->
	<div class="wp-block-column" style="flex-basis:58%">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Cómo donar', 'futbolbo' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:list {"ordered":true,"className":"apoyanos__pasos"} -->
		<ol class="wp-block-list apoyanos__pasos">
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Abre la app de tu banco o billetera y elige "Pagar con QR".', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Escanea el código. Si estás en el teléfono, toca "Descargar QR" y súbelo desde tu galería.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Revisa que el titular que muestra tu banco sea el mismo de esta página.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Escribe el monto que quieras y confirma.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
		</ol>
		<!-- /wp:list -->

		<!-- wp:paragraph {"className":"apoyanos__montos"} -->
		<p class="apoyanos__montos"><?php esc_html_e( 'Montos sugeridos:', 'futbolbo' ); ?> <strong>Bs 10</strong> · <strong>Bs 20</strong> · <strong>Bs 50</strong></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'En qué usamos tu aporte', 'futbolbo' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Tu aporte nos ayuda a fortalecer nuestro trabajo de calidad y seguir creciendo como medio deportivo.', 'futbolbo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list -->
		<ul class="wp-block-list">
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Coberturas y seguimiento de acontecimientos deportivos.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Producción de contenido periodístico y audiovisual.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Entrevistas, reportajes e historias de sus protagonistas.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Mejoras en nuestra plataforma digital.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Equipamiento y herramientas de trabajo.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><?php esc_html_e( 'Mayor alcance y difusión de la información deportiva.', 'futbolbo' ); ?></li>
			<!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Cada colaboración nos permite seguir haciendo periodismo y estar más cerca de lo que te apasiona.', 'futbolbo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"placeholder":"<?php echo esc_attr__( 'Aclaración opcional. Por ejemplo: los aportes son donaciones y no son deducibles de impuestos.', 'futbolbo' ); ?>","className":"apoyanos__nota","fontSize":"small"} -->
		<p class="apoyanos__nota has-small-font-size"></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
