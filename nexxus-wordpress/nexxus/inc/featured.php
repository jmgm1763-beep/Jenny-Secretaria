<?php
/**
 * Destacado en portada: tarjeta flotante con un activo exclusivo
 * o una oportunidad de inversión.
 *
 * Se gestiona desde cada ficha (casilla «Destacar en portada» y fechas)
 * o desde la hoja de cálculo sincronizada. Si hay varios, la tarjeta rota.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta box «Destacar en portada» en activos y oportunidades.
 */
function nexxus_featured_meta_box() {
	foreach ( array( 'nexxus_activo', 'nexxus_oportunidad' ) as $type ) {
		add_meta_box( 'nexxus_featured', 'Destacar en portada', 'nexxus_featured_box_html', $type, 'side', 'default' );
	}
}
add_action( 'add_meta_boxes', 'nexxus_featured_meta_box' );

/**
 * Campos del destacado.
 */
function nexxus_featured_box_html( $post ) {
	wp_nonce_field( 'nexxus_featured_save', 'nexxus_featured_nonce' );
	printf(
		'<p><label><input type="checkbox" name="nexxus_feat[on]" value="1"%s> Mostrar en la ventana flotante de la portada</label></p>',
		checked( get_post_meta( $post->ID, '_nexxus_destacado', true ), '1', false )
	);
	printf(
		'<p><label>Desde<br><input type="date" name="nexxus_feat[desde]" value="%s"></label></p><p><label>Hasta<br><input type="date" name="nexxus_feat[hasta]" value="%s"></label></p><p class="description">Fechas opcionales. Solo se muestran fichas visibles en la web.</p>',
		esc_attr( get_post_meta( $post->ID, '_nexxus_dest_desde', true ) ),
		esc_attr( get_post_meta( $post->ID, '_nexxus_dest_hasta', true ) )
	);
}

/**
 * Guarda el destacado desde el formulario.
 */
function nexxus_featured_save( $post_id ) {
	if ( ! isset( $_POST['nexxus_featured_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexxus_featured_nonce'] ) ), 'nexxus_featured_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['nexxus_feat'] ) ? map_deep( wp_unslash( (array) $_POST['nexxus_feat'] ), 'sanitize_text_field' ) : array();
	nexxus_featured_store( $post_id, ! empty( $in['on'] ), isset( $in['desde'] ) ? $in['desde'] : '', isset( $in['hasta'] ) ? $in['hasta'] : '' );
}
add_action( 'save_post_nexxus_activo', 'nexxus_featured_save' );
add_action( 'save_post_nexxus_oportunidad', 'nexxus_featured_save' );

/**
 * Normaliza una fecha (AAAA-MM-DD o DD/MM/AAAA). Vacío si no es válida.
 */
function nexxus_featured_date( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '#^(\d{1,2})/(\d{1,2})/(\d{4})$#', $value, $m ) ) {
		$value = sprintf( '%04d-%02d-%02d', $m[3], $m[2], $m[1] );
	}
	return preg_match( '#^\d{4}-\d{2}-\d{2}$#', $value ) ? $value : '';
}

/**
 * Guarda el destacado (formulario o sincronización).
 */
function nexxus_featured_store( $post_id, $on, $from, $to ) {
	update_post_meta( $post_id, '_nexxus_destacado', $on ? '1' : '0' );
	update_post_meta( $post_id, '_nexxus_dest_desde', nexxus_featured_date( $from ) );
	update_post_meta( $post_id, '_nexxus_dest_hasta', nexxus_featured_date( $to ) );
}

/**
 * Fichas destacadas visibles hoy.
 *
 * @return array Lista de arrays con los datos de la tarjeta.
 */
