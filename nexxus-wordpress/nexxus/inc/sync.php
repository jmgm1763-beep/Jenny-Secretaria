<?php
/**
 * Sincronización automática con Google Sheets.
 *
 * Los activos (Properties) y las oportunidades (Club Deal) se dan de alta y se
 * actualizan en dos hojas de cálculo de Google. La web las lee cada hora
 * (o al pulsar «Sincronizar ahora») y crea, actualiza u oculta las fichas.
 *
 * - Cada fila se identifica por su «referencia». Las filas que desaparecen de
 *   la hoja no se borran de la web: se ocultan poniendo «publicar» en «No».
 * - Las fotografías se indican con su enlace (Drive compartido «cualquiera con
 *   el enlace» o cualquier URL pública). Se descargan una sola vez a Medios.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Página «Sincronizar con Google Sheets».
 */
function nexxus_sync_menu() {
	add_submenu_page( 'edit.php?post_type=nexxus_activo', 'Sincronizar con Google Sheets', 'Sincronizar (Sheets)', 'edit_posts', 'nexxus-sync', 'nexxus_sync_page' );
	add_submenu_page( 'edit.php?post_type=nexxus_oportunidad', 'Sincronizar con Google Sheets', 'Sincronizar (Sheets)', 'edit_posts', 'nexxus-sync-ops', 'nexxus_sync_page' );
}
add_action( 'admin_menu', 'nexxus_sync_menu' );

/**
 * Pantalla de la sincronización.
 */
