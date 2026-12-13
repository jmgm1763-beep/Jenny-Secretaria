<?php
/**
 * NEXXUS Properties: catálogo de activos fuera de mercado con fichas ciegas
 * y solicitud de dossier con acuerdo de confidencialidad.
 *
 * Catálogo en /properties/ y cada ficha en /properties/<nombre>/.
 * Una ficha solo es pública si está marcada «Difusión autorizada por la propiedad».
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de contenido: activos (públicos) y solicitudes de dossier (privadas).
 */
function nexxus_register_properties() {
	register_post_type(
		'nexxus_activo',
		array(
			'labels'             => array(
				'name'                  => 'Activos',
				'singular_name'         => 'Activo',
				'add_new'               => 'Añadir activo',
				'add_new_item'          => 'Añadir activo',
				'edit_item'             => 'Editar activo',
				'new_item'              => 'Nuevo activo',
				'view_item'             => 'Ver ficha',
				'search_items'          => 'Buscar activos',
				'not_found'             => 'Todavía no hay activos.',
				'not_found_in_trash'    => 'No hay activos en la papelera.',
				'all_items'             => 'Todos los activos',
				'menu_name'             => 'Properties',
				'featured_image'        => 'Fotografía del activo',
				'set_featured_image'    => 'Elegir fotografía',
				'remove_featured_image' => 'Quitar fotografía',
				'use_featured_image'    => 'Usar como fotografía del activo',
			),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'show_in_nav_menus'  => false,
			'has_archive'        => 'properties',
			'rewrite'            => array(
				'slug'       => 'properties',
				'with_front' => false,
			),
			'menu_position'      => 22,
			'menu_icon'          => 'dashicons-location-alt',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'taxonomies'         => array( 'nexxus_tipo_activo' ),
		)
	);

	register_taxonomy(
		'nexxus_tipo_activo',
		'nexxus_activo',
		array(
			'labels'            => array(
				'name'          => 'Tipos de activo',
				'singular_name' => 'Tipo de activo',
				'menu_name'     => 'Tipos de activo',
				'all_items'     => 'Todos los tipos',
				'edit_item'     => 'Editar tipo',
				'add_new_item'  => 'Añadir tipo',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
		)
	);

	// Registro de solicitudes de dossier: guarda la prueba de la NDA y del consentimiento.
	register_post_type(
		'nexxus_solicitud',
		array(
			'labels'          => array(
				'name'          => 'Solicitudes de dossier',
				'singular_name' => 'Solicitud de dossier',
				'all_items'     => 'Solicitudes de dossier',
				'edit_item'     => 'Solicitud de dossier',
				'not_found'     => 'Todavía no hay solicitudes.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=nexxus_activo',
			'show_in_rest'    => false,
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
			'supports'        => array( 'title', 'editor' ),
		)
	);
}
add_action( 'init', 'nexxus_register_properties' );

/**
 * Tipos de activo iniciales.
 */
function nexxus_asset_type_terms() {
	return array(
		'logistico'         => 'Logístico e industrial',
		'naves'             => 'Naves',
		'retail'            => 'Retail y terciario',
		'hoteles'           => 'Hoteles',
		'edificios'         => 'Edificios singulares',
		'datacenter'        => 'Data centers',
		'suelo-residencial' => 'Suelo residencial y sociosanitario',
		'patrimonial'       => 'Inversión patrimonial',
	);
}

/**
 * Crea o renombra los tipos de activo (una vez por versión de la lista).
 */
function nexxus_seed_asset_types() {
	$version = 2;
	// El tipo genérico «Suelo» de la primera versión se sustituye por los de la lista, si está vacío.
	$old = get_term_by( 'slug', 'suelo', 'nexxus_tipo_activo' );
	if ( $old && 0 === (int) $old->count ) {
		wp_delete_term( $old->term_id, 'nexxus_tipo_activo' );
	}
	if ( (int) get_option( 'nexxus_tipo_activo_seeded' ) >= $version + 100 ) {
		return;
	}
	foreach ( nexxus_asset_type_terms() as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'nexxus_tipo_activo' );
		if ( ! $term ) {
			wp_insert_term( $name, 'nexxus_tipo_activo', array( 'slug' => $slug ) );
		} elseif ( $term->name !== $name ) {
			wp_update_term( $term->term_id, 'nexxus_tipo_activo', array( 'name' => $name ) );
		}
	}
	update_option( 'nexxus_tipo_activo_seeded', $version + 100 );
}
add_action( 'admin_init', 'nexxus_seed_asset_types' );

/**
 * Campos de la ficha ciega. Sin precio ni propietario, a propósito.
 */
function nexxus_asset_text_fields() {
	return array(
		'referencia' => array( 'Referencia', 'Ej. TH-SUELO-01' ),
		'zona'       => array( 'Zona aproximada', 'Ej. Alt Penedès. Sin dirección ni dato que identifique la finca.' ),
		'etiqueta'   => array( 'Etiqueta destacada', 'Ej. Exclusiva, En rentabilidad, Logístico' ),
		'operacion'  => array( 'Operación', 'Venta, Alquiler o Venta o alquiler' ),
	);
}

/**
 * Número de cifras clave por ficha (la tarjeta del catálogo muestra las dos primeras).
 */
function nexxus_asset_figure_count() {
	return 4;
}

/**
 * Caja «Ficha ciega» en el editor.
 */
function nexxus_asset_meta_boxes() {
	add_meta_box( 'nexxus_asset_data', 'Ficha ciega', 'nexxus_asset_meta_box_html', 'nexxus_activo', 'normal', 'high' );
	add_meta_box( 'nexxus_asset_auth', 'Difusión', 'nexxus_asset_auth_box_html', 'nexxus_activo', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'nexxus_asset_meta_boxes' );

/**
 * Campos de la ficha ciega.
 */
function nexxus_asset_meta_box_html( $post ) {
	wp_nonce_field( 'nexxus_asset_data', 'nexxus_asset_nonce' );
	echo '<p>Solo lo que puede verse sin identificar el activo: <strong>no incluya precio, propietario, dirección exacta ni rótulos reconocibles en las fotos</strong>. Eso va en el dossier, que se envía tras la NDA.</p>';
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( nexxus_asset_text_fields() as $key => $f ) {
		printf(
			'<tr><th scope="row"><label for="nexxus_a_%1$s">%2$s</label></th><td><input type="text" class="regular-text" id="nexxus_a_%1$s" name="nexxus_a_%1$s" value="%3$s" placeholder="%4$s"></td></tr>',
			esc_attr( $key ),
			esc_html( $f[0] ),
			esc_attr( get_post_meta( $post->ID, '_nexxus_a_' . $key, true ) ),
			esc_attr( $f[1] )
		);
	}
	for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
		printf(
			'<tr><th scope="row">Cifra clave %1$d</th><td><input type="text" style="width:10em" name="nexxus_a_k%1$d" value="%2$s" placeholder="Ej. 40.000 m²" aria-label="Valor de la cifra %1$d"> <input type="text" class="regular-text" name="nexxus_a_l%1$d" value="%3$s" placeholder="Ej. Superficie" aria-label="Descripción de la cifra %1$d"></td></tr>',
			(int) $i,
			esc_attr( get_post_meta( $post->ID, '_nexxus_a_k' . $i, true ) ),
			esc_attr( get_post_meta( $post->ID, '_nexxus_a_l' . $i, true ) )
		);
	}
	printf(
		'<tr><th scope="row"><label for="nexxus_a_docs">Documentación tras NDA</label></th><td><textarea class="large-text" rows="5" id="nexxus_a_docs" name="nexxus_a_docs" placeholder="Una línea por documento. Ej.: Nota simple y situación de cargas">%s</textarea><p class="description">Se muestra como lista en la ficha. Solo los títulos: los documentos se envían por correo tras validar al inversor.</p></td></tr>',
		esc_textarea( get_post_meta( $post->ID, '_nexxus_a_docs', true ) )
	);
	echo '</tbody></table>';
}

/**
 * Caja lateral de autorización.
 */
function nexxus_asset_auth_box_html( $post ) {
	$auth   = get_post_meta( $post->ID, '_nexxus_a_autorizado', true );
	$origin = get_post_meta( $post->ID, '_nexxus_a_origen', true );
	echo '<p><label for="nexxus_a_origen">Origen</label><br><select id="nexxus_a_origen" name="nexxus_a_origen">';
	foreach ( array( 'propio' => 'Mandato propio', 'terceros' => 'De terceros (colaboración)' ) as $k => $v ) {
		printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $k ), selected( $origin, $k, false ), esc_html( $v ) );
	}
	echo '</select></p>';
	printf(
		'<p><label><input type="checkbox" name="nexxus_a_autorizado" value="1"%s> <strong>Difusión autorizada por la propiedad</strong></label></p>',
		checked( $auth, '1', false )
	);
	echo '<p class="description">Sin esta casilla, el activo no aparece en la web aunque esté publicado.</p>';
}

