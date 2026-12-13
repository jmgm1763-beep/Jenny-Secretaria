<?php
/**
 * Club Deal: oportunidades de inversión abiertas.
 *
 * Listado en /club-deal/ y cada ficha en /club-deal/<nombre>/.
 * Una oportunidad solo es pública si está marcada «Publicar en la web».
 * La rentabilidad y las condiciones económicas no se publican: se facilitan
 * a inversores validados que lo solicitan.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipo de contenido «Oportunidad».
 */
function nexxus_register_opportunities() {
	register_post_type(
		'nexxus_oportunidad',
		array(
			'labels'             => array(
				'name'                  => 'Oportunidades',
				'singular_name'         => 'Oportunidad',
				'add_new'               => 'Añadir oportunidad',
				'add_new_item'          => 'Añadir oportunidad',
				'edit_item'             => 'Editar oportunidad',
				'view_item'             => 'Ver ficha',
				'search_items'          => 'Buscar oportunidades',
				'not_found'             => 'Todavía no hay oportunidades.',
				'all_items'             => 'Todas las oportunidades',
				'menu_name'             => 'Club Deal',
				'featured_image'        => 'Imagen principal',
				'set_featured_image'    => 'Elegir imagen principal',
				'remove_featured_image' => 'Quitar imagen principal',
			),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_rest'       => true,
			'show_in_nav_menus'  => false,
			'has_archive'        => 'club-deal',
			'rewrite'            => array(
				'slug'       => 'club-deal',
				'with_front' => false,
			),
			'menu_position'      => 23,
			'menu_icon'          => 'dashicons-groups',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'nexxus_register_opportunities' );

/**
 * Estados de una oportunidad.
 */
function nexxus_op_states() {
	return array(
		'abierta' => 'Abierta',
		'proxima' => 'Próximamente',
		'cierre'  => 'En cierre',
		'cerrada' => 'Cerrada',
	);
}

/**
 * Campos de texto de la ficha.
 */
function nexxus_op_text_fields() {
	return array(
		'referencia'   => array( 'Referencia', 'Ej.: CD-AMP-01' ),
		'tipologia'    => array( 'Tipo de operación', 'Ej.: Promoción residencial · Obra nueva' ),
		'zona'         => array( 'Zona', 'Ciudad o área, sin dirección exacta' ),
		'inversion'    => array( 'Inversión total', 'Ej.: 1,2 M€ · o «A consultar»' ),
		'ticket'       => array( 'Ticket mínimo', 'Ej.: 50.000 € · o «A consultar»' ),
		'plazo'        => array( 'Plazo previsto', 'Ej.: 18–24 meses' ),
		'comprometido' => array( 'Capital comprometido (%)', 'Número de 0 a 100. Vacío: no se muestra' ),
	);
}

/**
 * Meta box de la oportunidad.
 */
function nexxus_op_meta_boxes() {
	add_meta_box( 'nexxus_op_ficha', 'Ficha de la oportunidad', 'nexxus_op_meta_box_html', 'nexxus_oportunidad', 'normal', 'high' );
	add_meta_box( 'nexxus_op_pub', 'Publicación', 'nexxus_op_pub_box_html', 'nexxus_oportunidad', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'nexxus_op_meta_boxes' );

/**
 * Campos principales.
 */
function nexxus_op_meta_box_html( $post ) {
	wp_nonce_field( 'nexxus_op_save', 'nexxus_op_nonce' );
	echo '<p>No publique la rentabilidad objetivo ni el precio: se facilitan a inversores validados que lo solicitan. La ubicación, solo a nivel de zona.</p>';
	echo '<table class="form-table"><tbody>';
	foreach ( nexxus_op_text_fields() as $key => $f ) {
		printf(
			'<tr><th><label for="nx-op-%1$s">%2$s</label></th><td><input class="regular-text" id="nx-op-%1$s" name="nexxus_op[%1$s]" value="%3$s" placeholder="%4$s"></td></tr>',
			esc_attr( $key ),
			esc_html( $f[0] ),
			esc_attr( get_post_meta( $post->ID, '_nexxus_o_' . $key, true ) ),
			esc_attr( $f[1] )
		);
	}
	$state = get_post_meta( $post->ID, '_nexxus_o_estado', true );
	echo '<tr><th><label for="nx-op-estado">Estado</label></th><td><select id="nx-op-estado" name="nexxus_op[estado]">';
	foreach ( nexxus_op_states() as $k => $v ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $state ? $state : 'abierta', $k, false ), esc_html( $v ) );
	}
	echo '</select></td></tr>';
	for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
		printf(
			'<tr><th>Cifra %1$d</th><td><input name="nexxus_op[k%1$d]" value="%2$s" placeholder="Valor, ej.: 1.236 m²" style="width:40%%"> <input name="nexxus_op[l%1$d]" value="%3$s" placeholder="Etiqueta, ej.: Parcela" style="width:50%%"></td></tr>',
			absint( $i ),
			esc_attr( get_post_meta( $post->ID, '_nexxus_o_k' . $i, true ) ),
			esc_attr( get_post_meta( $post->ID, '_nexxus_o_l' . $i, true ) )
		);
	}
	echo '</tbody></table>';
	printf(
		'<p><label for="nx-op-gal"><strong>Galería</strong> (identificadores de imágenes de Medios, separados por comas)</label><br><input class="large-text" id="nx-op-gal" name="nexxus_op[galeria]" value="%s"></p>',
		esc_attr( get_post_meta( $post->ID, '_nexxus_o_galeria', true ) )
	);
}

