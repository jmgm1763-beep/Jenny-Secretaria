<?php
/**
 * Protección de formularios (v1.18).
 *
 * Nivel 1 · Filtro invisible contra robots en todos los formularios:
 *   - el formulario debe enviarse desde un navegador real, tras una interacción y al menos 3 s después de abrir la página;
 *   - se rechazan correos de usar y tirar y dominios que no pueden recibir correo.
 * Nivel 2 · Verificación del correo con un clic:
 *   - dossier de Properties e información de oportunidades: la solicitud solo llega cuando el interesado confirma su correo;
 *   - contacto, valoración y Club Deal: la consulta llega al momento y se avisa cuando el interesado confirma su correo.
 *
 * Sin servicios externos ni cookies.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿Está activa la verificación obligatoria del correo en dossiers y oportunidades?
 */
function nexxus_verify_gate_on() {
	return (bool) get_theme_mod( 'nexxus_verify_gate', true );
}

/**
 * Dominios de correo temporal más habituales.
 */
function nexxus_disposable_domains() {
	return array(
		'10minutemail.com', '10minutemail.net', '20minutemail.com', 'guerrillamail.com', 'guerrillamail.net', 'guerrillamail.org',
		'guerrillamailblock.com', 'sharklasers.com', 'grr.la', 'mailinator.com', 'mailinator.net', 'maildrop.cc', 'yopmail.com',
		'yopmail.fr', 'yopmail.net', 'tempmail.com', 'temp-mail.org', 'temp-mail.io', 'tempmail.net', 'tempmailo.com', 'tempr.email',
		'throwawaymail.com', 'trashmail.com', 'trashmail.de', 'getnada.com', 'nada.email', 'dispostable.com', 'fakeinbox.com',
		'mintemail.com', 'mohmal.com', 'emailondeck.com', 'mailnesia.com', 'mytemp.email', 'spamgourmet.com', 'moakt.com',
		'burnermail.io', 'discard.email', 'mailpoof.com', 'inboxkitten.com', 'mail.tm', 'linshiyouxiang.net', 'tmpmail.org',
		'tmpmail.net', 'emailfake.com', 'fakemail.net', 'luxusmail.org', 'crazymailing.com', 'mail7.io', 'mvrht.net', 'spambox.us',
	);
}

/**
 * Comprueba que el correo es real: no temporal y con un dominio capaz de recibir correo.
 */
function nexxus_email_ok( $email ) {
	if ( ! is_email( $email ) ) {
		return false;
	}
	$domain = strtolower( substr( strrchr( $email, '@' ), 1 ) );
	if ( in_array( $domain, nexxus_disposable_domains(), true ) ) {
		return false;
	}
	if ( ! function_exists( 'checkdnsrr' ) ) {
		return true;
	}
	$cache = get_transient( 'nexxus_dns_' . md5( $domain ) );
	if ( false !== $cache ) {
		return 'ok' === $cache;
	}
	$ok = checkdnsrr( $domain . '.', 'MX' ) || checkdnsrr( $domain . '.', 'A' );
	if ( ! $ok && ! nexxus_dns_works() ) {
		return true; // Si el servidor no puede consultar DNS, no se bloquea a nadie.
	}
	set_transient( 'nexxus_dns_' . md5( $domain ), $ok ? 'ok' : 'ko', $ok ? DAY_IN_SECONDS : HOUR_IN_SECONDS );
	return $ok;
}

/**
 * ¿Puede el servidor consultar DNS? Se comprueba con un dominio que siempre existe.
 */
function nexxus_dns_works() {
	$c = get_transient( 'nexxus_dns_works' );
	if ( false === $c ) {
		$c = checkdnsrr( 'gmail.com.', 'MX' ) ? 'si' : 'no';
		set_transient( 'nexxus_dns_works', $c, HOUR_IN_SECONDS );
	}
	return 'si' === $c;
}

/**
 * Filtro invisible. Devuelve '' si el envío es válido, 'verifica' si parece un robot o 'correo' si el correo no es válido.
 */
function nexxus_guard_check() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público; esta función es la protección.
	$g = isset( $_POST['nx_g'] ) ? sanitize_text_field( wp_unslash( $_POST['nx_g'] ) ) : '';
	if ( ! preg_match( '/^v1\.(\d{1,9})\.1$/', $g, $m ) || (int) $m[1] < 3000 ) {
		return 'verifica';
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	// phpcs:enable
	if ( '' !== $email && ! nexxus_email_ok( $email ) ) {
		return 'correo';
	}
	return '';
}

/**
 * Mensajes comunes del filtro y de la verificación.
 */