function nexxus_sync_page() {
	$assets_url = get_option( 'nexxus_sync_assets_url', '' );
	$ops_url    = get_option( 'nexxus_sync_ops_url', '' );
	$auto       = get_option( 'nexxus_sync_auto', '1' );
	$log        = get_option( 'nexxus_sync_log', array() );
	$next       = wp_next_scheduled( 'nexxus_sync_cron' );

	echo '<div class="wrap"><h1>Sincronizar con Google Sheets</h1>';
	if ( isset( $_GET['nx'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success"><p>Hecho. Revise el registro de abajo.</p></div>';
	}
	echo '<p>Gestione los activos y las oportunidades desde dos hojas de cálculo de Google: una fila por ficha. La web las lee cada hora y crea, actualiza u oculta las fichas sin intervención.</p>';
	echo '<ol><li>En la hoja: <strong>Archivo → Compartir → Publicar en la web</strong>, elija la pestaña y el formato <strong>CSV</strong>, y copie el enlace.</li><li>Péguelo aquí y guarde.</li></ol>';
	echo '<p><strong>Importante:</strong> el enlace publicado es público para quien lo conozca. Ponga en esa pestaña solo datos de ficha ciega (sin precio, propietario ni dirección exacta) y guarde los datos reservados en otra pestaña que no publique.</p>';

	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="nexxus_sync_save">';
	wp_nonce_field( 'nexxus_sync_save', 'nexxus_sync_nonce' );
	echo '<table class="form-table"><tbody>';
	printf( '<tr><th><label for="nx-sa">Hoja de activos (CSV)</label></th><td><input class="large-text" id="nx-sa" name="assets_url" value="%s" placeholder="https://docs.google.com/spreadsheets/d/e/…/pub?output=csv"></td></tr>', esc_attr( $assets_url ) );
	printf( '<tr><th><label for="nx-so">Hoja de oportunidades (CSV)</label></th><td><input class="large-text" id="nx-so" name="ops_url" value="%s" placeholder="https://docs.google.com/spreadsheets/d/e/…/pub?output=csv"></td></tr>', esc_attr( $ops_url ) );
	printf( '<tr><th>Automático</th><td><label><input type="checkbox" name="auto" value="1"%s> Sincronizar cada hora</label>%s</td></tr>', checked( $auto, '1', false ), $next ? '<p class="description">Próxima: ' . esc_html( wp_date( 'd/m/Y H:i', $next ) ) . '</p>' : '' );
	echo '</tbody></table>';
	submit_button( 'Guardar', 'primary', 'submit', false );
	echo ' ';
	submit_button( 'Guardar y sincronizar ahora', 'secondary', 'run', false );
	echo '</form>';

	if ( function_exists( 'nexxus_seed_ops_available' ) && nexxus_seed_ops_available() ) {
		echo '<hr><h2>Oportunidades iniciales</h2><p>Crea las fichas de Club Deal preparadas con el tema (con sus imágenes), ocultas hasta que las revise.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="nexxus_seed_ops">';
		wp_nonce_field( 'nexxus_seed_ops', 'nexxus_seed_nonce' );
		echo '<label><input type="checkbox" name="publish" value="1" checked> Publicarlas en la web</label> ';
		submit_button( 'Crear oportunidades iniciales', 'secondary', 'submit', false );
		echo '</form>';
	}

	echo '<hr><h2>Columnas</h2>';
	echo '<p><strong>Activos:</strong> <code>referencia</code>, <code>publicar</code> (Sí/No), <code>tipo</code>, <code>titulo</code>, <code>zona</code>, <code>operacion</code>, <code>etiqueta</code>, <code>cifra1</code>…<code>cifra4</code>, <code>etiqueta1</code>…<code>etiqueta4</code>, <code>descripcion</code>, <code>documentacion</code> (separada por «;»), <code>fotos</code> (enlaces separados por espacios), <code>destacar</code> (Sí/No), <code>desde</code>, <code>hasta</code>, <code>orden</code>.</p>';
	echo '<p><strong>Oportunidades:</strong> <code>referencia</code>, <code>publicar</code>, <code>estado</code> (abierta, proxima, cierre, cerrada), <code>titulo</code>, <code>tipologia</code>, <code>zona</code>, <code>inversion</code>, <code>ticket</code>, <code>plazo</code>, <code>comprometido</code> (%), <code>cifra1</code>…<code>cifra4</code>, <code>etiqueta1</code>…<code>etiqueta4</code>, <code>descripcion</code>, <code>fotos</code>, <code>destacar</code>, <code>desde</code>, <code>hasta</code>, <code>orden</code>.</p>';

	if ( $log ) {
		echo '<hr><h2>Último registro</h2><pre style="background:#fff;padding:12px;max-height:360px;overflow:auto">' . esc_html( implode( "\n", (array) $log ) ) . '</pre>';
	}
	echo '</div>';
}

/**
 * Convierte un enlace de Google Sheets en su exportación CSV.
 */
function nexxus_sync_csv_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url || 0 !== strpos( $url, 'https://' ) ) {
		return '';
	}
	if ( preg_match( '#docs\.google\.com/spreadsheets/d/([a-zA-Z0-9_-]{20,})/(edit|view)#', $url, $m ) ) {
		$gid = preg_match( '#gid=(\d+)#', $url, $g ) ? $g[1] : '0';
		return 'https://docs.google.com/spreadsheets/d/' . $m[1] . '/export?format=csv&gid=' . $gid;
	}
	return $url;
}

/**
 * Guarda los ajustes (y sincroniza si se pide).
 */
function nexxus_handle_sync_save() {
	if ( ! current_user_can( 'edit_posts' ) || ! isset( $_POST['nexxus_sync_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexxus_sync_nonce'] ) ), 'nexxus_sync_save' ) ) {
		wp_die( 'No tiene permiso para esta acción.' );
	}
	update_option( 'nexxus_sync_assets_url', isset( $_POST['assets_url'] ) ? esc_url_raw( wp_unslash( $_POST['assets_url'] ), array( 'https' ) ) : '', false );
	update_option( 'nexxus_sync_ops_url', isset( $_POST['ops_url'] ) ? esc_url_raw( wp_unslash( $_POST['ops_url'] ), array( 'https' ) ) : '', false );
	update_option( 'nexxus_sync_auto', empty( $_POST['auto'] ) ? '0' : '1', false );
	nexxus_sync_schedule();
	if ( isset( $_POST['run'] ) ) {
		nexxus_sync_run_all();
	}
	wp_safe_redirect( add_query_arg( 'nx', '1', wp_get_referer() ? wp_get_referer() : admin_url( 'edit.php?post_type=nexxus_activo&page=nexxus-sync' ) ) );
	exit;
}
add_action( 'admin_post_nexxus_sync_save', 'nexxus_handle_sync_save' );