/**
 * Guarda los campos del activo.
 */
function nexxus_asset_save( $post_id ) {
	if ( ! isset( $_POST['nexxus_asset_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexxus_asset_nonce'] ) ), 'nexxus_asset_data' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$keys = array_keys( nexxus_asset_text_fields() );
	for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
		$keys[] = 'k' . $i;
		$keys[] = 'l' . $i;
	}
	$keys[] = 'origen';
	foreach ( $keys as $key ) {
		$value = isset( $_POST[ 'nexxus_a_' . $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'nexxus_a_' . $key ] ) ) : '';
		if ( '' === $value ) {
			delete_post_meta( $post_id, '_nexxus_a_' . $key );
		} else {
			update_post_meta( $post_id, '_nexxus_a_' . $key, $value );
		}
	}
	$docs = isset( $_POST['nexxus_a_docs'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nexxus_a_docs'] ) ) : '';
	if ( '' === $docs ) {
		delete_post_meta( $post_id, '_nexxus_a_docs' );
	} else {
		update_post_meta( $post_id, '_nexxus_a_docs', $docs );
	}
	update_post_meta( $post_id, '_nexxus_a_autorizado', empty( $_POST['nexxus_a_autorizado'] ) ? '0' : '1' );
}
add_action( 'save_post_nexxus_activo', 'nexxus_asset_save' );

/**
 * Aviso en el listado de activos sobre la autorización.
 */
function nexxus_assets_help_notice() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-nexxus_activo' !== $screen->id ) {
		return;
	}
	echo '<div class="notice notice-info"><p><strong>NEXXUS Properties:</strong> cada activo es una ficha ciega pública en <code>/properties/</code>. Solo se muestra si está publicado <em>y</em> tiene marcada «Difusión autorizada por la propiedad». Para activos de terceros, márquela únicamente con la autorización por escrito.</p></div>';
}
add_action( 'admin_notices', 'nexxus_assets_help_notice' );

