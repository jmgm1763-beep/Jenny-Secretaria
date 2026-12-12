<?php
/**
 * NEXXUS Properties: importador del catálogo de activos fuera de mercado.
 *
 * Properties > Importar catálogo. Crea las fichas ciegas que falten (por referencia)
 * y marca la difusión solo en las que se elijan.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( file_exists( __DIR__ . '/properties-catalog-data.php' ) ) {
	require __DIR__ . '/properties-catalog-data.php';
}
if ( ! function_exists( 'nexxus_catalog_assets' ) ) {
	/**
	 * Sin archivo de datos: el importador no muestra activos.
	 */
	function nexxus_catalog_assets() {
		return array();
	}
}

/**
 * Texto común de las fichas importadas.
 */
function nexxus_catalog_default_text() {
	return '<!-- wp:paragraph --><p>Oportunidad fuera de mercado presentada en formato ciego. La ubicación exacta, la titularidad, el precio y la documentación completa se facilitan en el dossier, a inversores validados que hayan aceptado el acuerdo de confidencialidad.</p><!-- /wp:paragraph -->';
}

/**
 * Busca un activo por su referencia.
 */
function nexxus_asset_by_ref( $ref ) {
	$found = get_posts(
		array(
			'post_type'   => 'nexxus_activo',
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_nexxus_a_referencia', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $ref, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * Página del importador.
 */
function nexxus_catalog_menu() {
	add_submenu_page( 'edit.php?post_type=nexxus_activo', 'Importar catálogo', 'Importar catálogo', 'edit_posts', 'nexxus-importar', 'nexxus_catalog_page' );
}
add_action( 'admin_menu', 'nexxus_catalog_menu' );

/**
 * Pantalla del importador.
 */
function nexxus_catalog_page() {
	$types = nexxus_asset_type_terms();
	echo '<div class="wrap"><h1>Importar catálogo de activos</h1>';
	if ( isset( $_GET['importados'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		printf( '<div class="notice notice-success"><p>Se han creado %d fichas y actualizado la difusión de %d.</p></div>', absint( $_GET['importados'] ), isset( $_GET['difusion'] ) ? absint( $_GET['difusion'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	echo '<p>Fichas ciegas del catálogo, sin precio ni propietario. Las que ya existen (misma referencia) no se duplican.</p>';
	echo '<p><strong>Difusión:</strong> marque solo los activos cuya propiedad haya autorizado su publicación. Los demás se crean ocultos y podrá autorizarlos más adelante desde cada ficha.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="nexxus_import_catalog">';
	wp_nonce_field( 'nexxus_import_catalog', 'nexxus_import_nonce' );
	echo '<p><label><input type="checkbox" id="nexxus-all"> Marcar todos como autorizados</label></p>';
	echo '<table class="widefat striped"><thead><tr><th>Difusión autorizada</th><th>Referencia</th><th>Activo</th><th>Tipo</th><th>Zona</th><th>Estado</th></tr></thead><tbody>';
	foreach ( nexxus_catalog_assets() as $a ) {
		$id     = nexxus_asset_by_ref( $a[0] );
		$status = $id ? ( nexxus_asset_is_authorized( $id ) ? 'Creada · visible' : 'Creada · oculta' ) : 'Pendiente de crear';
		printf(
			'<tr><td><input type="checkbox" class="nexxus-auth" name="auth[]" value="%1$s"%6$s aria-label="Autorizar %1$s"></td><td><code>%1$s</code></td><td>%2$s</td><td>%3$s</td><td>%4$s</td><td>%5$s</td></tr>',
			esc_attr( $a[0] ),
			esc_html( $a[2] ),
			esc_html( isset( $types[ $a[1] ] ) ? $types[ $a[1] ] : $a[1] ),
			esc_html( $a[3] ),
			esc_html( $status ),
			checked( $id && nexxus_asset_is_authorized( $id ), true, false )
		);
	}
	echo '</tbody></table>';
	submit_button( 'Crear las fichas que faltan y guardar la difusión' );
	echo '</form>';
	echo '<script>document.getElementById("nexxus-all").addEventListener("change",function(e){document.querySelectorAll(".nexxus-auth").forEach(function(c){c.checked=e.target.checked;});});</script>';
	echo '</div>';
}

/**
 * Crea las fichas que faltan y guarda la difusión elegida.
 */
function nexxus_handle_import_catalog() {
	if ( ! current_user_can( 'edit_posts' ) || ! isset( $_POST['nexxus_import_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexxus_import_nonce'] ) ), 'nexxus_import_catalog' ) ) {
		wp_die( 'No tiene permiso para esta acción.' );
	}
	nexxus_seed_asset_types();
	$auth    = isset( $_POST['auth'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['auth'] ) ) : array();
	$created = 0;
	$visible = 0;
	foreach ( nexxus_catalog_assets() as $order => $a ) {
		$id = nexxus_asset_by_ref( $a[0] );
		if ( ! $id ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'nexxus_activo',
					'post_status'  => 'publish',
					'post_title'   => $a[2],
					'post_content' => nexxus_catalog_default_text(),
					'menu_order'   => $order,
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			update_post_meta( $id, '_nexxus_a_referencia', $a[0] );
			update_post_meta( $id, '_nexxus_a_zona', $a[3] );
			update_post_meta( $id, '_nexxus_a_operacion', 'Venta' );
			update_post_meta( $id, '_nexxus_a_origen', 'terceros' );
			foreach ( array_slice( $a[4], 0, nexxus_asset_figure_count() ) as $n => $f ) {
				update_post_meta( $id, '_nexxus_a_k' . ( $n + 1 ), $f[0] );
				update_post_meta( $id, '_nexxus_a_l' . ( $n + 1 ), $f[1] );
			}
			wp_set_object_terms( $id, $a[1], 'nexxus_tipo_activo' );
			++$created;
		}
		$on = in_array( $a[0], $auth, true );
		update_post_meta( $id, '_nexxus_a_autorizado', $on ? '1' : '0' );
		if ( $on ) {
			++$visible;
		}
	}
	wp_safe_redirect(
		add_query_arg(
			array(
				'post_type'  => 'nexxus_activo',
				'page'       => 'nexxus-importar',
				'importados' => $created,
				'difusion'   => $visible,
			),
			admin_url( 'edit.php' )
		)
	);
	exit;
}
add_action( 'admin_post_nexxus_import_catalog', 'nexxus_handle_import_catalog' );