/**
 * Casilla de publicación.
 */
function nexxus_op_pub_box_html( $post ) {
	printf(
		'<p><label><input type="checkbox" name="nexxus_op[publicar]" value="1"%s> <strong>Publicar en la web</strong></label></p><p class="description">Sin marcar, la ficha queda oculta aunque esté publicada en WordPress.</p>',
		checked( get_post_meta( $post->ID, '_nexxus_o_publicar', true ), '1', false )
	);
}

/**
 * Guarda la ficha.
 */
function nexxus_op_save( $post_id ) {
	if ( ! isset( $_POST['nexxus_op_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexxus_op_nonce'] ) ), 'nexxus_op_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['nexxus_op'] ) ? map_deep( wp_unslash( (array) $_POST['nexxus_op'] ), 'sanitize_text_field' ) : array();
	nexxus_op_store( $post_id, $in );
}
add_action( 'save_post_nexxus_oportunidad', 'nexxus_op_save' );

/**
 * Guarda los datos de una oportunidad (formulario o sincronización).
 *
 * @param int   $post_id ID.
 * @param array $in      Datos ya saneados.
 */
function nexxus_op_store( $post_id, $in ) {
	foreach ( array_keys( nexxus_op_text_fields() ) as $key ) {
		update_post_meta( $post_id, '_nexxus_o_' . $key, isset( $in[ $key ] ) ? $in[ $key ] : '' );
	}
	$state = isset( $in['estado'] ) && isset( nexxus_op_states()[ $in['estado'] ] ) ? $in['estado'] : 'abierta';
	update_post_meta( $post_id, '_nexxus_o_estado', $state );
	for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
		update_post_meta( $post_id, '_nexxus_o_k' . $i, isset( $in[ 'k' . $i ] ) ? $in[ 'k' . $i ] : '' );
		update_post_meta( $post_id, '_nexxus_o_l' . $i, isset( $in[ 'l' . $i ] ) ? $in[ 'l' . $i ] : '' );
	}
	if ( isset( $in['galeria'] ) ) {
		update_post_meta( $post_id, '_nexxus_o_galeria', implode( ',', array_filter( array_map( 'absint', explode( ',', $in['galeria'] ) ) ) ) );
	}
	update_post_meta( $post_id, '_nexxus_o_publicar', ! empty( $in['publicar'] ) ? '1' : '0' );
}

/**
 * Columna «Web» en el listado del escritorio.
 */
function nexxus_op_columns( $cols ) {
	return array_merge( $cols, array( 'nx_estado' => 'Estado', 'nx_web' => 'Web' ) );
}
add_filter( 'manage_nexxus_oportunidad_posts_columns', 'nexxus_op_columns' );

/**
 * Contenido de las columnas.
 */
