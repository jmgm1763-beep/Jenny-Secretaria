<?php
/**
 * Versión 1.16: portada más ligera, páginas propias (Ecosistema y Preguntas frecuentes)
 * y sustitución de la marca CUALIMETAL por NAVEXX.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imágenes que no deben mostrarse en la web (llevan una marca de terceros sin autorización).
 */
function nexxus_blocked_image( $attachment_id ) {
	$file = (string) get_post_meta( (int) $attachment_id, '_wp_attached_file', true );
	return '' !== $file && false !== stripos( $file, 'cualimetal' );
}

function nexxus_block_image_src( $image, $attachment_id ) {
	if ( ! is_admin() && nexxus_blocked_image( $attachment_id ) ) {
		return false;
	}
	return $image;
}
add_filter( 'wp_get_attachment_image_src', 'nexxus_block_image_src', 10, 2 );

function nexxus_block_thumbnail( $has, $post, $thumbnail_id ) {
	if ( $has && ! is_admin() && nexxus_blocked_image( $thumbnail_id ) ) {
		return false;
	}
	return $has;
}
add_filter( 'has_post_thumbnail', 'nexxus_block_thumbnail', 10, 3 );

/**
 * Página publicada que usa una plantilla del tema, o null.
 */
function nexxus_template_page( $template ) {
	static $cache = array();
	if ( ! array_key_exists( $template, $cache ) ) {
		$found              = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => 1,
				'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$cache[ $template ] = $found ? $found[0] : null;
	}
	return $cache[ $template ];
}

function nexxus_ecosystem_url() {
	$p = nexxus_template_page( 'template-ecosistema.php' );
	return $p ? get_permalink( $p ) : home_url( '/#ecosistema' );
}

function nexxus_faq_url() {
	$p = nexxus_template_page( 'template-faq.php' );
	return $p ? get_permalink( $p ) : home_url( '/' );
}

/**
 * Busca un archivo de la biblioteca por parte de su nombre.
 */
function nexxus_find_attachment( $needle ) {
	global $wpdb;
	$id = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id ASC LIMIT 1",
			'%' . $wpdb->esc_like( $needle ) . '%'
		)
	);
	return $id ? (int) $id : 0;
}

/**
 * Cambios de texto en los contenidos guardados (se aplican una sola vez).
 */
function nexxus_116_replacements() {
	return array(
		', partner del ecosistema NEXXUS, con más de 2.783 proyectos industriales ejecutados y luces libres de hasta 40 metros' => ', especialista del ecosistema NEXXUS en naves de estructura metálica fabricada en taller',
		', con más de 2.783 proyectos industriales ejecutados y luces libres de hasta 40 metros' => ', especialista del ecosistema NEXXUS en naves de estructura metálica fabricada en taller',
		'con CUALIMETAL, que suma más de 2.783 proyectos ejecutados y luces libres de hasta 40 metros' => 'con NAVEXX, especialista del ecosistema en naves de estructura metálica industrializada',
		'<li><strong>2.783 proyectos</strong> ejecutados y estructuras en <strong>53 países</strong>.</li>' => '<li>Naves industriales, logísticas y agroindustriales llave en mano.</li>',
		'<!-- wp:list-item --><li><strong>7 sistemas propios</strong> registrados y luces libres de hasta <strong>40 metros</strong>.</li><!-- /wp:list-item -->' => '',
		'naves logísticas y de producción, cubiertas para medianas, pabellones y estructuras fotovoltaicas, con fabricación propia' => 'naves logísticas y de producción, cubiertas para medianas y pabellones, con estructura metálica fabricada en taller',
		'CUALIMETAL' => 'NAVEXX',
		'Cualimetal' => 'NAVEXX',
	);
}

/**
 * Migración única a la versión 1.16.
 */