function nexxus_guard_messages() {
	return array(
		'verifica'  => array( 'ko', 'No hemos podido verificar el envío. Espere unos segundos y vuelva a intentarlo. Si el problema continúa, llámenos o escríbanos por WhatsApp.' ),
		'correo'    => array( 'ko', 'Revise su correo electrónico: no parece una dirección válida o es una dirección temporal.' ),
		'pendiente' => array( 'ok', 'Casi está. Le hemos enviado un correo: pulse el botón «Confirmar mi correo» para completar la solicitud. Revise también la carpeta de spam.' ),
	);
}

/**
 * Crea una verificación y envía el correo al interesado.
 *
 * @param array $a kind (gate|ack), email, name, label, recipient, subject, body, headers, back, log_id.
 * @return bool Si se ha podido enviar el correo de confirmación.
 */
function nexxus_verify_create( $a ) {
	$token = wp_generate_password( 32, false, false );
	$gate  = 'gate' === $a['kind'];
	$a['created'] = time();
	set_transient( 'nexxus_v_' . md5( $token ), $a, $gate ? 2 * DAY_IN_SECONDS : 14 * DAY_IN_SECONDS );

	$url  = add_query_arg( 'nx_verificar', $token, home_url( '/' ) );
	$hi   = 'Hola, ' . $a['name'] . ":\n\n";
	$sign = "\n\n" . nexxus_opt( 'contact_name' ) . "\n" . nexxus_opt( 'contact_role' ) . " · NEXXUS Advisor\n" . nexxus_opt( 'contact_phone' ) . "\n";
	if ( $gate ) {
		$subject = 'Confirme su correo para recibir ' . $a['label'];
		$body    = $hi . 'Hemos recibido su solicitud de ' . $a['label'] . ". Para tramitarla, confirme que esta dirección de correo es suya pulsando este enlace:\n\n" . $url . "\n\nEl enlace caduca en 48 horas. Si no ha hecho esta solicitud, ignore este mensaje y no se tramitará." . $sign;
	} else {
		$subject = 'Hemos recibido su consulta · NEXXUS Advisor';
		$body    = $hi . "Gracias por escribirnos. Hemos recibido su consulta y le responderemos personalmente en breve.\n\nPara agilizar la respuesta, confirme que esta dirección de correo es suya:\n\n" . $url . "\n\nSi no ha escrito a NEXXUS Advisor, ignore este mensaje." . $sign;
	}
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	$reply   = sanitize_email( nexxus_opt( 'contact_email' ) );
	if ( $reply ) {
		$headers[] = 'Reply-To: NEXXUS Advisor <' . $reply . '>';
	}
	$sent = wp_mail( $a['email'], $subject, $body, $headers );
	if ( ! $sent ) {
		delete_transient( 'nexxus_v_' . md5( $token ) );
	}
	return $sent;
}

/**
 * Solicitud que solo se entrega al confirmar el correo (dossier, oportunidades).
 * Si el correo de confirmación no puede enviarse, se entrega al momento marcada como no verificada.
 *
 * @return string Estado para la redirección: pendiente, ok o fallo.
 */
function nexxus_verify_gate( $a ) {
	if ( nexxus_verify_gate_on() ) {
		$a['kind'] = 'gate';
		if ( nexxus_verify_create( $a ) ) {
			return 'pendiente';
		}
		$a['body'] = "⚠ Correo SIN verificar: no se pudo enviar el correo de confirmación al solicitante.\n\n" . $a['body'];
	}
	return wp_mail( $a['recipient'], $a['subject'], $a['body'], $a['headers'] ) ? 'ok' : 'fallo';
}

/**
 * Acuse con enlace de confirmación tras una consulta que ya se ha entregado (contacto, valoración, Club Deal).
 */
function nexxus_verify_ack( $a ) {
	$a['kind'] = 'ack';
	nexxus_verify_create( $a );
}

/**
 * Lee una verificación pendiente.
 */
function nexxus_verify_get( $token ) {
	$token = preg_replace( '/[^A-Za-z0-9]/', '', (string) $token );
	if ( strlen( $token ) !== 32 ) {
		return array( '', false );
	}
	return array( $token, get_transient( 'nexxus_v_' . md5( $token ) ) );
}

/**
 * Confirma el correo (botón de la página de verificación).
 */