function nexxus_op_column_content( $col, $post_id ) {
	if ( 'nx_web' === $col ) {
		echo nexxus_op_is_public( $post_id ) ? '✔ Visible' : '— Oculta';
	}
	if ( 'nx_estado' === $col ) {
		$s = get_post_meta( $post_id, '_nexxus_o_estado', true );
		echo esc_html( isset( nexxus_op_states()[ $s ] ) ? nexxus_op_states()[ $s ] : 'Abierta' );
	}
}
add_action( 'manage_nexxus_oportunidad_posts_custom_column', 'nexxus_op_column_content', 10, 2 );

/**
 * ¿Se muestra en la web?
 */
function nexxus_op_is_public( $post_id ) {
	return '1' === get_post_meta( $post_id, '_nexxus_o_publicar', true );
}

/**
 * Filtro de publicación para consultas públicas.
 */
function nexxus_op_public_meta_query() {
	return array(
		array(
			'key'   => '_nexxus_o_publicar',
			'value' => '1',
		),
	);
}

/**
 * El listado público solo muestra las oportunidades publicadas.
 */
function nexxus_op_main_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'nexxus_oportunidad' ) ) {
		return;
	}
	$query->set( 'meta_query', nexxus_op_public_meta_query() );
	$query->set( 'posts_per_page', 60 );
	$query->set(
		'orderby',
		array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		)
	);
}
add_action( 'pre_get_posts', 'nexxus_op_main_query' );

/**
 * Una ficha no publicada da «página no encontrada» (salvo a quien puede editarla).
 */
function nexxus_op_block_hidden() {
	if ( is_singular( 'nexxus_oportunidad' ) && ! nexxus_op_is_public( get_queried_object_id() ) && ! current_user_can( 'edit_post', get_queried_object_id() ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'nexxus_op_block_hidden' );

/**
 * Oportunidades publicadas; las cerradas, al final.
 *
 * @param int  $limit       Máximo.
 * @param bool $only_active Excluir las cerradas.
 */
function nexxus_get_opportunities( $limit = 60, $only_active = false ) {
	$posts = get_posts(
		array(
			'post_type'        => 'nexxus_oportunidad',
			'post_status'      => 'publish',
			'numberposts'      => 100,
			'meta_query'       => nexxus_op_public_meta_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'suppress_filters' => false,
		)
	);
	$rank = array_flip( array_keys( nexxus_op_states() ) );
	usort(
		$posts,
		function ( $a, $b ) use ( $rank ) {
			$sa = get_post_meta( $a->ID, '_nexxus_o_estado', true );
			$sb = get_post_meta( $b->ID, '_nexxus_o_estado', true );
			$ra = isset( $rank[ $sa ] ) ? $rank[ $sa ] : 0;
			$rb = isset( $rank[ $sb ] ) ? $rank[ $sb ] : 0;
			return $ra === $rb ? $a->menu_order - $b->menu_order : $ra - $rb;
		}
	);
	if ( $only_active ) {
		$posts = array_values(
			array_filter(
				$posts,
				function ( $p ) {
					return 'cerrada' !== get_post_meta( $p->ID, '_nexxus_o_estado', true );
				}
			)
		);
	}
	return array_slice( $posts, 0, $limit );
}

/**
 * Datos de una oportunidad listos para mostrar.
 */
function nexxus_op_data( $post ) {
	$id   = $post->ID;
	$data = array();
	foreach ( array_keys( nexxus_op_text_fields() ) as $key ) {
		$data[ $key ] = (string) get_post_meta( $id, '_nexxus_o_' . $key, true );
	}
	$state             = get_post_meta( $id, '_nexxus_o_estado', true );
	$states            = nexxus_op_states();
	$data['estado']    = isset( $states[ $state ] ) ? $state : 'abierta';
	$data['estado_tx'] = $states[ $data['estado'] ];
	$data['pct']       = '' === $data['comprometido'] ? null : max( 0, min( 100, (int) $data['comprometido'] ) );
	$data['figures']   = array();
	for ( $i = 1; $i <= nexxus_asset_figure_count(); $i++ ) {
		$k = (string) get_post_meta( $id, '_nexxus_o_k' . $i, true );
		$l = (string) get_post_meta( $id, '_nexxus_o_l' . $i, true );
		if ( '' !== $k ) {
			$data['figures'][] = array( $k, $l );
		}
	}
	$data['galeria'] = array_values( array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $id, '_nexxus_o_galeria', true ) ) ) ) );
	return $data;
}

