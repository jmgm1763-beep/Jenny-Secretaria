<?php
/**
 * Páginas de servicio (/servicios/<nombre>/) y página del autor.
 *
 * Cada línea de negocio tiene su propia página indexable, con sus preguntas frecuentes
 * (bloque «Detalles» del editor), datos estructurados Service + FAQPage y proyectos relacionados.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipo de contenido «Servicio».
 */
function nexxus_register_services() {
	register_post_type(
		'nexxus_servicio',
		array(
			'labels'             => array(
				'name'               => 'Servicios',
				'singular_name'      => 'Servicio',
				'add_new'            => 'Añadir servicio',
				'add_new_item'       => 'Añadir servicio',
				'edit_item'          => 'Editar servicio',
				'view_item'          => 'Ver servicio',
				'all_items'          => 'Todos los servicios',
				'not_found'          => 'Todavía no hay servicios.',
				'menu_name'          => 'Servicios',
				'featured_image'     => 'Imagen principal',
				'set_featured_image' => 'Elegir imagen principal',
			),
			'public'             => true,
			'show_in_rest'       => true,
			'show_in_nav_menus'  => true,
			'has_archive'        => 'servicios',
			'rewrite'            => array(
				'slug'       => 'servicios',
				'with_front' => false,
			),
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-hammer',
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes', 'custom-fields' ),
		)
	);
	register_post_meta(
		'nexxus_servicio',
		'_nexxus_line',
		array(
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'nexxus_register_services' );

/**
 * Servicios publicados, en el orden del escritorio.
 */
function nexxus_get_services() {
	return get_posts(
		array(
			'post_type'      => 'nexxus_servicio',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Dirección del listado de servicios.
 */
function nexxus_services_url() {
	$url = get_post_type_archive_link( 'nexxus_servicio' );
	return $url ? $url : home_url( '/servicios/' );
}

/**
 * Página de servicio publicada para una línea (a, b, c, d), o cadena vacía.
 */
function nexxus_service_url_for_line( $letter ) {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		foreach ( nexxus_get_services() as $s ) {
			$l = strtolower( (string) get_post_meta( $s->ID, '_nexxus_line', true ) );
			if ( $l && ! isset( $map[ $l ] ) ) {
				$map[ $l ] = get_permalink( $s );
			}
		}
	}
	$letter = strtolower( (string) $letter );
	return isset( $map[ $letter ] ) ? $map[ $letter ] : '';
}

/**
 * Formulario específico de cada línea (páginas de solicitud publicadas).
 */
function nexxus_service_request( $letter ) {
	$by_line = array(
		'a' => array( 'busco-activo', 'Busco un activo' ),
		'b' => array( 'solicitud-estudio-proyecto', 'Solicitar estudio de proyecto' ),
		'c' => array( 'estudio-municipal', 'Solicitar estudio municipal' ),
		'd' => array( 'solicitud-estudio-nave', 'Solicitar estudio de nave' ),
	);
	$letter = strtolower( (string) $letter );
	if ( ! isset( $by_line[ $letter ] ) ) {
		return array();
	}
	$page = get_page_by_path( $by_line[ $letter ][0] );
	if ( ! $page || 'publish' !== $page->post_status ) {
		return array();
	}
	return array(
		'url'   => get_permalink( $page ),
		'label' => $by_line[ $letter ][1],
	);
}

/**
 * Botones de solicitud de cada línea. La consultoría ofrece dos caminos: vender/valorar y buscar.
 */
function nexxus_service_requests( $letter ) {
	$out = array();
	if ( 'a' === strtolower( (string) $letter ) && function_exists( 'nexxus_template_page' ) && nexxus_template_page( 'template-valoracion.php' ) ) {
		$out[] = array(
			'url'   => nexxus_valuation_url(),
			'label' => 'Valorar mi activo',
		);
	}
	$one = nexxus_service_request( $letter );
	if ( ! $one && 'a' === strtolower( (string) $letter ) ) {
		$one = array(
			'url'   => ( function_exists( 'nexxus_get_assets' ) && nexxus_get_assets( 1 ) ) ? nexxus_properties_url() : nexxus_anchor( 'contacto' ),
			'label' => 'Busco un activo',
		);
	}
	if ( $one ) {
		$out[] = $one;
	}
	return $out;
}

/**
 * Preguntas y respuestas de un contenido (bloques «Detalles»).
 */
function nexxus_content_faqs( $content ) {
	$out = array();
	if ( preg_match_all( '#<details[^>]*>\s*<summary[^>]*>(.*?)</summary>(.*?)</details>#is', (string) $content, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $row ) {
			$q = trim( wp_strip_all_tags( $row[1] ) );
			$a = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $row[2] ) ) );
			if ( $q && $a ) {
				$out[] = array( $q, $a );
			}
		}
	}
	return $out;
}

/**
 * Página del autor publicada (plantilla «Autor»), o null.
 */
function nexxus_author_page() {
	static $page = false;
	if ( false === $page ) {
		$found = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => 1,
				'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => 'template-autor.php', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$page = $found ? $found[0] : null;
	}
	return $page;
}

/**
 * Dirección que identifica al autor: su página si existe; si no, la portada.
 */
function nexxus_author_url() {
	$page = nexxus_author_page();
	return $page ? get_permalink( $page ) : trailingslashit( home_url() );
}

/**
 * Perfiles personales del autor (LinkedIn, etc.), uno por línea en Personalizar.
 */
function nexxus_author_same_as() {
	$urls = array();
	foreach ( preg_split( '/\s+/', (string) get_theme_mod( 'nexxus_author_same_as', '' ) ) as $u ) {
		$u = esc_url_raw( trim( $u ) );
		if ( $u ) {
			$urls[] = $u;
		}
	}
	return $urls;
}

/**
 * Datos estructurados de cada servicio: Service + FAQPage.
 */
function nexxus_service_schema() {
	if ( ! is_singular( 'nexxus_servicio' ) ) {
		return;
	}
	$post  = get_queried_object();
	$home  = trailingslashit( home_url() );
	$url   = get_permalink( $post );
	$graph = array(
		array(
			'@type'       => 'Service',
			'@id'         => $url . '#servicio',
			'name'        => wp_strip_all_tags( get_the_title( $post ) ),
			'serviceType' => wp_strip_all_tags( get_the_title( $post ) ),
			'description' => nexxus_article_excerpt( $post ),
			'url'         => $url,
			'provider'    => array( '@id' => $home . '#organization' ),
			'areaServed'  => array( '@type' => 'Country', 'name' => 'España' ),
			'image'       => has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'full' ) : nexxus_og_default_image(),
		),
	);
	$faqs = nexxus_content_faqs( $post->post_content );
	if ( $faqs ) {
		$faq = array(
			'@type'      => 'FAQPage',
			'@id'        => $url . '#preguntas',
			'mainEntity' => array(),
		);
		foreach ( $faqs as $f ) {
			$faq['mainEntity'][] = array(
				'@type'          => 'Question',
				'name'           => $f[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
			);
		}
		$graph[] = $faq;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'nexxus_service_schema', 20 );

/**
 * Datos estructurados de la página del autor: ProfilePage + Person.
 */
function nexxus_author_schema() {
	if ( ! is_page_template( 'template-autor.php' ) ) {
		return;
	}
	$home   = trailingslashit( home_url() );
	$url    = get_permalink();
	$person = array(
		'@type'       => 'Person',
		'@id'         => $home . '#josep-m-gonzalez',
		'name'        => nexxus_opt( 'contact_name' ),
		'jobTitle'    => nexxus_opt( 'contact_role' ),
		'description' => nexxus_author_bio(),
		'url'         => $url,
		'worksFor'    => array( '@id' => $home . '#organization' ),
		'knowsAbout'  => array( 'Consultoría inmobiliaria', 'Activos terciarios e industriales', 'Naves industriales', 'Construcción industrializada', 'Steel frame (LGSF)', 'Vivienda asequible', 'Club deal inmobiliario' ),
	);
	$face = absint( get_theme_mod( 'nexxus_img_retrato', 0 ) );
	if ( $face ) {
		$person['image'] = wp_get_attachment_image_url( $face, 'medium_large' );
	}
	$same = nexxus_author_same_as();
	if ( $same ) {
		$person['sameAs'] = $same;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'ProfilePage',
		'@id'        => $url . '#perfil',
		'url'        => $url,
		'mainEntity' => $person,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'nexxus_author_schema', 20 );

/**
 * Tarjeta de servicio.
 */
function nexxus_service_card( $post ) {
	$link = get_permalink( $post );
	$line = strtoupper( (string) get_post_meta( $post->ID, '_nexxus_line', true ) );
	ob_start();
	?>
	<article class="scard">
		<?php if ( $line ) : ?>
			<p class="scard__line">Línea <?php echo esc_html( $line ); ?></p>
		<?php endif; ?>
		<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
		<p class="scard__ex"><?php echo esc_html( nexxus_article_excerpt( $post ) ); ?></p>
		<p class="scard__more"><a href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( 'Ver el servicio: ' . get_the_title( $post ) ); ?>">Ver el servicio</a></p>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Páginas iniciales que aún no existen (servicios y autor).
 */
function nexxus_seed_services_missing() {
	$missing = array();
	foreach ( nexxus_seed_services_data() as $s ) {
		$found = get_posts(
			array(
				'post_type'   => 'nexxus_servicio',
				'name'        => $s['slug'],
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( ! $found ) {
			$missing[] = $s;
		}
	}
	return $missing;
}

/**
 * ¿Falta la página del autor?
 */
function nexxus_seed_author_missing() {
	$a     = nexxus_seed_author_page_data();
	$found = get_posts(
		array(
			'post_type'   => 'page',
			'name'        => $a['slug'],
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return ! $found;
}

/**
 * Aviso en el escritorio: crear las páginas iniciales.
 */
function nexxus_services_seed_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'edit-nexxus_servicio', 'edit-page' ), true ) || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	if ( isset( $_GET['nx_services_seeded'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>Páginas creadas como <strong>borrador</strong> en <em>Servicios</em> y en <em>Páginas</em>. Revíselas y pulse «Publicar». En la página del autor, complete los textos entre corchetes antes de publicarla.</p></div>';
	}
	$missing = nexxus_seed_services_missing();
	$author  = nexxus_seed_author_missing();
	if ( ! $missing && ! $author ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<p><strong>NEXXUS · Posicionamiento.</strong> Hay <?php echo esc_html( count( $missing ) ); ?> páginas de servicio<?php echo $author ? ' y la página «Sobre Josep M. González»' : ''; ?> preparadas. Cada servicio tendrá su propia dirección en Google (por ejemplo, /servicios/naves-industriales-llave-en-mano/). Se crean como borrador para que las revise antes de publicarlas.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nexxus_seed_services">
			<?php wp_nonce_field( 'nexxus_seed_services', 'nexxus_seed_services_nonce' ); ?>
			<p><button class="button button-primary" type="submit">Crear páginas (borrador)</button></p>
		</form>
	</div>
	<?php
}
add_action( 'admin_notices', 'nexxus_services_seed_notice' );

/**
 * Crea las páginas que falten, siempre como borrador.
 */
function nexxus_handle_seed_services() {
	if ( ! current_user_can( 'edit_pages' ) || ! isset( $_POST['nexxus_seed_services_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexxus_seed_services_nonce'] ) ), 'nexxus_seed_services' ) ) {
		wp_die( 'No tiene permiso para esta acción.' );
	}
	$order = array( 'a' => 1, 'b' => 2, 'c' => 3, 'd' => 4 );
	foreach ( nexxus_seed_services_missing() as $s ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'nexxus_servicio',
				'post_status'  => 'draft',
				'post_name'    => $s['slug'],
				'post_title'   => $s['title'],
				'post_excerpt' => $s['excerpt'],
				'post_content' => nexxus_blocks_from( $s['body'] ),
				'menu_order'   => isset( $order[ $s['line'] ] ) ? $order[ $s['line'] ] : 0,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_nexxus_line', $s['line'] );
		}
	}
	if ( nexxus_seed_author_missing() ) {
		$a  = nexxus_seed_author_page_data();
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_name'    => $a['slug'],
				'post_title'   => $a['title'],
				'post_excerpt' => $a['excerpt'],
				'post_content' => nexxus_blocks_from( $a['body'] ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', 'template-autor.php' );
		}
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=nexxus_servicio&nx_services_seeded=1' ) );
	exit;
}
add_action( 'admin_post_nexxus_seed_services', 'nexxus_handle_seed_services' );

/**
 * La página del autor no se publica con los huecos «[COMPLETAR…]» sin rellenar: se avisa en el editor.
 */
function nexxus_author_placeholder_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'page' !== $screen->id ) {
		return;
	}
	$post = get_post();
	if ( $post && false !== strpos( (string) $post->post_content, '[COMPLETAR' ) ) {
		echo '<div class="notice notice-warning"><p>Esta página contiene textos <strong>[COMPLETAR…]</strong>. Sustitúyalos por datos reales antes de publicarla.</p></div>';
	}
}
add_action( 'admin_notices', 'nexxus_author_placeholder_notice' );

/**
 * Activos sin fotografía: fuera del índice de Google hasta que tengan imágenes (contenido pobre).
 */
function nexxus_thin_asset() {
	return is_singular( 'nexxus_activo' ) && ! has_post_thumbnail( get_queried_object_id() );
}

function nexxus_thin_robots( $robots ) {
	if ( nexxus_thin_asset() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['index'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'nexxus_thin_robots', 99 );

function nexxus_thin_header() {
	if ( nexxus_thin_asset() && ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, follow', true );
	}
}
add_action( 'template_redirect', 'nexxus_thin_header' );

/**
 * Texto alternativo de las imágenes: si está vacío, se toma el de la biblioteca de medios
 * o, en las imágenes destacadas, el título del contenido al que pertenecen.
 */
function nexxus_thumb_ctx_begin( $post_id ) {
	$GLOBALS['nexxus_thumb_ctx'] = (int) $post_id;
}
add_action( 'begin_fetch_post_thumbnail_html', 'nexxus_thumb_ctx_begin' );

function nexxus_thumb_ctx_end() {
	unset( $GLOBALS['nexxus_thumb_ctx'] );
}
add_action( 'end_fetch_post_thumbnail_html', 'nexxus_thumb_ctx_end' );

function nexxus_image_alt( $attr, $attachment ) {
	if ( isset( $attr['alt'] ) && '' !== trim( (string) $attr['alt'] ) ) {
		return $attr;
	}
	$alt = trim( (string) get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ) );
	if ( '' === $alt && ! empty( $GLOBALS['nexxus_thumb_ctx'] ) ) {
		$alt = wp_strip_all_tags( get_the_title( $GLOBALS['nexxus_thumb_ctx'] ) );
	}
	if ( '' !== $alt ) {
		$attr['alt'] = $alt;
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'nexxus_image_alt', 20, 2 );

/**
 * Aviso si existe un robots.txt físico, que anula el que genera el tema (mapa del sitio y rastreadores de IA).
 */
function nexxus_robots_file_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'dashboard' !== $screen->id || ! current_user_can( 'manage_options' ) || ! file_exists( ABSPATH . 'robots.txt' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>NEXXUS · robots.txt.</strong> Hay un archivo <code>robots.txt</code> en la carpeta principal del servidor. Mientras exista, no se publican la dirección del mapa del sitio ni los permisos para los asistentes de IA que añade el tema. Puede borrarlo desde el gestor de archivos del hosting o editarlo con su plugin de SEO.</p></div>';
}
add_action( 'admin_notices', 'nexxus_robots_file_notice' );
