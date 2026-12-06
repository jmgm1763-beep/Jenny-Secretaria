<?php
/**
 * Análisis y actualidad: artículos propios sin fecha visible.
 *
 * Listado en /actualidad/ y cada artículo en /actualidad/<nombre>/.
 * La fecha no se muestra al visitante, pero sí se declara a los buscadores
 * (datePublished y dateModified en los datos estructurados), como recomienda Google.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipo de contenido «Artículo».
 */
function nexxus_register_articles() {
	register_post_type(
		'nexxus_articulo',
		array(
			'labels'             => array(
				'name'                  => 'Artículos',
				'singular_name'         => 'Artículo',
				'add_new'               => 'Añadir artículo',
				'add_new_item'          => 'Añadir artículo',
				'edit_item'             => 'Editar artículo',
				'view_item'             => 'Ver artículo',
				'search_items'          => 'Buscar artículos',
				'not_found'             => 'Todavía no hay artículos.',
				'all_items'             => 'Todos los artículos',
				'menu_name'             => 'Actualidad',
				'featured_image'        => 'Imagen principal',
				'set_featured_image'    => 'Elegir imagen principal',
				'remove_featured_image' => 'Quitar imagen principal',
			),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'show_in_nav_menus'  => true,
			'has_archive'        => 'actualidad',
			'rewrite'            => array(
				'slug'       => 'actualidad',
				'with_front' => false,
			),
			'menu_position'      => 21,
			'menu_icon'          => 'dashicons-media-text',
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
}
add_action( 'init', 'nexxus_register_articles' );

/**
 * Artículos publicados, del más reciente al más antiguo.
 */
function nexxus_get_articles( $limit = 12, $exclude = 0 ) {
	return get_posts(
		array(
			'post_type'      => 'nexxus_articulo',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'post__not_in'   => $exclude ? array( $exclude ) : array(),
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);
}

/**
 * Dirección del listado.
 */
function nexxus_articles_url() {
	$url = get_post_type_archive_link( 'nexxus_articulo' );
	return $url ? $url : home_url( '/actualidad/' );
}

/**
 * Minutos de lectura (dato útil que sustituye a la fecha).
 */
function nexxus_reading_time( $post ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) );
	return max( 2, (int) round( $words / 200 ) );
}

/**
 * Resumen del artículo.
 */
function nexxus_article_excerpt( $post ) {
	$post = get_post( $post );
	if ( has_excerpt( $post ) ) {
		return wp_strip_all_tags( get_the_excerpt( $post ) );
	}
	return wp_trim_words( wp_strip_all_tags( $post->post_content ), 34, '…' );
}

/**
 * Tarjeta de artículo.
 */
function nexxus_article_card( $post, $dark = false ) {
	$link = get_permalink( $post );
	ob_start();
	?>
	<article class="acard<?php echo $dark ? ' acard--dark' : ''; ?>">
		<a class="acard__img<?php echo has_post_thumbnail( $post ) ? '' : ' acard__img--empty'; ?>" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail( $post ) ) : ?>
				<?php echo get_the_post_thumbnail( $post, 'nexxus-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
			<?php else : ?>
				<?php echo nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</a>
		<p class="acard__meta">Análisis · <?php echo esc_html( nexxus_reading_time( $post ) ); ?> min de lectura</p>
		<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
		<p class="acard__ex"><?php echo esc_html( nexxus_article_excerpt( $post ) ); ?></p>
		<p class="acard__more"><a href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( 'Leer: ' . get_the_title( $post ) ); ?>">Leer el análisis</a></p>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Texto «Sobre el autor» (editable en Personalizar > NEXXUS · Contacto rápido y SEO).
 */
function nexxus_author_bio() {
	$bio = trim( (string) get_theme_mod( 'nexxus_author_bio', '' ) );
	if ( '' !== $bio ) {
		return $bio;
	}
	return 'Consultor inmobiliario y director de NEXXUS Advisor. Coordina a los especialistas del ecosistema NEXXUS en activos terciarios e industriales, vivienda y construcción industrializada, con un único interlocutor desde el suelo hasta la entrega.';
}

/**
 * Datos estructurados de cada artículo (con fechas para buscadores, no visibles).
 */
function nexxus_article_schema() {
	if ( ! is_singular( 'nexxus_articulo' ) ) {
		return;
	}
	$post  = get_queried_object();
	$home  = trailingslashit( home_url() );
	$image = has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'full' ) : nexxus_og_default_image();
	$data  = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'@id'              => get_permalink( $post ) . '#articulo',
		'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
		'description'      => nexxus_article_excerpt( $post ),
		'datePublished'    => get_post_time( 'c', true, $post ),
		'dateModified'     => get_post_modified_time( 'c', true, $post ),
		'inLanguage'       => 'es-ES',
		'mainEntityOfPage' => get_permalink( $post ),
		'image'            => $image,
		'author'           => array(
			'@type'    => 'Person',
			'@id'      => $home . '#josep-m-gonzalez',
			'name'     => nexxus_opt( 'contact_name' ),
			'jobTitle' => nexxus_opt( 'contact_role' ),
			'url'      => nexxus_author_url(),
		),
		'publisher'        => array(
			'@type' => 'Organization',
			'@id'   => $home . '#organization',
			'name'  => 'NEXXUS Advisor',
			'logo'  => array(
				'@type' => 'ImageObject',
				'url'   => get_template_directory_uri() . '/assets/img/og-nexxus.jpg',
			),
		),
		'isAccessibleForFree' => true,
		'about'            => array( 'Construcción industrializada', 'Vivienda', 'Inversión inmobiliaria' ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'nexxus_article_schema', 20 );

/**
 * Aviso en el listado de artículos: crear los artículos iniciales.
 */
function nexxus_articles_seed_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-nexxus_articulo' !== $screen->id || ! current_user_can( 'edit_posts' ) || ! function_exists( 'nexxus_seed_articles_data' ) ) {
		return;
	}
	if ( isset( $_GET['nx_seeded'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>Artículos iniciales creados como <strong>borrador</strong>. Revíselos, ajuste lo que necesite y pulse «Publicar».</p></div>';
	}
	$missing = nexxus_seed_articles_missing();
	if ( ! $missing ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<p><strong>Análisis y actualidad.</strong> Hay <?php echo esc_html( count( $missing ) ); ?> artículos redactados para empezar (Plan Estatal de Vivienda, financiación de la construcción industrializada y el ecosistema REMAGIN · CUALIMETAL · DS Consultores). Se crean como borrador para que los revise antes de publicarlos.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nexxus_seed_articles">
			<?php wp_nonce_field( 'nexxus_seed_articles', 'nexxus_seed_nonce' ); ?>
			<p><button class="button button-primary" type="submit">Crear artículos iniciales (borrador)</button></p>
		</form>
	</div>
	<?php
}
add_action( 'admin_notices', 'nexxus_articles_seed_notice' );

/**
 * Artículos iniciales que aún no existen (por su nombre en la URL).
 */
function nexxus_seed_articles_missing() {
	$missing = array();
	foreach ( nexxus_seed_articles_data() as $a ) {
		$found = get_posts(
			array(
				'post_type'   => 'nexxus_articulo',
				'name'        => $a['slug'],
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( ! $found ) {
			$missing[] = $a;
		}
	}
	return $missing;
}

/**
 * Convierte la estructura de un artículo en bloques del editor.
 */
function nexxus_blocks_from( $parts ) {
	$html = '';
	foreach ( $parts as $p ) {
		list( $type, $value ) = $p;
		if ( 'h' === $type ) {
			$html .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $value ) . "</h2><!-- /wp:heading -->\n\n";
		} elseif ( 'ul' === $type ) {
			$items = '';
			foreach ( $value as $li ) {
				$items .= '<!-- wp:list-item --><li>' . wp_kses( $li, array( 'strong' => array() ) ) . '</li><!-- /wp:list-item -->';
			}
			$html .= '<!-- wp:list --><ul class="wp-block-list">' . $items . "</ul><!-- /wp:list -->\n\n";
		} elseif ( 'faq' === $type ) {
			foreach ( $value as $qa ) {
				$html .= '<!-- wp:details {"className":"faq__item"} --><details class="wp-block-details faq__item"><summary>' . esc_html( $qa[0] ) . '</summary><!-- wp:paragraph --><p>' . wp_kses( $qa[1], array( 'strong' => array() ) ) . "</p><!-- /wp:paragraph --></details><!-- /wp:details -->\n\n";
			}
		} elseif ( 'src' === $type ) {
			$items = '';
			foreach ( $value as $s ) {
				$items .= '<!-- wp:list-item --><li><a href="' . esc_url( $s[1] ) . '" target="_blank" rel="noopener">' . esc_html( $s[0] ) . '</a></li><!-- /wp:list-item -->';
			}
			$html .= '<!-- wp:list {"className":"fuentes"} --><ul class="wp-block-list fuentes">' . $items . "</ul><!-- /wp:list -->\n\n";
		} else {
			$html .= '<!-- wp:paragraph --><p>' . wp_kses( $value, array( 'strong' => array(), 'em' => array() ) ) . "</p><!-- /wp:paragraph -->\n\n";
		}
	}
	return $html;
}

/**
 * Crea los artículos iniciales que falten, siempre como borrador.
 */
function nexxus_handle_seed_articles() {
	if ( ! current_user_can( 'edit_posts' ) || ! isset( $_POST['nexxus_seed_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexxus_seed_nonce'] ) ), 'nexxus_seed_articles' ) ) {
		wp_die( 'No tiene permiso para esta acción.' );
	}
	foreach ( nexxus_seed_articles_missing() as $a ) {
		wp_insert_post(
			array(
				'post_type'    => 'nexxus_articulo',
				'post_status'  => 'draft',
				'post_name'    => $a['slug'],
				'post_title'   => $a['title'],
				'post_excerpt' => $a['excerpt'],
				'post_content' => nexxus_blocks_from( $a['body'] ),
			)
		);
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=nexxus_articulo&nx_seeded=1' ) );
	exit;
}
add_action( 'admin_post_nexxus_seed_articles', 'nexxus_handle_seed_articles' );