function nexxus_handle_verify() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- el token de 32 caracteres hace de credencial de un solo uso.
	list( $token, $a ) = nexxus_verify_get( isset( $_POST['t'] ) ? sanitize_text_field( wp_unslash( $_POST['t'] ) ) : '' );
	$back = home_url( '/' );
	if ( ! $a ) {
		wp_safe_redirect( add_query_arg( 'nx_verificado', 'caducado', $back ) );
		exit;
	}
	delete_transient( 'nexxus_v_' . md5( $token ) );
	$when = wp_date( 'd/m/Y H:i' );

	if ( 'gate' === $a['kind'] ) {
		$body = '✔ Correo verificado: el solicitante confirmó su dirección el ' . $when . ".\n\n" . $a['body'];
		wp_mail( $a['recipient'], '✔ ' . $a['subject'], $body, $a['headers'] );
	} else {
		$body  = '✔ ' . $a['name'] . ' ha confirmado su correo (' . $a['email'] . ') el ' . $when . ".\n\n";
		$body .= 'Consulta recibida el ' . wp_date( 'd/m/Y H:i', $a['created'] ) . ': «' . $a['subject'] . "».\n";
		wp_mail( $a['recipient'], '✔ Correo verificado · ' . $a['name'], $body, array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $a['name'] . ' <' . $a['email'] . '>' ) );
	}

	if ( ! empty( $a['log_id'] ) && get_post( $a['log_id'] ) ) {
		$log = get_post( $a['log_id'] );
		wp_update_post(
			array(
				'ID'           => $log->ID,
				'post_title'   => '✔ ' . $log->post_title,
				'post_content' => '✔ Correo verificado el ' . $when . ".\n\n" . $log->post_content,
			)
		);
		update_post_meta( $log->ID, '_nexxus_s_verificado', $when );
	}

	$args = array( 'nx_verificado' => $a['kind'] );
	if ( ! empty( $a['back'] ) ) {
		$args['nx_volver'] = rawurlencode( $a['back'] );
	}
	wp_safe_redirect( add_query_arg( $args, $back ) );
	exit;
}
add_action( 'admin_post_nopriv_nexxus_verify', 'nexxus_handle_verify' );
add_action( 'admin_post_nexxus_verify', 'nexxus_handle_verify' );

/**
 * Página de verificación: pide un clic en un botón (así los antivirus de correo que abren enlaces no confirman por error).
 */
function nexxus_verify_page() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$asking = isset( $_GET['nx_verificar'] );
	$done   = isset( $_GET['nx_verificado'] ) ? sanitize_key( wp_unslash( $_GET['nx_verificado'] ) ) : '';
	if ( ! $asking && '' === $done ) {
		return;
	}
	$back = isset( $_GET['nx_volver'] ) ? esc_url_raw( wp_unslash( $_GET['nx_volver'] ) ) : '';
	// phpcs:enable
	if ( $back && wp_parse_url( $back, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		$back = '';
	}

	if ( $asking ) {
		list( $token, $a ) = nexxus_verify_get( sanitize_text_field( wp_unslash( $_GET['nx_verificar'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( $a ) {
			$title = 'Confirme su correo';
			$text  = 'Pulse el botón para confirmar que ' . $a['email'] . ' es su dirección' . ( 'gate' === $a['kind'] ? ' y tramitaremos su solicitud de ' . $a['label'] . '.' : '.' );
		} else {
			$title = 'Este enlace ya no es válido';
			$text  = 'Ha caducado o ya se ha utilizado. Si necesita ayuda, llámenos o escríbanos.';
		}
	} elseif ( 'gate' === $done ) {
		$title = 'Correo confirmado';
		$text  = 'Gracias. Hemos trasladado su solicitud. Validaremos sus datos y le responderemos por correo en breve.';
	} elseif ( 'ack' === $done ) {
		$title = 'Correo confirmado';
		$text  = 'Gracias. Hemos recibido su confirmación y le responderemos personalmente en breve.';
	} else {
		$title = 'Este enlace ya no es válido';
		$text  = 'Ha caducado o ya se ha utilizado. Si necesita ayuda, llámenos o escríbanos.';
		$a     = false;
	}

	status_header( 200 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow', true );
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
	add_filter(
		'pre_get_document_title',
		function () use ( $title ) {
			return $title . ' · NEXXUS Advisor';
		}
	);
	get_header();
	?>
	<section class="section verify">
		<div class="wrap verify__in">
			<p class="kicker">Verificación</p>
			<h1 class="display"><?php echo esc_html( $title ); ?></h1>
			<p class="lead"><?php echo esc_html( $text ); ?></p>
			<?php if ( $asking && ! empty( $a ) ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="nexxus_verify">
					<input type="hidden" name="t" value="<?php echo esc_attr( $token ); ?>">
					<button class="btn" type="submit">Confirmar mi correo</button>
				</form>
			<?php else : ?>
				<p class="verify__links">
					<?php if ( $back ) : ?>
						<a class="btn" href="<?php echo esc_url( $back ); ?>">Volver a la ficha</a>
					<?php endif; ?>
					<a class="hx-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir a la portada</a>
				</p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	get_footer();
	exit;
}
add_action( 'template_redirect', 'nexxus_verify_page', 1 );