/**
 * Programa o retira la tarea horaria.
 */
function nexxus_sync_schedule() {
	$want = '1' === get_option( 'nexxus_sync_auto', '1' ) && ( get_option( 'nexxus_sync_assets_url' ) || get_option( 'nexxus_sync_ops_url' ) );
	$next = wp_next_scheduled( 'nexxus_sync_cron' );
	if ( $want && ! $next ) {
		wp_schedule_event( time() + 300, 'hourly', 'nexxus_sync_cron' );
	} elseif ( ! $want && $next ) {
		wp_clear_scheduled_hook( 'nexxus_sync_cron' );
	}
}
add_action( 'admin_init', 'nexxus_sync_schedule' );
add_action( 'nexxus_sync_cron', 'nexxus_sync_run_all' );

/**
 * Ejecuta la sincronización de ambas hojas y guarda el registro.
 */
function nexxus_sync_run_all() {
	$log   = array( 'Sincronización ' . wp_date( 'd/m/Y H:i' ) );
	$pairs = array(
		'activos'      => get_option( 'nexxus_sync_assets_url', '' ),
		'oportunidades' => get_option( 'nexxus_sync_ops_url', '' ),
	);
	$GLOBALS['nexxus_sync_downloads'] = 0;
	foreach ( $pairs as $kind => $url ) {
		if ( ! $url ) {
			continue;
		}
		$rows = nexxus_sync_fetch_rows( nexxus_sync_csv_url( $url ) );
		if ( is_wp_error( $rows ) ) {
			$log[] = ucfirst( $kind ) . ': ' . $rows->get_error_message();
			continue;
		}
		$res   = 'activos' === $kind ? nexxus_sync_assets( $rows ) : nexxus_sync_ops( $rows );
		$log[] = sprintf( '%s: %d filas · %d creadas · %d actualizadas · %d visibles · %d ocultas', ucfirst( $kind ), count( $rows ), $res['new'], $res['upd'], $res['on'], $res['off'] );
		foreach ( $res['notes'] as $n ) {
			$log[] = '  · ' . $n;
		}
	}
	update_option( 'nexxus_sync_log', $log, false );
	return $log;
}

/**
 * Descarga y lee un CSV. Devuelve filas con cabeceras normalizadas.
 */