/**
 * Columna «Difusión» en el listado de activos.
 */
function nexxus_asset_columns( $cols ) {
	$cols['nexxus_auth'] = 'Difusión';
	return $cols;
}
add_filter( 'manage_nexxus_activo_posts_columns', 'nexxus_asset_columns' );

/**
 * Contenido de la columna «Difusión».
 */
function nexxus_asset_column_content( $col, $post_id ) {
	if ( 'nexxus_auth' === $col ) {
		echo nexxus_asset_is_authorized( $post_id ) ? 'Autorizada' : '<strong style="color:#b32d2e">No autorizada: oculto</strong>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'manage_nexxus_activo_posts_custom_column', 'nexxus_asset_column_content', 10, 2 );

/**
 * ¿Se puede difundir el activo?
 */
function nexxus_asset_is_authorized( $post_id ) {
	return '1' === get_post_meta( $post_id, '_nexxus_a_autorizado', true );
}

/**
 * Filtro de autorización para cualquier consulta de activos en la parte pública.
 */
function nexxus_asset_auth_meta_query() {
	return array(
		array(
			'key'   => '_nexxus_a_autorizado',
			'value' => '1',
		),
	);
}

/**
 * El catálogo público solo lista activos autorizados.
 */
function nexxus_assets_main_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'nexxus_activo' ) ) {
		$query->set( 'meta_query', nexxus_asset_auth_meta_query() );
		$query->set( 'posts_per_page', 60 );
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'nexxus_assets_main_query' );

