<?php
/**
 * Formulario de contacto propio del tema (sin plugins).
 * Envía un correo al destinatario definido en Apariencia > Personalizar > NEXXUS · Contacto.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Destinatario del formulario.
 */
function nexxus_form_recipient() {
	$to = sanitize_email( get_theme_mod( 'nexxus_form_recipient', '' ) );
	if ( ! $to ) {
		$to = sanitize_email( nexxus_opt( 'contact_email' ) );
	}
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}
	return $to;
}

/**
 * Vuelve a la sección de contacto con el resultado del envío.
 */
function nexxus_form_redirect( $status, $form = 'contacto' ) {
	$anchor = 'club' === $form ? 'club-deal' : 'contacto';
	if ( 'contacto' === $form && ! empty( $_POST['formulario'] ) && 'valoracion' === $_POST['formulario'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$anchor = 'valoracion';
	}
	$back   = wp_get_referer();
	if ( ! $back ) {
		$back = home_url( '/' );
	}
	$back = remove_query_arg( array( 'contacto', 'club' ), $back );
	wp_safe_redirect( add_query_arg( $form, $status, $back ) . '#' . $anchor );
	exit;
}

/**
 * Procesa el envío.
 */
function nexxus_handle_contact() {
	// Trampa para robots: campo oculto que una persona nunca rellena.
	if ( ! empty( $_POST['web'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		nexxus_form_redirect( 'ok' );
	}

	// Límite de envíos por visitante (5 por hora) para frenar abusos.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'nexxus_cf_' . md5( $ip . wp_salt() );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		nexxus_form_redirect( 'limite' );
	}
	$guard = nexxus_guard_check();
	if ( $guard ) {
		nexxus_form_redirect( $guard );
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público sin sesión; protegido con trampa y límite de envíos.
	$name    = isset( $_POST['nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['nombre'] ) ) : '';
	$company = isset( $_POST['empresa'] ) ? sanitize_text_field( wp_unslash( $_POST['empresa'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['telefono'] ) ) : '';
	$type    = isset( $_POST['tipo'] ) ? sanitize_key( wp_unslash( $_POST['tipo'] ) ) : '';
	$message = isset( $_POST['mensaje'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ) ) : '';
	$consent = ! empty( $_POST['privacidad'] );
	// phpcs:enable

	$is_val = ! empty( $_POST['formulario'] ) && 'valoracion' === $_POST['formulario']; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( '' === $name || ! is_email( $email ) || ( '' === $message && ! $is_val ) || ! $consent ) {
		nexxus_form_redirect( 'error' );
	}

	$types      = nexxus_project_types();
	$type_label = isset( $types[ $type ] ) ? $types[ $type ] : 'Sin especificar';

	if ( $is_val ) {
		nexxus_handle_valuation( $name, $company, $email, $phone, $message, $key, $count );
	}

	$body  = "Nueva consulta desde la web de NEXXUS Advisor\n\n";
	$body .= 'Nombre: ' . $name . "\n";
	$body .= 'Empresa: ' . ( $company ? $company : '—' ) . "\n";
	$body .= 'Correo: ' . $email . "\n";
	$body .= 'Teléfono: ' . ( $phone ? $phone : '—' ) . "\n";
	$body .= 'Tipo de proyecto: ' . $type_label . "\n\n";
	$body .= "Mensaje:\n" . $message . "\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$subject = 'NEXXUS Advisor · Consulta web de ' . $name;
	$sent    = wp_mail( nexxus_form_recipient(), $subject, $body, $headers );
	if ( $sent ) {
		nexxus_verify_ack( array( 'email' => $email, 'name' => $name, 'recipient' => nexxus_form_recipient(), 'subject' => $subject ) );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	nexxus_form_redirect( $sent ? 'ok' : 'fallo' );
}
/**
 * Opciones del formulario «Valorar o vender mi activo».
 */
function nexxus_valuation_operations() {
	return array(
		'valorar'  => 'Conocer su valor',
		'vender'   => 'Venderlo',
		'alquilar' => 'Alquilarlo',
	);
}

function nexxus_valuation_assets() {
	return array(
		'nave'     => 'Nave industrial o logística',
		'local'    => 'Local comercial',
		'oficinas' => 'Oficinas',
		'edificio' => 'Edificio completo',
		'hotel'    => 'Hotel o residencia',
		'suelo'    => 'Suelo o solar',
		'vivienda' => 'Vivienda o cartera de viviendas',
		'otro'     => 'Otro',
	);
}

function nexxus_valuation_status() {
	return array(
		''          => 'Seleccione',
		'libre'     => 'Libre o vacío',
		'alquilado' => 'Alquilado a terceros',
		'uso'       => 'En uso propio',
		'obra'      => 'En construcción o por desarrollar',
	);
}

function nexxus_valuation_terms() {
	return array(
		''         => 'Seleccione',
		'ya'       => 'Lo antes posible',
		'6m'       => 'En los próximos 6 meses',
		'12m'      => 'En el próximo año',
		'explorar' => 'Solo quiero conocer el valor',
	);
}

/**
 * Envía la solicitud de valoración con todos sus datos.
 */
function nexxus_handle_valuation( $name, $company, $email, $phone, $message, $key, $count ) {
	$pick = function ( $field, $options ) {
		$v = isset( $_POST[ $field ] ) ? sanitize_key( wp_unslash( $_POST[ $field ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return ( '' !== $v && isset( $options[ $v ] ) ) ? $options[ $v ] : '—';
	};
	$text = function ( $field ) {
		$v = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return '' !== $v ? $v : '—';
	};
	$municipio = $text( 'municipio' );
	if ( '—' === $municipio || '' === $phone ) {
		nexxus_form_redirect( 'error' );
	}

	$op    = $pick( 'operacion', nexxus_valuation_operations() );
	$asset = $pick( 'activo', nexxus_valuation_assets() );

	$body  = "Solicitud de valoración desde la web de NEXXUS Advisor\n\n";
	$body .= 'Qué desea: ' . $op . "\n";
	$body .= 'Tipo de activo: ' . $asset . "\n";
	$body .= 'Municipio: ' . $municipio . "\n";
	$body .= 'Superficie (m²): ' . $text( 'superficie' ) . "\n";
	$body .= 'Situación: ' . $pick( 'situacion', nexxus_valuation_status() ) . "\n";
	$body .= 'Renta anual actual (€): ' . $text( 'renta' ) . "\n";
	$body .= 'Plazo: ' . $pick( 'plazo', nexxus_valuation_terms() ) . "\n\n";
	$body .= 'Nombre: ' . $name . "\n";
	$body .= 'Empresa: ' . ( $company ? $company : '—' ) . "\n";
	$body .= 'Correo: ' . $email . "\n";
	$body .= 'Teléfono: ' . $phone . "\n\n";
	$body .= "Comentarios:\n" . ( $message ? $message : '—' ) . "\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);
	$subject = 'NEXXUS Advisor · Valoración: ' . $asset . ' en ' . $municipio . ' (' . $name . ')';
	$sent    = wp_mail( nexxus_form_recipient(), $subject, $body, $headers );
	if ( $sent ) {
		nexxus_verify_ack( array( 'email' => $email, 'name' => $name, 'recipient' => nexxus_form_recipient(), 'subject' => $subject ) );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	nexxus_form_redirect( $sent ? 'ok' : 'fallo' );
}

add_action( 'admin_post_nopriv_nexxus_contact', 'nexxus_handle_contact' );
add_action( 'admin_post_nexxus_contact', 'nexxus_handle_contact' );

/**
 * Mensaje de resultado para mostrar sobre el formulario.
 */
function nexxus_form_notice( $form = 'contacto' ) {
	if ( empty( $_GET[ $form ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$status   = sanitize_key( wp_unslash( $_GET[ $form ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$messages = array(
		'ok'     => array( 'ok', 'club' === $form ? 'Gracias. Hemos recibido su solicitud y nos pondremos en contacto con usted.' : 'Gracias. Hemos recibido su consulta y le responderemos en breve.' ),
		'error'  => array( 'ko', 'club' === $form ? 'Revise el formulario: nombre, correo y aceptación de la política de privacidad son obligatorios.' : 'Revise el formulario: nombre, correo, mensaje y aceptación de la política de privacidad son obligatorios.' ),
		'limite' => array( 'ko', 'Ha alcanzado el máximo de envíos por hora. Puede escribirnos o llamarnos directamente.' ),
		'fallo'  => array( 'ko', 'No hemos podido enviar su solicitud. Por favor, escríbanos o llámenos directamente.' ),
	);
	$messages += nexxus_guard_messages();
	if ( ! isset( $messages[ $status ] ) ) {
		return;
	}
	printf(
		'<p class="form-notice form-notice--%1$s" role="status">%2$s</p>',
		esc_attr( $messages[ $status ][0] ),
		esc_html( $messages[ $status ][1] )
	);
}

/**
 * Perfiles de inversor del formulario del Club Deal.
 */
function nexxus_club_profiles() {
	return array(
		'particular'    => 'Inversor particular',
		'family-office' => 'Family office',
		'institucional' => 'Fondo o inversor institucional',
		'propietario'   => 'Promotor o propietario de un activo',
		'otro'          => 'Otro',
	);
}

/**
 * Tipos de operación de interés.
 */
function nexxus_club_interests() {
	return array(
		'terciario'   => 'Terciario e industrial',
		'residencial' => 'Residencial en altura',
		'suelo'       => 'Suelo para desarrollo',
	);
}

/**
 * Destinatario de las solicitudes del Club Deal.
 */
function nexxus_club_recipient() {
	$to = sanitize_email( get_theme_mod( 'nexxus_club_recipient', '' ) );
	return $to ? $to : nexxus_form_recipient();
}

/**
 * Procesa la solicitud de información del Club Deal.
 */
function nexxus_handle_club() {
	if ( ! empty( $_POST['web'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		nexxus_form_redirect( 'ok', 'club' );
	}

	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'nexxus_cf_' . md5( $ip . wp_salt() );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		nexxus_form_redirect( 'limite', 'club' );
	}
	$guard = nexxus_guard_check();
	if ( $guard ) {
		nexxus_form_redirect( $guard, 'club' );
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público sin sesión; protegido con trampa y límite de envíos.
	$name     = isset( $_POST['nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['nombre'] ) ) : '';
	$company  = isset( $_POST['empresa'] ) ? sanitize_text_field( wp_unslash( $_POST['empresa'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone    = isset( $_POST['telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['telefono'] ) ) : '';
	$profile  = isset( $_POST['perfil'] ) ? sanitize_key( wp_unslash( $_POST['perfil'] ) ) : '';
	$interest = isset( $_POST['interes'] ) && is_array( $_POST['interes'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['interes'] ) ) : array();
	$message  = isset( $_POST['mensaje'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ) ) : '';
	$consent  = ! empty( $_POST['privacidad'] );
	// phpcs:enable

	if ( '' === $name || ! is_email( $email ) || ! $consent ) {
		nexxus_form_redirect( 'error', 'club' );
	}

	$profiles  = nexxus_club_profiles();
	$interests = nexxus_club_interests();
	$chosen    = array();
	foreach ( $interest as $slug ) {
		if ( isset( $interests[ $slug ] ) ) {
			$chosen[] = $interests[ $slug ];
		}
	}

	$body  = "Nueva solicitud de información del Club Deal Inmobiliario\n\n";
	$body .= 'Nombre: ' . $name . "\n";
	$body .= 'Empresa u organización: ' . ( $company ? $company : '—' ) . "\n";
	$body .= 'Correo: ' . $email . "\n";
	$body .= 'Teléfono: ' . ( $phone ? $phone : '—' ) . "\n";
	$body .= 'Perfil: ' . ( isset( $profiles[ $profile ] ) ? $profiles[ $profile ] : 'Sin especificar' ) . "\n";
	$body .= 'Operaciones de interés: ' . ( $chosen ? implode( ', ', $chosen ) : 'Sin especificar' ) . "\n\n";
	$body .= "Comentarios:\n" . ( $message ? $message : '—' ) . "\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$subject = 'NEXXUS Advisor · Club Deal · Solicitud de ' . $name;
	$sent    = wp_mail( nexxus_club_recipient(), $subject, $body, $headers );
	if ( $sent ) {
		nexxus_verify_ack( array( 'email' => $email, 'name' => $name, 'recipient' => nexxus_club_recipient(), 'subject' => $subject ) );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	nexxus_form_redirect( $sent ? 'ok' : 'fallo', 'club' );
}
add_action( 'admin_post_nopriv_nexxus_club', 'nexxus_handle_club' );
add_action( 'admin_post_nexxus_club', 'nexxus_handle_club' );