function nexxus_sync_fetch_rows( $url ) {
	if ( ! $url ) {
		return new WP_Error( 'nx_url', 'El enlace no es válido (debe empezar por https://).' );
	}
	$res = wp_safe_remote_get( $url, array( 'timeout' => 25, 'redirection' => 5 ) );
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	if ( 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return new WP_Error( 'nx_http', 'La hoja no responde (código ' . (int) wp_remote_retrieve_response_code( $res ) . '). ¿Está publicada en la web como CSV?' );
	}
	$body = (string) wp_remote_retrieve_body( $res );
	if ( false !== stripos( substr( $body, 0, 200 ), '<html' ) ) {
		return new WP_Error( 'nx_html', 'El enlace devuelve una página, no un CSV. Use «Publicar en la web» con formato CSV.' );
	}
	$body = preg_replace( '/^\xEF\xBB\xBF/', '', $body );
	$fh   = fopen( 'php://temp', 'r+' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	fwrite( $fh, $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
	rewind( $fh );
	$head = fgetcsv( $fh, 0, ',', '"', '' );
	if ( ! $head ) {
		return new WP_Error( 'nx_empty', 'La hoja está vacía.' );
	}
	$head = array_map( 'nexxus_sync_key', $head );
	$rows = array();
	while ( false !== ( $line = fgetcsv( $fh, 0, ',', '"', '' ) ) ) { // phpcs:ignore WordPress.CodeAnalysis.AssignmentInCondition.FoundInWhileCondition
		$row = array();
		foreach ( $head as $i => $k ) {
			if ( '' !== $k ) {
				$row[ $k ] = isset( $line[ $i ] ) ? trim( (string) $line[ $i ] ) : '';
			}
		}
		if ( ! empty( $row['referencia'] ) ) {
			$rows[] = $row;
		}
	}
	fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	return $rows;
}

/**
 * Normaliza una cabecera: «Título 1» → «titulo1».
 */
function nexxus_sync_key( $s ) {
	$s = strtolower( remove_accents( trim( (string) $s ) ) );
	return preg_replace( '/[^a-z0-9]+/', '', $s );
}

/**
 * Valor «Sí».
 */
function nexxus_sync_yes( $v ) {
	return in_array( nexxus_sync_key( $v ), array( 'si', 'yes', 'x', '1', 'true', 'verdadero', 'publicar', 'publicado' ), true );
}

/**
 * Texto de la descripción en párrafos.
 */
function nexxus_sync_content( $text ) {
	$out = '';
	foreach ( preg_split( "/\n\s*\n|\r\n\s*\r\n/", trim( $text ) ) as $p ) {
		$p = trim( $p );
		if ( '' !== $p ) {
			$out .= '<!-- wp:paragraph --><p>' . esc_html( $p ) . '</p><!-- /wp:paragraph -->';
		}
	}
	return $out;
}

/**
 * Busca una ficha por su referencia.
 */
function nexxus_sync_find( $type, $ref ) {
	$prefix = 'nexxus_activo' === $type ? '_nexxus_a_' : '_nexxus_o_';
	$found  = get_posts(
		array(
			'post_type'   => $type,
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => $prefix . 'referencia', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $ref, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * Crea o actualiza la entrada básica (título, texto, orden).
 *
 * @return array [id, creada]
 */
function nexxus_sync_upsert( $type, $row ) {
	$ref   = sanitize_text_field( $row['referencia'] );
	$id    = nexxus_sync_find( $type, $ref );
	$title = isset( $row['titulo'] ) && '' !== $row['titulo'] ? sanitize_text_field( $row['titulo'] ) : $ref;
	$args  = array(
		'post_type'  => $type,
		'post_title' => $title,
	);
	if ( isset( $row['descripcion'] ) && '' !== $row['descripcion'] ) {
		$args['post_content'] = nexxus_sync_content( sanitize_textarea_field( $row['descripcion'] ) );
	}
	if ( isset( $row['orden'] ) && is_numeric( $row['orden'] ) ) {
		$args['menu_order'] = (int) $row['orden'];
	}
	if ( $id ) {
		$args['ID'] = $id;
		wp_update_post( $args );
		return array( $id, false );
	}
	$args['post_status'] = 'publish';
	if ( ! isset( $args['post_content'] ) ) {
		$args['post_content'] = nexxus_catalog_default_text();
	}
	$id = wp_insert_post( $args );
	return array( is_wp_error( $id ) ? 0 : (int) $id, true );
}

/**
 * Sincroniza los activos.
 */
function nexxus_sync_assets( $rows ) {
	$res   = array( 'new' => 0, 'upd' => 0, 'on' => 0, 'off' => 0, 'notes' => array() );
	$types = nexxus_asset_type_terms();
	$names = array();
	foreach ( $types as $slug => $name ) {
		$names[ nexxus_sync_key( $slug ) ] = $slug;
		$names[ nexxus_sync_key( $name ) ] = $slug;
	}
	nexxus_seed_asset_types();
	foreach ( $rows as $row ) {
		list( $id, $new ) = nexxus_sync_upsert( 'nexxus_activo', $row );
		if ( ! $id ) {
			$res['notes'][] = $row['referencia'] . ': no se ha podido guardar.';
			continue;
		}
		$res[ $new ? 'new' : 'upd' ]++;
		update_post_meta( $id, '_nexxus_a_referencia', sanitize_text_field( $row['referencia'] ) );
		foreach ( array( 'zona', 'operacion', 'etiqueta' ) as $k ) {
			if ( isset( $row[ $k ] ) ) {
				update_post_meta( $id, '_nexxus_a_' . $k, sanitize_text_field( $row[ $k ] ) );
			}
		}
		for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
			if ( isset( $row[ 'cifra' . $i ] ) ) {
				update_post_meta( $id, '_nexxus_a_k' . $i, sanitize_text_field( $row[ 'cifra' . $i ] ) );
				update_post_meta( $id, '_nexxus_a_l' . $i, isset( $row[ 'etiqueta' . $i ] ) ? sanitize_text_field( $row[ 'etiqueta' . $i ] ) : '' );
			}
		}
		if ( isset( $row['documentacion'] ) ) {
			$docs = array_filter( array_map( 'trim', preg_split( '/[;\n]+/', sanitize_textarea_field( $row['documentacion'] ) ) ) );
			update_post_meta( $id, '_nexxus_a_docs', implode( "\n", $docs ) );
		}
		if ( $new ) {
			update_post_meta( $id, '_nexxus_a_origen', 'terceros' );
		}
		if ( ! empty( $row['tipo'] ) ) {
			$k = nexxus_sync_key( $row['tipo'] );
			if ( isset( $names[ $k ] ) ) {
				wp_set_object_terms( $id, $names[ $k ], 'nexxus_tipo_activo' );
			} else {
				$res['notes'][] = $row['referencia'] . ': tipo «' . $row['tipo'] . '» desconocido.';
			}
		}
		$on = isset( $row['publicar'] ) && nexxus_sync_yes( $row['publicar'] );
		update_post_meta( $id, '_nexxus_a_autorizado', $on ? '1' : '0' );
		$res[ $on ? 'on' : 'off' ]++;
		if ( isset( $row['destacar'] ) ) {
			nexxus_featured_store( $id, nexxus_sync_yes( $row['destacar'] ), isset( $row['desde'] ) ? $row['desde'] : '', isset( $row['hasta'] ) ? $row['hasta'] : '' );
		}
		if ( ! empty( $row['fotos'] ) ) {
			$n = nexxus_sync_photos( $id, $row['fotos'], '_nexxus_a_galeria' );
			if ( $n ) {
				$res['notes'][] = $row['referencia'] . ': ' . $n;
			}
		}
	}
	return $res;
}

/**
 * Sincroniza las oportunidades.
 */
function nexxus_sync_ops( $rows ) {
	$res = array( 'new' => 0, 'upd' => 0, 'on' => 0, 'off' => 0, 'notes' => array() );
	foreach ( $rows as $row ) {
		list( $id, $new ) = nexxus_sync_upsert( 'nexxus_oportunidad', $row );
		if ( ! $id ) {
			$res['notes'][] = $row['referencia'] . ': no se ha podido guardar.';
			continue;
		}
		$res[ $new ? 'new' : 'upd' ]++;
		$in = array();
		foreach ( array_keys( nexxus_op_text_fields() ) as $k ) {
			$in[ $k ] = isset( $row[ $k ] ) ? sanitize_text_field( $row[ $k ] ) : (string) get_post_meta( $id, '_nexxus_o_' . $k, true );
		}
		$in['referencia'] = sanitize_text_field( $row['referencia'] );
		$in['comprometido'] = '' === $in['comprometido'] ? '' : (string) (int) preg_replace( '/[^0-9]/', '', $in['comprometido'] );
		$state        = isset( $row['estado'] ) ? nexxus_sync_key( $row['estado'] ) : '';
		$in['estado'] = isset( nexxus_op_states()[ $state ] ) ? $state : ( 'encierre' === $state ? 'cierre' : ( $state ? 'abierta' : get_post_meta( $id, '_nexxus_o_estado', true ) ) );
		for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
			$in[ 'k' . $i ] = isset( $row[ 'cifra' . $i ] ) ? sanitize_text_field( $row[ 'cifra' . $i ] ) : (string) get_post_meta( $id, '_nexxus_o_k' . $i, true );
			$in[ 'l' . $i ] = isset( $row[ 'etiqueta' . $i ] ) ? sanitize_text_field( $row[ 'etiqueta' . $i ] ) : (string) get_post_meta( $id, '_nexxus_o_l' . $i, true );
		}
		$on             = isset( $row['publicar'] ) && nexxus_sync_yes( $row['publicar'] );
		$in['publicar'] = $on;
		nexxus_op_store( $id, $in );
		$res[ $on ? 'on' : 'off' ]++;
		if ( isset( $row['destacar'] ) ) {
			nexxus_featured_store( $id, nexxus_sync_yes( $row['destacar'] ), isset( $row['desde'] ) ? $row['desde'] : '', isset( $row['hasta'] ) ? $row['hasta'] : '' );
		}
		if ( ! empty( $row['fotos'] ) ) {
			$n = nexxus_sync_photos( $id, $row['fotos'], '_nexxus_o_galeria' );
			if ( $n ) {
				$res['notes'][] = $row['referencia'] . ': ' . $n;
			}
		}
	}
	return $res;
}

/**
 * Enlace de Drive → descarga directa.
 */
function nexxus_sync_photo_url( $url ) {
	if ( preg_match( '#drive\.google\.com/(?:file/d/|open\?id=|uc\?(?:export=\w+&)?id=)([a-zA-Z0-9_-]{20,})#', $url, $m ) ) {
		return 'https://drive.google.com/uc?export=download&id=' . $m[1];
	}
	return $url;
}

/**
 * Descarga las fotos de una fila: la primera es la imagen principal y el resto la galería.
 *
 * @return string Aviso, si lo hay.
 */
function nexxus_sync_photos( $post_id, $list, $gallery_key ) {
	$urls = array_slice( array_filter( preg_split( '/[\s,;]+/', $list ) ), 0, 9 );
	$ids  = array();
	$warn = '';
	foreach ( $urls as $url ) {
		$url = esc_url_raw( $url, array( 'https' ) );
		if ( ! $url ) {
			continue;
		}
		$att = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => '_nexxus_src', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'  => $url, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		if ( $att ) {
			$ids[] = (int) $att[0];
			continue;
		}
		if ( $GLOBALS['nexxus_sync_downloads'] >= 15 ) {
			$warn = 'quedan fotos por descargar; se completarán en la próxima sincronización.';
			continue;
		}
		++$GLOBALS['nexxus_sync_downloads'];
		$id = nexxus_sideload( nexxus_sync_photo_url( $url ), $post_id, get_the_title( $post_id ), $url );
		if ( is_wp_error( $id ) ) {
			$warn = 'una foto no se ha podido descargar (' . $id->get_error_message() . '). ¿Está compartida con «cualquiera con el enlace»?';
			continue;
		}
		$ids[] = $id;
	}
	if ( $ids ) {
		set_post_thumbnail( $post_id, $ids[0] );
		update_post_meta( $post_id, $gallery_key, implode( ',', array_slice( $ids, 1 ) ) );
	}
	return $warn;
}

/**
 * Sube una imagen (URL o archivo local) a Medios y la asocia a la ficha.
 *
 * @param string $src     URL https o ruta local.
 * @param int    $post_id Ficha.
 * @param string $title   Texto alternativo.
 * @param string $key     Identificador de origen, para no duplicarla.
 * @return int|WP_Error
 */
function nexxus_sideload( $src, $post_id, $title, $key ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	if ( 0 === strpos( $src, 'https://' ) ) {
		$tmp = download_url( $src, 60 );
		if ( is_wp_error( $tmp ) ) {
			return $tmp;
		}
	} else {
		$tmp = wp_tempnam( basename( $src ) );
		if ( ! $tmp || ! copy( $src, $tmp ) ) {
			return new WP_Error( 'nx_copy', 'no se ha podido leer el archivo' );
		}
	}
	$info = wp_get_image_mime( $tmp );
	$exts = array(
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
		'image/webp' => 'webp',
	);
	if ( ! isset( $exts[ $info ] ) ) {
		wp_delete_file( $tmp );
		return new WP_Error( 'nx_type', 'no es una imagen JPG, PNG o WebP' );
	}
	$file = array(
		'name'     => sanitize_file_name( sanitize_title( $title ) . '-' . substr( md5( $key ), 0, 6 ) . '.' . $exts[ $info ] ),
		'tmp_name' => $tmp,
	);
	$id = media_handle_sideload( $file, $post_id, $title );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return $id;
	}
	update_post_meta( $id, '_nexxus_src', $key );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return (int) $id;
}