function nexxus_upgrade_116() {
	if ( get_option( 'nexxus_upgrade_116' ) ) {
		return;
	}
	update_option( 'nexxus_upgrade_116', 1 );

	// 1. Partner: CUALIMETAL pasa a NAVEXX (sin su web ni su logotipo).
	$term = get_term_by( 'slug', 'cualimetal', 'nexxus_partner' );
	if ( $term && ! is_wp_error( $term ) ) {
		wp_update_term( $term->term_id, 'nexxus_partner', array( 'name' => 'NAVEXX', 'slug' => 'navexx' ) );
	}
	$backup = array();
	foreach ( array( 'nexxus_url_cualimetal', 'nexxus_logo_cualimetal' ) as $mod ) {
		$backup[ $mod ] = get_theme_mod( $mod );
		remove_theme_mod( $mod );
	}

	// 2. Textos guardados: artículos, servicios, proyectos y páginas.
	$map   = nexxus_116_replacements();
	$posts = get_posts(
		array(
			'post_type'   => array( 'nexxus_articulo', 'nexxus_servicio', 'nexxus_proyecto', 'page' ),
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts' => -1,
		)
	);
	kses_remove_filters();
	foreach ( $posts as $p ) {
		$title   = strtr( $p->post_title, $map );
		$content = strtr( $p->post_content, $map );
		$excerpt = strtr( $p->post_excerpt, $map );
		$name    = str_replace( 'cualimetal', 'navexx', $p->post_name );
		if ( $title !== $p->post_title || $content !== $p->post_content || $excerpt !== $p->post_excerpt || $name !== $p->post_name ) {
			wp_update_post(
				array(
					'ID'           => $p->ID,
					'post_title'   => $title,
					'post_content' => $content,
					'post_excerpt' => $excerpt,
					'post_name'    => $name,
				)
			);
		}
	}

	if ( ! current_user_can( 'unfiltered_html' ) ) {
		kses_init_filters();
	}

	// 3. Imágenes de la nueva portada (de la biblioteca actual). Se guarda la configuración anterior.
	$images = array(
		'nexxus_img_hero'     => 'IMG_5380-HDR',
		'nexxus_img_linea_a'  => 'sfs2',
		'nexxus_img_linea_b'  => 'carrow-quarter',
		'nexxus_img_linea_c'  => 'paf.',
		'nexxus_img_linea_d'  => 'hexham-1',
	);
	foreach ( $images as $mod => $needle ) {
		$id = nexxus_find_attachment( $needle );
		if ( $id ) {
			$backup[ $mod ] = get_theme_mod( $mod );
			set_theme_mod( $mod, $id );
		}
	}
	update_option( 'nexxus_pre116_mods', $backup, false );

	// 4. Páginas propias: Ecosistema y Preguntas frecuentes.
	$pages = array(
		'template-ecosistema.php' => array( 'ecosistema', 'Ecosistema' ),
		'template-faq.php'        => array( 'preguntas-frecuentes', 'Preguntas frecuentes' ),
	);
	foreach ( $pages as $tpl => $d ) {
		$existing = get_page_by_path( $d[0] );
		if ( $existing ) {
			if ( ! get_post_meta( $existing->ID, '_wp_page_template', true ) || 'default' === get_post_meta( $existing->ID, '_wp_page_template', true ) ) {
				update_post_meta( $existing->ID, '_wp_page_template', $tpl );
			}
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_name'   => $d[0],
				'post_title'  => $d[1],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $tpl );
		}
	}

	// 5. Servicios en el orden de las líneas (01 consultoría primero), solo si conservan el orden inicial.
	$initial = array( 'd' => 1, 'b' => 2, 'c' => 3, 'a' => 4 );
	$target  = array( 'a' => 1, 'b' => 2, 'c' => 3, 'd' => 4 );
	$servs   = get_posts( array( 'post_type' => 'nexxus_servicio', 'post_status' => 'any', 'posts_per_page' => 50 ) );
	$keep    = false;
	foreach ( $servs as $s ) {
		$l = get_post_meta( $s->ID, '_nexxus_line', true );
		if ( ! isset( $initial[ $l ] ) || (int) $s->menu_order !== $initial[ $l ] ) {
			$keep = true;
		}
	}
	if ( ! $keep ) {
		foreach ( $servs as $s ) {
			$l = get_post_meta( $s->ID, '_nexxus_line', true );
			wp_update_post( array( 'ID' => $s->ID, 'menu_order' => $target[ $l ] ) );
		}
	}
}
add_action( 'init', 'nexxus_upgrade_116', 30 );

/**
 * Aviso: imágenes de la biblioteca con la marca CUALIMETAL (no se muestran en la web).
 */
function nexxus_blocked_images_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'upload' ), true ) || ! current_user_can( 'upload_files' ) ) {
		return;
	}
	global $wpdb;
	$n = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE '%cualimetal%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( ! $n ) {
		return;
	}
	$url = admin_url( 'upload.php?mode=list&s=cualimetal' );
	echo '<div class="notice notice-warning"><p><strong>NEXXUS · Marca de terceros.</strong> Hay ' . esc_html( $n ) . ' imágenes con «cualimetal» en el nombre. El tema ya no las muestra en la web, pero conviene sustituirlas o borrarlas de la biblioteca. <a href="' . esc_url( $url ) . '">Ver imágenes</a></p></div>';
}
add_action( 'admin_notices', 'nexxus_blocked_images_notice' );

/**
 * Dirección de la página «Valorar o vender mi activo».
 */
function nexxus_valuation_url() {
	$p = nexxus_template_page( 'template-valoracion.php' );
	return $p ? get_permalink( $p ) : nexxus_anchor( 'contacto' );
}

/**
 * Actualización 1.17: crea la página de captación de propietarios.
 */
function nexxus_upgrade_117() {
	if ( get_option( 'nexxus_upgrade_117' ) ) {
		return;
	}
	update_option( 'nexxus_upgrade_117', 1 );
	$existing = get_page_by_path( 'valorar-mi-activo' );
	if ( $existing ) {
		if ( ! get_post_meta( $existing->ID, '_wp_page_template', true ) || 'default' === get_post_meta( $existing->ID, '_wp_page_template', true ) ) {
			update_post_meta( $existing->ID, '_wp_page_template', 'template-valoracion.php' );
		}
		return;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => 'valorar-mi-activo',
			'post_title'   => 'Valorar o vender mi activo',
			'post_excerpt' => 'Valoración orientativa gratuita y confidencial de naves, locales, oficinas, edificios y suelo, con venta o alquiler discretos.',
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_wp_page_template', 'template-valoracion.php' );
	}
}
add_action( 'init', 'nexxus_upgrade_117', 31 );
