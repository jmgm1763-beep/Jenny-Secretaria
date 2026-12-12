<?php
/**
 * Reseñas de Google (Perfil de Empresa).
 *
 * Se leen con la API de Google Places (New) desde el servidor, nunca desde el navegador del visitante,
 * y se guardan en caché 24 horas. El bloque permanece oculto hasta que se configuran el identificador
 * del sitio (Place ID) y la clave de la API en Apariencia > Personalizar > NEXXUS · Contacto rápido, reseñas y SEO.
 *
 * Solo se muestran reseñas reales tal como las devuelve Google, con su autor y la atribución a Google.
 * No se añaden datos estructurados de valoración propia (Google no los admite para la propia empresa).
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configuración de las reseñas.
 */
function nexxus_reviews_config() {
	return array(
		'place' => trim( (string) get_theme_mod( 'nexxus_gplace_id', '' ) ),
		'key'   => trim( (string) get_theme_mod( 'nexxus_gplaces_key', '' ) ),
		'show'  => (bool) get_theme_mod( 'nexxus_reviews_show', true ),
	);
}

/**
 * Enlace para escribir una reseña.
 */
function nexxus_review_write_url() {
	$c = nexxus_reviews_config();
	return $c['place'] ? 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $c['place'] ) : '';
}

/**
 * Datos de Google (con caché). Devuelve null si no hay configuración o no hay reseñas.
 */
function nexxus_google_reviews() {
	$c = nexxus_reviews_config();
	if ( ! $c['show'] || ! $c['place'] || ! $c['key'] ) {
		return null;
	}
	$cache_key = 'nexxus_greviews_' . md5( $c['place'] );
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return $cached ? $cached : null;
	}

	$response = wp_remote_get(
		'https://places.googleapis.com/v1/places/' . rawurlencode( $c['place'] ) . '?languageCode=es',
		array(
			'timeout' => 8,
			'headers' => array(
				'X-Goog-Api-Key'   => $c['key'],
				'X-Goog-FieldMask' => 'displayName,rating,userRatingCount,googleMapsUri,reviews',
			),
		)
	);
	$data = null;
	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( is_array( $body ) && ! empty( $body['rating'] ) ) {
			$reviews = array();
			foreach ( isset( $body['reviews'] ) ? (array) $body['reviews'] : array() as $r ) {
				$text = isset( $r['text']['text'] ) ? $r['text']['text'] : ( isset( $r['originalText']['text'] ) ? $r['originalText']['text'] : '' );
				if ( '' === trim( $text ) ) {
					continue;
				}
				$reviews[] = array(
					'rating' => isset( $r['rating'] ) ? (int) $r['rating'] : 0,
					'text'   => $text,
					'author' => isset( $r['authorAttribution']['displayName'] ) ? $r['authorAttribution']['displayName'] : 'Usuario de Google',
					'uri'    => isset( $r['authorAttribution']['uri'] ) ? $r['authorAttribution']['uri'] : '',
					'photo'  => isset( $r['authorAttribution']['photoUri'] ) ? $r['authorAttribution']['photoUri'] : '',
				);
			}
			$data = array(
				'rating'  => (float) $body['rating'],
				'count'   => isset( $body['userRatingCount'] ) ? (int) $body['userRatingCount'] : 0,
				'maps'    => isset( $body['googleMapsUri'] ) ? $body['googleMapsUri'] : '',
				'reviews' => array_slice( $reviews, 0, 5 ),
			);
		}
	}
	// Si Google no responde, se vuelve a intentar en una hora; si responde, se guarda un día.
	set_transient( $cache_key, $data ? $data : 0, $data ? DAY_IN_SECONDS : HOUR_IN_SECONDS );
	return $data;
}

/**
 * Al guardar el Personalizador se vacía la caché, para ver el resultado al momento.
 */
function nexxus_reviews_flush() {
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_nexxus\\_greviews\\_%' OR option_name LIKE '\\_transient\\_timeout\\_nexxus\\_greviews\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}
add_action( 'customize_save_after', 'nexxus_reviews_flush' );

/**
 * Estrellas.
 */
function nexxus_stars( $rating ) {
	$full = (int) round( $rating );
	$out  = '<span class="stars" aria-hidden="true">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= '<span class="' . ( $i <= $full ? 'is-on' : '' ) . '">★</span>';
	}
	return $out . '</span>';
}

/**
 * Sección de reseñas en la portada.
 */
function nexxus_reviews_section() {
	$d = nexxus_google_reviews();
	if ( ! $d ) {
		return;
	}
	$write = nexxus_review_write_url();
	?>
	<section class="section reviews" id="opiniones" aria-labelledby="opiniones-t">
		<div class="wrap">
			<div class="reviews__head">
				<div>
					<p class="eyebrow">Opiniones de clientes</p>
					<h2 id="opiniones-t">Lo que dicen de nosotros.</h2>
				</div>
				<div class="reviews__score">
					<p class="reviews__num"><?php echo esc_html( number_format_i18n( $d['rating'], 1 ) ); ?></p>
					<div>
						<?php echo nexxus_stars( $d['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<p class="reviews__count">
							<?php echo esc_html( sprintf( '%s sobre 5 · %s %s en Google', number_format_i18n( $d['rating'], 1 ), number_format_i18n( $d['count'] ), 1 === $d['count'] ? 'reseña' : 'reseñas' ) ); ?>
						</p>
					</div>
				</div>
			</div>

			<?php if ( $d['reviews'] ) : ?>
				<ul class="reviews__list">
					<?php foreach ( $d['reviews'] as $r ) : ?>
						<li class="review">
							<p class="review__stars" aria-label="<?php echo esc_attr( $r['rating'] . ' de 5 estrellas' ); ?>"><?php echo nexxus_stars( $r['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							<blockquote class="review__text"><p><?php echo esc_html( wp_trim_words( $r['text'], 70, '…' ) ); ?></p></blockquote>
							<p class="review__author">
								<?php if ( $r['photo'] ) : ?>
									<img src="<?php echo esc_url( $r['photo'] ); ?>" alt="" width="32" height="32" loading="lazy" referrerpolicy="no-referrer">
								<?php endif; ?>
								<?php if ( $r['uri'] ) : ?>
									<a href="<?php echo esc_url( $r['uri'] ); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html( $r['author'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $r['author'] ); ?>
								<?php endif; ?>
							</p>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="reviews__foot">
				<p class="reviews__attr">Reseñas publicadas en Google</p>
				<?php if ( $d['maps'] ) : ?>
					<a class="btn btn--line" href="<?php echo esc_url( $d['maps'] ); ?>" target="_blank" rel="noopener">Ver todas en Google</a>
				<?php endif; ?>
				<?php if ( $write ) : ?>
					<a class="btn" href="<?php echo esc_url( $write ); ?>" target="_blank" rel="noopener">Déjenos su reseña</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}