function nexxus_featured_items() {
	$posts = get_posts(
		array(
			'post_type'        => array( 'nexxus_activo', 'nexxus_oportunidad' ),
			'post_status'      => 'publish',
			'numberposts'      => 12,
			'meta_key'         => '_nexxus_destacado', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'       => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'suppress_filters' => false,
		)
	);
	$today = wp_date( 'Y-m-d' );
	$items = array();
	foreach ( $posts as $p ) {
		$from = get_post_meta( $p->ID, '_nexxus_dest_desde', true );
		$to   = get_post_meta( $p->ID, '_nexxus_dest_hasta', true );
		if ( ( $from && $today < $from ) || ( $to && $today > $to ) ) {
			continue;
		}
		if ( 'nexxus_activo' === $p->post_type ) {
			if ( ! nexxus_asset_is_authorized( $p->ID ) ) {
				continue;
			}
			$d     = nexxus_asset_data( $p );
			$label = 'Activo exclusivo';
			$figs  = array_slice( $d['figures'], 0, 2 );
			$meta  = $d['zona'];
		} else {
			if ( ! nexxus_op_is_public( $p->ID ) ) {
				continue;
			}
			$d     = nexxus_op_data( $p );
			if ( 'cerrada' === $d['estado'] ) {
				continue;
			}
			$label = 'Oportunidad de inversión';
			$figs  = array_slice( $d['figures'], 0, 2 );
			$meta  = $d['zona'];
		}
		$items[] = array(
			'id'    => $p->ID,
			'label' => $label,
			'title' => get_the_title( $p ),
			'meta'  => $meta,
			'figs'  => $figs,
			'url'   => get_permalink( $p ),
			'img'   => has_post_thumbnail( $p ) ? get_the_post_thumbnail_url( $p, 'nexxus-card' ) : '',
		);
	}
	return $items;
}

/**
 * Pinta la tarjeta flotante en la portada.
 */
function nexxus_featured_render() {
	if ( ! is_front_page() || ! get_theme_mod( 'nexxus_promo_show', true ) ) {
		return;
	}
	$items = nexxus_featured_items();
	if ( ! $items ) {
		return;
	}
	$key = substr( md5( implode( ',', wp_list_pluck( $items, 'id' ) ) ), 0, 8 );
	?>
	<aside class="promo" id="nx-promo" data-key="<?php echo esc_attr( $key ); ?>" aria-label="Destacado" hidden>
		<button class="promo__close" type="button" aria-label="Cerrar destacado">×</button>
		<?php foreach ( $items as $i => $it ) : ?>
			<a class="promo__item" href="<?php echo esc_url( $it['url'] ); ?>"<?php echo $i ? ' hidden' : ''; ?>>
				<span class="promo__img<?php echo $it['img'] ? '' : ' promo__img--empty'; ?>">
					<?php if ( $it['img'] ) : ?>
						<img src="<?php echo esc_url( $it['img'] ); ?>" alt="<?php echo esc_attr( $it['title'] ); ?>" loading="lazy" width="480" height="360">
					<?php else : ?>
						<?php echo nexxus_isotipo( 'isotipo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
				</span>
				<span class="promo__body">
					<span class="promo__label"><?php echo esc_html( $it['label'] ); ?></span>
					<span class="promo__title"><?php echo esc_html( $it['title'] ); ?></span>
					<?php if ( $it['meta'] ) : ?>
						<span class="promo__meta"><?php echo esc_html( $it['meta'] ); ?></span>
					<?php endif; ?>
					<?php if ( $it['figs'] ) : ?>
						<span class="promo__figs">
							<?php foreach ( $it['figs'] as $f ) : ?>
								<span><strong><?php echo esc_html( $f[0] ); ?></strong> <?php echo esc_html( $f[1] ); ?></span>
							<?php endforeach; ?>
						</span>
					<?php endif; ?>
					<span class="promo__cta">Ver ficha →</span>
				</span>
			</a>
		<?php endforeach; ?>
		<?php if ( count( $items ) > 1 ) : ?>
			<span class="promo__dots" aria-hidden="true">
				<?php foreach ( $items as $i => $it ) : ?>
					<span<?php echo $i ? '' : ' class="is-on"'; ?>></span>
				<?php endforeach; ?>
			</span>
		<?php endif; ?>
	</aside>
	<?php
}
add_action( 'wp_footer', 'nexxus_featured_render', 5 );