/**
 * Enlace al listado de oportunidades.
 */
function nexxus_opportunities_url() {
	$url = get_post_type_archive_link( 'nexxus_oportunidad' );
	return $url ? $url : home_url( '/club-deal/' );
}

/**
 * Texto que el inversor declara al solicitar información.
 */
function nexxus_op_consent_texts() {
	return array(
		'risk'      => 'Declaro que actúo como inversor y entiendo que la inversión inmobiliaria conlleva riesgo, incluida la pérdida del capital, y que esta ficha no es una oferta de inversión.',
		'privacy'   => 'Acepto que NEXXUS Advisor trate mis datos para atender esta solicitud.',
		'marketing' => 'Deseo recibir otras oportunidades de inversión de NEXXUS Advisor por correo electrónico.',
	);
}

/**
 * Vuelve a la ficha con el resultado del envío.
 */
function nexxus_op_redirect( $status, $post_id = 0 ) {
	$back = $post_id ? get_permalink( $post_id ) : nexxus_opportunities_url();
	wp_safe_redirect( add_query_arg( 'dossier', $status, remove_query_arg( 'dossier', $back ) ) . '#solicitar' );
	exit;
}

/**
 * Procesa la solicitud de información de una oportunidad.
 */
function nexxus_handle_op_request() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público sin sesión; protegido con trampa y límite de envíos.
	$post_id = isset( $_POST['oportunidad'] ) ? absint( $_POST['oportunidad'] ) : 0;
	$op      = $post_id ? get_post( $post_id ) : null;
	if ( ! $op || 'nexxus_oportunidad' !== $op->post_type || 'publish' !== $op->post_status || ! nexxus_op_is_public( $post_id ) ) {
		nexxus_op_redirect( 'error' );
	}
	if ( ! empty( $_POST['web'] ) ) {
		nexxus_op_redirect( 'ok', $post_id );
	}
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'nexxus_cf_' . md5( $ip . wp_salt() );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		nexxus_op_redirect( 'limite', $post_id );
	}
	$guard = nexxus_guard_check();
	if ( $guard ) {
		nexxus_op_redirect( $guard, $post_id );
	}

	$name      = isset( $_POST['nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['nombre'] ) ) : '';
	$company   = isset( $_POST['empresa'] ) ? sanitize_text_field( wp_unslash( $_POST['empresa'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone     = isset( $_POST['telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['telefono'] ) ) : '';
	$profile   = isset( $_POST['perfil'] ) ? sanitize_key( wp_unslash( $_POST['perfil'] ) ) : '';
	$amount    = isset( $_POST['importe'] ) ? sanitize_text_field( wp_unslash( $_POST['importe'] ) ) : '';
	$notes     = isset( $_POST['mensaje'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ) ) : '';
	$risk      = ! empty( $_POST['riesgo'] );
	$privacy   = ! empty( $_POST['privacidad'] );
	$marketing = ! empty( $_POST['comunicaciones'] );
	// phpcs:enable

	if ( '' === $name || ! is_email( $email ) || ! $risk || ! $privacy ) {
		nexxus_op_redirect( 'error', $post_id );
	}

	$data     = nexxus_op_data( $op );
	$ref      = $data['referencia'] ? $data['referencia'] : get_the_title( $op );
	$profiles = nexxus_dossier_profiles();
	$amounts  = nexxus_op_amounts();
	$texts    = nexxus_op_consent_texts();
	$when     = wp_date( 'd/m/Y H:i' );

	$body  = "Nueva solicitud de información · Club Deal\n\n";
	$body .= 'Oportunidad: ' . get_the_title( $op ) . ' (' . $ref . ")\n";
	$body .= 'Ficha: ' . get_permalink( $op ) . "\n\n";
	$body .= 'Nombre: ' . $name . "\n";
	$body .= 'Empresa: ' . ( $company ? $company : '—' ) . "\n";
	$body .= 'Correo: ' . $email . "\n";
	$body .= 'Teléfono: ' . ( $phone ? $phone : '—' ) . "\n";
	$body .= 'Perfil: ' . ( isset( $profiles[ $profile ] ) ? $profiles[ $profile ] : 'Sin especificar' ) . "\n";
	$body .= 'Importe orientativo: ' . ( isset( $amounts[ $amount ] ) ? $amounts[ $amount ] : 'Sin especificar' ) . "\n";
	$body .= "Comentarios:\n" . ( $notes ? $notes : '—' ) . "\n\n";
	$body .= 'Declaraciones (' . $when . "):\n";
	$body .= '· Riesgo: Sí — «' . $texts['risk'] . "»\n";
	$body .= '· Privacidad: Sí — «' . $texts['privacy'] . "»\n";
	$body .= '· Comunicaciones comerciales: ' . ( $marketing ? 'Sí — «' . $texts['marketing'] . '»' : 'No' ) . "\n\n";
	$body .= "Siguiente paso: valide al inversor antes de enviarle las condiciones de la operación.\n";

	$log_id = wp_insert_post(
		array(
			'post_type'    => 'nexxus_solicitud',
			'post_status'  => 'private',
			'post_title'   => 'Club Deal · ' . $ref . ' · ' . $name,
			'post_content' => $body,
		)
	);
	if ( $log_id && ! is_wp_error( $log_id ) ) {
		update_post_meta( $log_id, '_nexxus_s_oportunidad', $post_id );
		update_post_meta( $log_id, '_nexxus_s_email', $email );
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
			'label'     => 'la información de la oportunidad ' . $ref,
			'recipient' => nexxus_club_recipient(),
			'subject'   => 'Club Deal · Solicitud de información ' . $ref . ' · ' . $name,
			'body'      => $body,
			'headers'   => $headers,
			'back'      => get_permalink( $op ),
			'log_id'    => ( $log_id && ! is_wp_error( $log_id ) ) ? $log_id : 0,
		)
	);

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	nexxus_op_redirect( $status, $post_id );
}
add_action( 'admin_post_nopriv_nexxus_op_request', 'nexxus_handle_op_request' );
add_action( 'admin_post_nexxus_op_request', 'nexxus_handle_op_request' );

/**
 * Tramos de importe orientativo.
 */
function nexxus_op_amounts() {
	return array(
		''       => 'Seleccione…',
		'hasta50'  => 'Hasta 50.000 €',
		'50-150'   => '50.000 – 150.000 €',
		'150-500'  => '150.000 – 500.000 €',
		'mas500'   => 'Más de 500.000 €',
	);
}

/**
 * Tarjeta de oportunidad (listado, portada y «otras oportunidades»).
 */
function nexxus_op_card( $post ) {
	$d    = nexxus_op_data( $post );
	$link = get_permalink( $post );
	ob_start();
	?>
	<article class="asset opcard opcard--<?php echo esc_attr( $d['estado'] ); ?>">
		<a class="asset__img<?php echo has_post_thumbnail( $post ) ? '' : ' asset__img--empty asset__img--naves'; ?>" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail( $post ) ) : ?>
				<?php echo get_the_post_thumbnail( $post, 'nexxus-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
			<?php else : ?>
				<?php echo nexxus_asset_placeholder( $d ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<span class="asset__type"><?php echo esc_html( $d['estado_tx'] ); ?></span>
		</a>
		<p class="asset__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $d['zona'], $d['referencia'] ) ) ) ); ?></p>
		<h3><a class="project__link" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
		<?php if ( $d['tipologia'] ) : ?>
			<p class="opcard__kind"><?php echo esc_html( $d['tipologia'] ); ?></p>
		<?php endif; ?>
		<dl class="asset__figs">
			<div><dt>Ticket mínimo</dt><dd><?php echo esc_html( $d['ticket'] ? $d['ticket'] : 'A consultar' ); ?></dd></div>
			<div><dt>Plazo</dt><dd><?php echo esc_html( $d['plazo'] ? $d['plazo'] : 'A consultar' ); ?></dd></div>
		</dl>
		<?php if ( null !== $d['pct'] ) : ?>
			<div class="opbar" role="img" aria-label="<?php echo esc_attr( $d['pct'] . ' % del capital comprometido' ); ?>"><span style="width:<?php echo esc_attr( $d['pct'] ); ?>%"></span></div>
			<p class="asset__foot"><?php echo esc_html( $d['pct'] ); ?> % comprometido</p>
		<?php else : ?>
			<p class="asset__foot">Condiciones para inversores validados</p>
		<?php endif; ?>
	</article>
	<?php
	return ob_get_clean();
}