/**
 * Una ficha no autorizada no se muestra en público: página no encontrada.
 * Quien puede editarla sí la ve, para revisarla.
 */
function nexxus_assets_block_unauthorized() {
	if ( is_singular( 'nexxus_activo' ) && ! nexxus_asset_is_authorized( get_queried_object_id() ) && ! current_user_can( 'edit_post', get_queried_object_id() ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'nexxus_assets_block_unauthorized' );

/**
 * Activos publicados y autorizados.
 */
function nexxus_get_assets( $limit = 60 ) {
	return get_posts(
		array(
			'post_type'        => 'nexxus_activo',
			'post_status'      => 'publish',
			'numberposts'      => $limit,
			'meta_query'       => nexxus_asset_auth_meta_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'suppress_filters' => false,
		)
	);
}

/**
 * Datos de un activo listos para mostrar.
 */
function nexxus_asset_data( $post ) {
	$id   = $post->ID;
	$data = array();
	foreach ( array_keys( nexxus_asset_text_fields() ) as $key ) {
		$data[ $key ] = (string) get_post_meta( $id, '_nexxus_a_' . $key, true );
	}
	$data['figures'] = array();
	for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
		$k = (string) get_post_meta( $id, '_nexxus_a_k' . $i, true );
		$l = (string) get_post_meta( $id, '_nexxus_a_l' . $i, true );
		if ( '' !== $k ) {
			$data['figures'][] = array( $k, $l );
		}
	}
	$docs         = (string) get_post_meta( $id, '_nexxus_a_docs', true );
	$data['docs'] = array_values( array_filter( array_map( 'trim', explode( "\n", $docs ) ) ) );
	$terms        = get_the_terms( $id, 'nexxus_tipo_activo' );
	$data['type'] = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	return $data;
}

/**
 * Recuadro para activos sin fotografía: cifra principal y símbolo de NEXXUS.
 */
function nexxus_asset_placeholder( $data ) {
	$out = '<span class="asset__ph">';
	if ( $data['figures'] ) {
		$out .= '<span class="asset__ph-fig">' . esc_html( $data['figures'][0][0] ) . '</span>';
		$out .= '<span class="asset__ph-lab">' . esc_html( $data['figures'][0][1] ) . '</span>';
	}
	$out .= '</span>' . nexxus_isotipo( 'isotipo asset__ph-x' );
	return $out;
}

/**
 * Enlace al catálogo.
 */
function nexxus_properties_url() {
	$url = get_post_type_archive_link( 'nexxus_activo' );
	return $url ? $url : home_url( '/properties/' );
}

/**
 * Enlace a la página «Vender o alquilar mi activo», si existe.
 */
function nexxus_sell_url() {
	$custom = get_theme_mod( 'nexxus_props_sell_url', '' );
	if ( $custom ) {
		return $custom;
	}
	$page = get_page_by_path( 'vender-alquilar-activo' );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return ( function_exists( 'nexxus_template_page' ) && nexxus_template_page( 'template-valoracion.php' ) ) ? nexxus_valuation_url() : '';
}

/**
 * Perfiles del formulario de dossier.
 */
function nexxus_dossier_profiles() {
	return array(
		'inversor'      => 'Inversor particular',
		'family-office' => 'Family office',
		'fondo'         => 'Fondo o inversor institucional',
		'operador'      => 'Operador o usuario final',
		'agencia'       => 'Agencia colaboradora',
		'otro'          => 'Otro',
	);
}

/**
 * Textos de las casillas, guardados tal cual en cada solicitud como prueba.
 */
function nexxus_dossier_consent_texts() {
	return array(
		'nda'       => 'Acepto el acuerdo de confidencialidad (NDA) para recibir el dossier de este activo.',
		'privacy'   => 'Acepto que NEXXUS Advisor trate mis datos para atender esta solicitud.',
		'marketing' => 'Quiero recibir por correo electrónico otras oportunidades de inversión de NEXXUS Advisor. Puedo darme de baja en cualquier momento.',
	);
}

/**
 * Destinatario de las solicitudes de dossier.
 */
function nexxus_dossier_recipient() {
	$to = sanitize_email( get_theme_mod( 'nexxus_props_recipient', '' ) );
	return $to ? $to : nexxus_form_recipient();
}

/**
 * Vuelve a la ficha con el resultado del envío.
 */
function nexxus_dossier_redirect( $status, $post_id = 0 ) {
	$back = $post_id ? get_permalink( $post_id ) : wp_get_referer();
	if ( ! $back ) {
		$back = nexxus_properties_url();
	}
	wp_safe_redirect( add_query_arg( 'dossier', $status, remove_query_arg( 'dossier', $back ) ) . '#solicitar' );
	exit;
}

/**
 * Procesa la solicitud de dossier.
 */
function nexxus_handle_dossier() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público sin sesión; protegido con trampa y límite de envíos.
	$post_id = isset( $_POST['activo'] ) ? absint( $_POST['activo'] ) : 0;
	$asset   = $post_id ? get_post( $post_id ) : null;
	if ( ! $asset || 'nexxus_activo' !== $asset->post_type || 'publish' !== $asset->post_status || ! nexxus_asset_is_authorized( $post_id ) ) {
		nexxus_dossier_redirect( 'error' );
	}
	if ( ! empty( $_POST['web'] ) ) {
		nexxus_dossier_redirect( 'ok', $post_id );
	}

	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'nexxus_cf_' . md5( $ip . wp_salt() );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		nexxus_dossier_redirect( 'limite', $post_id );
	}
	$guard = nexxus_guard_check();
	if ( $guard ) {
		nexxus_dossier_redirect( $guard, $post_id );
	}

	$name      = isset( $_POST['nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['nombre'] ) ) : '';
	$company   = isset( $_POST['empresa'] ) ? sanitize_text_field( wp_unslash( $_POST['empresa'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone     = isset( $_POST['telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['telefono'] ) ) : '';
	$profile   = isset( $_POST['perfil'] ) ? sanitize_key( wp_unslash( $_POST['perfil'] ) ) : '';
	$criteria  = isset( $_POST['criterio'] ) ? sanitize_textarea_field( wp_unslash( $_POST['criterio'] ) ) : '';
	$nda       = ! empty( $_POST['nda'] );
	$privacy   = ! empty( $_POST['privacidad'] );
	$marketing = ! empty( $_POST['comunicaciones'] );
	// phpcs:enable

	if ( '' === $name || ! is_email( $email ) || ! $nda || ! $privacy ) {
		nexxus_dossier_redirect( 'error', $post_id );
	}

	$data     = nexxus_asset_data( $asset );
	$ref      = $data['referencia'] ? $data['referencia'] : get_the_title( $asset );
	$profiles = nexxus_dossier_profiles();
	$texts    = nexxus_dossier_consent_texts();
	$when     = wp_date( 'd/m/Y H:i' );

	$body  = "Nueva solicitud de dossier · NEXXUS Properties\n\n";
	$body .= 'Activo: ' . get_the_title( $asset ) . ' (' . $ref . ")\n";
	$body .= 'Ficha: ' . get_permalink( $asset ) . "\n\n";
	$body .= 'Nombre: ' . $name . "\n";
	$body .= 'Empresa: ' . ( $company ? $company : '—' ) . "\n";
	$body .= 'Correo: ' . $email . "\n";
	$body .= 'Teléfono: ' . ( $phone ? $phone : '—' ) . "\n";
	$body .= 'Perfil: ' . ( isset( $profiles[ $profile ] ) ? $profiles[ $profile ] : 'Sin especificar' ) . "\n";
	$body .= "Criterio de inversión:\n" . ( $criteria ? $criteria : '—' ) . "\n\n";
	$body .= "Consentimientos (" . $when . "):\n";
	$body .= '· NDA: Sí — «' . $texts['nda'] . "»\n";
	$body .= '· Privacidad: Sí — «' . $texts['privacy'] . "»\n";
	$body .= '· Comunicaciones comerciales: ' . ( $marketing ? 'Sí — «' . $texts['marketing'] . '»' : 'No' ) . "\n\n";
	$body .= "Siguiente paso: valide al inversor y envíele el dossier por correo.\n";

	// Prueba del consentimiento, visible en Properties > Solicitudes de dossier.
	$log_id = wp_insert_post(
		array(
			'post_type'    => 'nexxus_solicitud',
			'post_status'  => 'private',
			'post_title'   => $ref . ' · ' . $name,
			'post_content' => $body,
		)
	);
	if ( $log_id && ! is_wp_error( $log_id ) ) {
		update_post_meta( $log_id, '_nexxus_s_activo', $post_id );
		update_post_meta( $log_id, '_nexxus_s_email', $email );
		update_post_meta( $log_id, '_nexxus_s_nda', '1' );
		update_post_meta( $log_id, '_nexxus_s_marketing', $marketing ? '1' : '0' );
		update_post_meta( $log_id, '_nexxus_s_textos', $texts );
	}

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);
	$status = nexxus_verify_gate(
		array(
			'email'     => $email,
			'name'      => $name,
			'label'     => 'el dossier ' . $ref,
			'recipient' => nexxus_dossier_recipient(),
			'subject'   => 'NEXXUS Properties · Solicitud de dossier ' . $ref . ' · ' . $name,
			'body'      => $body,
			'headers'   => $headers,
			'back'      => get_permalink( $asset ),
			'log_id'    => ( $log_id && ! is_wp_error( $log_id ) ) ? $log_id : 0,
		)
	);

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	nexxus_dossier_redirect( $status, $post_id );
}
add_action( 'admin_post_nopriv_nexxus_dossier', 'nexxus_handle_dossier' );
add_action( 'admin_post_nexxus_dossier', 'nexxus_handle_dossier' );

/**
 * Mensaje tras el envío del formulario de dossier.
 */
function nexxus_dossier_notice( $context = 'dossier' ) {
	if ( empty( $_GET['dossier'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$status   = sanitize_key( wp_unslash( $_GET['dossier'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$messages = array(
		'ok'     => array( 'ok', 'Gracias. Hemos recibido su solicitud. Validaremos sus datos y le enviaremos el dossier por correo.' ),
		'error'  => array( 'ko', 'Revise el formulario: nombre, correo, la aceptación del acuerdo de confidencialidad y la de privacidad son obligatorios.' ),
		'limite' => array( 'ko', 'Ha alcanzado el máximo de envíos por hora. Puede llamarnos directamente.' ),
		'fallo'  => array( 'ko', 'No hemos podido enviar su solicitud. Por favor, llámenos o escríbanos directamente.' ),
	);
	$messages += nexxus_guard_messages();
	if ( 'club' === $context ) {
		$messages['ok']    = array( 'ok', 'Gracias. Hemos recibido su solicitud. Validaremos su perfil y le enviaremos las condiciones de la operación por correo.' );
		$messages['error'] = array( 'ko', 'Revise el formulario: nombre, correo, la lectura del aviso de riesgo y la aceptación de privacidad son obligatorios.' );
	}
	if ( ! isset( $messages[ $status ] ) ) {
		return;
	}
	printf(
		'<p class="form-notice form-notice--%1$s" role="status">%2$s</p>',
		esc_attr( $messages[ $status ][0] ),
		esc_html( $messages[ $status ][1] )
	);
}
