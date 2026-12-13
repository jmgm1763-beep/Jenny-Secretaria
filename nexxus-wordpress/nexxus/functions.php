<?php
/**
 * NEXXUS — funciones del tema.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEXXUS_VERSION', '1.18.0' );

require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/illustrations.php';
require get_template_directory() . '/inc/icons.php';
require get_template_directory() . '/inc/projects.php';
require get_template_directory() . '/inc/contact-form.php';
require get_template_directory() . '/inc/properties.php';
require get_template_directory() . '/inc/properties-import.php';
require get_template_directory() . '/inc/opportunities.php';
require get_template_directory() . '/inc/featured.php';
require get_template_directory() . '/inc/sync.php';
require get_template_directory() . '/inc/articles.php';
require get_template_directory() . '/inc/articles-seed.php';
require get_template_directory() . '/inc/services.php';
require get_template_directory() . '/inc/services-seed.php';
require get_template_directory() . '/inc/upgrade.php';
require get_template_directory() . '/inc/guard.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/reviews.php';
require get_template_directory() . '/inc/quick-contact.php';
if ( file_exists( get_template_directory() . '/inc/opportunities-seed.php' ) ) {
	require get_template_directory() . '/inc/opportunities-seed.php';
}

/**
 * Dominios antiguos: redirige cualquier dirección de nexxusadvirsor.com
 * (con errata) a la misma página en el dominio principal.
 */
function nexxus_legacy_domain_redirect() {
	if ( defined( 'WP_CLI' ) || wp_doing_cron() || empty( $_SERVER['HTTP_HOST'] ) ) {
		return;
	}
	$host   = strtolower( preg_replace( '/:\d+$/', '', sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) );
	$legacy = array( 'nexxusadvirsor.com', 'www.nexxusadvirsor.com' );
	if ( ! in_array( $host, $legacy, true ) ) {
		return;
	}
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$home = untrailingslashit( home_url() );
	if ( false !== strpos( $home, 'nexxusadvirsor.com' ) ) {
		return; // Evita bucles si el sitio aún usa el dominio antiguo.
	}
	wp_redirect( $home . '/' . ltrim( $path, '/' ), 301, 'NEXXUS' ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
	exit;
}
add_action( 'init', 'nexxus_legacy_domain_redirect', 0 );

/**
 * Configuración básica del tema.
 */
function nexxus_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'nexxus-card', 960, 720, true );
	add_image_size( 'nexxus-wide', 1920, 820, true );
	add_image_size( 'nexxus-hero', 2400, 1600, false );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );

	register_nav_menus(
		array(
			'legal' => 'Menú legal (pie de página)',
		)
	);
}
add_action( 'after_setup_theme', 'nexxus_setup' );

/**
 * Estilos y scripts.
 */
function nexxus_assets() {
	// La versión va en el nombre del archivo: hay servidores (cachés como Varnish) que ignoran
	// el parámetro ?ver= y seguirían entregando la hoja de estilos antigua tras una actualización.
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	$css = '/assets/css/nexxus-' . NEXXUS_VERSION . '.css';
	$js  = '/assets/js/nexxus-' . NEXXUS_VERSION . '.js';

	wp_enqueue_style( 'nexxus', file_exists( $dir . $css ) ? $uri . $css : get_stylesheet_uri(), array(), NEXXUS_VERSION );
	wp_enqueue_script( 'nexxus', file_exists( $dir . $js ) ? $uri . $js : $uri . '/assets/js/main.js', array(), NEXXUS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'nexxus_assets' );

/**
 * Precarga de la tipografía corporativa (alojada en el propio tema, sin llamadas externas).
 */
function nexxus_head() {
	$dir = get_template_directory_uri();
	echo '<link rel="preload" href="' . esc_url( $dir . '/assets/fonts/montserrat-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<meta name="theme-color" content="#061D38">' . "\n";

	// Icono del sitio: se usa el isotipo salvo que se haya definido otro en Apariencia > Personalizar.
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( $dir . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	}

	// Metadatos básicos de la portada, solo si no hay un plugin de SEO que ya los gestione.
	if ( is_front_page() && ! nexxus_has_seo_plugin() ) {
		$desc = nexxus_opt( 'meta_description' );
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( home_url( '/' ) ) . '">' . "\n";
		echo '<meta property="og:locale" content="es_ES">' . "\n";
	}
}
add_action( 'wp_head', 'nexxus_head', 2 );

/**
 * Marca el documento como «con JavaScript» lo antes posible (evita parpadeos en las animaciones).
 */
function nexxus_js_flag() {
	echo "<script>document.documentElement.className+=' js';</script>\n";
}
add_action( 'wp_head', 'nexxus_js_flag', 0 );

/**
 * ¿Hay un plugin de SEO activo?
 */
function nexxus_has_seo_plugin() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return true;
	}
	// Cualquier otro plugin de SEO activo (por ejemplo BeyondSEO): se le deja el título y las etiquetas para buscadores.
	foreach ( (array) get_option( 'active_plugins', array() ) as $plugin ) {
		if ( false !== stripos( (string) $plugin, 'seo' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Título de la portada.
 */
function nexxus_document_title( $parts ) {
	if ( nexxus_has_seo_plugin() ) {
		return $parts;
	}
	if ( is_front_page() ) {
		$parts['title']   = 'NEXXUS Advisor';
		$parts['tagline'] = 'Consultoría inmobiliaria y construcción industrializada';
		unset( $parts['site'] );
	} elseif ( isset( $parts['site'] ) ) {
		// En el resto de páginas, la marca y no el título guardado en Ajustes > Generales.
		$parts['site'] = 'NEXXUS Advisor';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'nexxus_document_title' );

/**
 * Valores por defecto de las opciones editables.
 */
function nexxus_defaults() {
	return array(
		'contact_name'     => 'Josep M. González',
		'contact_role'     => 'Consultor Inmobiliario',
		'contact_phone'    => '+34 696 94 55 85',
		'contact_email'    => 'josep@tradinghabitat.com',
		'form_recipient'   => '',
		'hero_title'       => 'Un solo interlocutor desde el suelo hasta la entrega.',
		'hero_text'        => 'Unimos activo, financiación, sistema constructivo, montaje y comercialización bajo una misma dirección.',
		'club_title'       => 'Coinversión en operaciones seleccionadas.',
		'club_text'        => 'Un club deal es una fórmula de inversión en la que un grupo reducido de inversores une su capital para participar en una operación inmobiliaria concreta. Cada inversor conoce el activo, el plan y los plazos antes de decidir, y participa solo en las operaciones que le interesan.',
		'club_legal'       => 'La información de esta sección es de carácter general y no constituye una oferta pública de inversión, una recomendación ni asesoramiento financiero. El acceso a cada operación es privado, se realiza a solicitud del interesado y está sujeto a verificación previa. Toda inversión inmobiliaria conlleva riesgo, incluida la pérdida del capital.',
		'meta_description' => 'NEXXUS Advisor coordina a cinco empresas especialistas en activos terciarios e industriales y en construcción industrializada. Un único responsable desde el suelo hasta la entrega.',
	);
}

/**
 * Devuelve una opción del tema.
 */
function nexxus_opt( $key ) {
	$defaults = nexxus_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'nexxus_' . $key, $default );
	return '' === trim( (string) $value ) ? $default : $value;
}

/**
 * Teléfono en formato válido para enlaces tel:.
 */
function nexxus_tel_href( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * Opciones en Apariencia > Personalizar.
 */
function nexxus_customize( $wp_customize ) {
	$wp_customize->add_section(
		'nexxus_contacto',
		array(
			'title'       => 'NEXXUS · Contacto',
			'description' => 'Datos que se muestran en la cabecera, la sección de contacto y el pie.',
			'priority'    => 30,
		)
	);
	$wp_customize->add_section(
		'nexxus_portada',
		array(
			'title'    => 'NEXXUS · Portada',
			'priority' => 31,
		)
	);

	$fields = array(
		'contact_name'     => array( 'nexxus_contacto', 'Nombre de contacto', 'text', 'sanitize_text_field' ),
		'contact_role'     => array( 'nexxus_contacto', 'Cargo', 'text', 'sanitize_text_field' ),
		'contact_phone'    => array( 'nexxus_contacto', 'Teléfono', 'text', 'sanitize_text_field' ),
		'contact_email'    => array( 'nexxus_contacto', 'Correo visible en la web', 'email', 'sanitize_email' ),
		'form_recipient'   => array( 'nexxus_contacto', 'Correo que recibe el formulario (si se deja vacío, el correo visible)', 'email', 'sanitize_email' ),
		'hero_title'       => array( 'nexxus_portada', 'Titular principal', 'text', 'sanitize_text_field' ),
		'hero_text'        => array( 'nexxus_portada', 'Texto bajo el titular', 'textarea', 'sanitize_textarea_field' ),
		'meta_description' => array( 'nexxus_portada', 'Descripción para buscadores', 'textarea', 'sanitize_textarea_field' ),
	);

	// Fotografías opcionales: si se dejan vacías, se muestran los esquemas técnicos.
	$wp_customize->add_section(
		'nexxus_imagenes',
		array(
			'title'       => 'NEXXUS · Imágenes',
			'description' => 'Fotografías opcionales. Si deja un campo vacío, se muestra el esquema técnico original. Use fotos horizontales de 1600 px de ancho como mínimo. Las fotos de obras de los partners se añaden en el menú «Proyectos».',
			'priority'    => 32,
		)
	);
	foreach ( nexxus_image_slots() as $key => $label ) {
		$wp_customize->add_setting(
			'nexxus_' . $key,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'nexxus_' . $key,
				array(
					'section'   => 'nexxus_imagenes',
					'label'     => $label,
					'mime_type' => 'image',
				)
			)
		);
	}

	// Segundos que permanece cada imagen de portada.
	$wp_customize->add_setting(
		'nexxus_hero_interval',
		array(
			'default'           => 5,
			'sanitize_callback' => 'nexxus_sanitize_interval',
		)
	);
	$wp_customize->add_control(
		'nexxus_hero_interval',
		array(
			'section'     => 'nexxus_imagenes',
			'label'       => 'Portada · segundos por imagen',
			'description' => 'Entre 3 y 15. Recomendado: 5.',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 3,
				'max'  => 15,
				'step' => 1,
			),
			'priority'    => 4,
		)
	);

	// Vídeo de fondo de la portada (opcional).
	$wp_customize->add_setting(
		'nexxus_hero_video',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'nexxus_hero_video',
			array(
				'section'     => 'nexxus_imagenes',
				'label'       => 'Portada · vídeo de fondo (opcional)',
				'description' => 'MP4 sin sonido, de 10 a 20 segundos, 1920×1080 y menos de 8 MB. Si hay vídeo, sustituye a las imágenes de portada; la imagen 1 se usa mientras carga.',
				'mime_type'   => 'video',
				'priority'    => 5,
			)
		)
	);

	// Club Deal Inmobiliario.
	$wp_customize->add_section(
		'nexxus_club',
		array(
			'title'       => 'NEXXUS · Club Deal',
			'description' => 'Sección de coinversión. Revise los textos con su asesor legal antes de publicarlos.',
			'priority'    => 34,
		)
	);
	$wp_customize->add_setting(
		'nexxus_club_show',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'nexxus_club_show',
		array(
			'section' => 'nexxus_club',
			'label'   => 'Mostrar la sección Club Deal',
			'type'    => 'checkbox',
		)
	);
	$nexxus_club_fields = array(
		'club_title'     => array( 'Titular', 'text', 'sanitize_text_field' ),
		'club_text'      => array( 'Explicación breve', 'textarea', 'sanitize_textarea_field' ),
		'club_legal'     => array( 'Aviso legal de la sección', 'textarea', 'sanitize_textarea_field' ),
		'club_recipient' => array( 'Correo que recibe las solicitudes (si se deja vacío, el del formulario de contacto)', 'email', 'sanitize_email' ),
	);
	$nexxus_club_defaults = nexxus_defaults();
	foreach ( $nexxus_club_fields as $key => $f ) {
		$wp_customize->add_setting(
			'nexxus_' . $key,
			array(
				'default'           => isset( $nexxus_club_defaults[ $key ] ) ? $nexxus_club_defaults[ $key ] : '',
				'sanitize_callback' => $f[2],
			)
		);
		$wp_customize->add_control(
			'nexxus_' . $key,
			array(
				'section' => 'nexxus_club',
				'label'   => $f[0],
				'type'    => $f[1],
			)
		);
	}

	// NEXXUS Properties.
	$wp_customize->add_section(
		'nexxus_props',
		array(
			'title'       => 'NEXXUS · Properties',
			'description' => 'Catálogo de activos fuera de mercado (/properties/). Los activos se gestionan en el menú Properties del escritorio.',
			'priority'    => 35,
		)
	);
	$nexxus_props_fields = array(
		'props_title'     => array( 'Titular del catálogo', 'text', 'sanitize_text_field', 'Activos fuera de mercado.' ),
		'props_text'      => array( 'Introducción', 'textarea', 'sanitize_textarea_field', 'Una selección de suelos, naves y edificios que no están en los portales. Cada ficha muestra lo esencial, sin precio ni propietario. El dossier completo se envía a inversores validados, tras firmar un acuerdo de confidencialidad.' ),
		'props_nda_url'   => array( 'Enlace al acuerdo de confidencialidad (PDF subido a Medios)', 'url', 'esc_url_raw', '' ),
		'props_recipient' => array( 'Correo que recibe las solicitudes de dossier (si se deja vacío, el del formulario de contacto)', 'email', 'sanitize_email', '' ),
		'props_sell_url'  => array( 'Enlace a la página «Vender o alquilar mi activo» (si se deja vacío, /vender-alquilar-activo/ si está publicada)', 'url', 'esc_url_raw', '' ),
	);
	foreach ( $nexxus_props_fields as $key => $f ) {
		$wp_customize->add_setting(
			'nexxus_' . $key,
			array(
				'default'           => $f[3],
				'sanitize_callback' => $f[2],
			)
		);
		$wp_customize->add_control(
			'nexxus_' . $key,
			array(
				'section' => 'nexxus_props',
				'label'   => $f[0],
				'type'    => $f[1],
			)
		);
	}

	// Webs de los especialistas y dossieres descargables por línea de negocio.
	$wp_customize->add_section(
		'nexxus_lineas',
		array(
			'title'       => 'NEXXUS · Especialistas: logos, webs y dossieres',
			'description' => 'Web de cada especialista y dossier en PDF de cada línea de negocio. Lo que quede vacío no se muestra.',
			'priority'    => 33,
		)
	);
	foreach ( nexxus_partners() as $partner ) {
		$wp_customize->add_setting(
			'nexxus_url_' . $partner['id'],
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'nexxus_url_' . $partner['id'],
			array(
				'section'     => 'nexxus_lineas',
				'label'       => 'Web de ' . $partner['name'],
				'type'        => 'url',
				'input_attrs' => array( 'placeholder' => 'https://' ),
			)
		);
		$wp_customize->add_setting(
			'nexxus_logo_' . $partner['id'],
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'nexxus_logo_' . $partner['id'],
				array(
					'section'     => 'nexxus_lineas',
					'label'       => 'Logotipo de ' . $partner['name'],
					'description' => 'PNG con fondo transparente o SVG. Sustituye al nombre en el apartado Ecosistema.',
					'mime_type'   => 'image',
				)
			)
		);
	}
	foreach ( array( 'a', 'b', 'c', 'd' ) as $letter ) {
		$wp_customize->add_setting(
			'nexxus_dossier_' . $letter,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'nexxus_dossier_' . $letter,
				array(
					'section'   => 'nexxus_lineas',
					'label'     => 'Dossier de la línea ' . strtoupper( $letter ) . ' (PDF)',
					'mime_type' => 'application/pdf',
				)
			)
		);
	}

	$wp_customize->add_setting(
		'nexxus_promo_show',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'nexxus_promo_show',
		array(
			'section'     => 'nexxus_lineas',
			'label'       => 'Mostrar destacado flotante en portada',
			'description' => 'Tarjeta discreta con los activos u oportunidades marcados como «Destacar en portada».',
			'type'        => 'checkbox',
		)
	);

	// v1.13 · Contacto rápido, reseñas de Google y SEO.
	$wp_customize->add_section(
		'nexxus_visibilidad',
		array(
			'title'       => 'NEXXUS · Contacto rápido, reseñas y SEO',
			'description' => 'Botones flotantes de llamada y WhatsApp, reseñas de Google y datos para buscadores y asistentes de IA.',
			'priority'    => 34,
		)
	);
	$nexxus_vis = array(
		'fab_show'      => array( true, 'wp_validate_boolean', 'checkbox', 'Mostrar botones flotantes de llamada y WhatsApp', 'Acompañan al visitante en todas las páginas, abajo a la izquierda.' ),
		'whatsapp'      => array( '', 'sanitize_text_field', 'text', 'Número de WhatsApp', 'Con prefijo de país, p. ej. 34696945585. Vacío: se usa el teléfono de contacto.' ),
		'whatsapp_msg'  => array( '', 'sanitize_text_field', 'text', 'Mensaje inicial de WhatsApp', 'Vacío: «Hola, les escribo desde la web de NEXXUS Advisor…».' ),
		'reviews_show'  => array( true, 'wp_validate_boolean', 'checkbox', 'Mostrar reseñas de Google en portada', 'Solo aparecen si se configuran los dos campos siguientes y Google devuelve valoraciones.' ),
		'gplace_id'     => array( '', 'sanitize_text_field', 'text', 'Google · Place ID del Perfil de Empresa', 'Empieza por «ChIJ…». Se obtiene en el buscador de Place ID de Google Maps Platform.' ),
		'gplaces_key'   => array( '', 'sanitize_text_field', 'password', 'Google · Clave de la API de Places', 'Restrinja la clave a «Places API (New)». Se usa solo desde el servidor y nunca se muestra al visitante.' ),
		'same_as'       => array( '', 'sanitize_textarea_field', 'textarea', 'Perfiles externos de la empresa', 'Una dirección por línea: LinkedIn, Perfil de Empresa de Google, etc. Ayuda a buscadores e IA a identificar la marca.' ),
		'author_same_as' => array( '', 'sanitize_textarea_field', 'textarea', 'Perfiles personales del autor', 'Una dirección por línea: su perfil de LinkedIn y otros perfiles profesionales. Refuerza la autoría ante Google y la IA.' ),
		'author_bio'    => array( '', 'sanitize_textarea_field', 'textarea', 'Sobre el autor (artículos)', 'Texto breve que aparece al pie de cada artículo. Vacío: texto por defecto.' ),
		'verify_gate'   => array( true, 'wp_validate_boolean', 'checkbox', 'Confirmar el correo antes de entregar dossiers y oportunidades', 'El interesado recibe un correo con un botón; la solicitud le llega cuando lo pulsa. Desactívelo solo si los correos de confirmación no llegan.' ),
		'og_fallback'   => array( true, 'wp_validate_boolean', 'checkbox', 'Imagen corporativa al compartir en redes', 'Añade la imagen de NEXXUS (o la imagen principal de cada ficha) cuando se comparte un enlace.' ),
	);
	foreach ( $nexxus_vis as $key => $f ) {
		$wp_customize->add_setting(
			'nexxus_' . $key,
			array(
				'default'           => $f[0],
				'sanitize_callback' => $f[1],
			)
		);
		$wp_customize->add_control(
			'nexxus_' . $key,
			array(
				'section'     => 'nexxus_visibilidad',
				'label'       => $f[3],
				'description' => $f[4],
				'type'        => $f[2],
			)
		);
	}

	$defaults = nexxus_defaults();
	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting(
			'nexxus_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $f[3],
			)
		);
		$wp_customize->add_control(
			'nexxus_' . $key,
			array(
				'section' => $f[0],
				'label'   => $f[1],
				'type'    => $f[2],
			)
		);
	}
}
add_action( 'customize_register', 'nexxus_customize' );

/**
 * Versión 1.14: unifica nombre, cargo y subtítulo con la firma profesional (una sola vez).
 * Solo cambia los valores exactos que se detectaron en la revisión; cualquier otro texto se respeta.
 */
function nexxus_upgrade_114() {
	if ( get_option( 'nexxus_upgrade_114' ) ) {
		return;
	}
	if ( 'Josep M Gonzalez' === trim( (string) get_theme_mod( 'nexxus_contact_name', '' ) ) ) {
		set_theme_mod( 'nexxus_contact_name', 'Josep M. González' );
	}
	if ( 'BDM' === trim( (string) get_theme_mod( 'nexxus_contact_role', '' ) ) ) {
		set_theme_mod( 'nexxus_contact_role', 'Consultor Inmobiliario' );
	}
	$hero = (string) get_theme_mod( 'nexxus_hero_text', '' );
	if ( false !== strpos( $hero, 'sistema constructivo, y comercialización' ) ) {
		set_theme_mod( 'nexxus_hero_text', str_replace( 'sistema constructivo, y comercialización', 'sistema constructivo y comercialización', $hero ) );
	}
	update_option( 'nexxus_upgrade_114', 1 );
}
add_action( 'init', 'nexxus_upgrade_114' );

/**
 * Al activar el tema: crea, como borradores, las páginas legales pendientes de revisión.
 * No se publican solas: el titular debe revisarlas antes.
 */
function nexxus_on_activation() {
	$pages = array(
		'aviso-legal'            => array( 'Aviso legal', nexxus_legal_notice_draft() ),
		'politica-de-privacidad' => array( 'Política de privacidad', nexxus_privacy_draft() ),
	);
	foreach ( $pages as $slug => $page ) {
		$existing = get_posts(
			array(
				'name'        => $slug,
				'post_type'   => 'page',
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'numberposts' => 1,
			)
		);
		if ( $existing ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_name'    => $slug,
				'post_title'   => $page[0],
				'post_content' => $page[1],
			)
		);
	}
}
add_action( 'after_switch_theme', 'nexxus_on_activation' );

/**
 * Enlaces legales del pie: menú «legal» si existe; si no, las páginas legales ya publicadas.
 */
function nexxus_legal_links() {
	// Solo los textos legales, una vez cada uno y con su nombre en castellano,
	// aunque el menú «legal» o las páginas publicadas incluyan formularios u otras páginas.
	$candidates = array();
	if ( has_nav_menu( 'legal' ) ) {
		$locations = get_nav_menu_locations();
		foreach ( (array) wp_get_nav_menu_items( $locations['legal'] ) as $item ) {
			$candidates[] = array( $item->title, $item->url, $item->object_id );
		}
	}
	$pages = get_pages( array( 'post_status' => 'publish' ) );
	foreach ( $pages as $page ) {
		$candidates[] = array( $page->post_title, get_permalink( $page ), $page->ID );
	}
	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$types      = array(
		'aviso'      => array( 'Aviso legal', '/aviso legal|legal notice/i' ),
		'privacidad' => array( 'Política de privacidad', '/privacidad|privacy/i' ),
		'cookies'    => array( 'Política de cookies', '/cookie/i' ),
	);
	$found = array();
	foreach ( $types as $type => $t ) {
		$best = null;
		foreach ( $candidates as $c ) {
			if ( ! preg_match( $t[1], $c[0] ) ) {
				continue;
			}
			// Se prefiere el título en castellano y, para la privacidad, la página «politica-de-privacidad».
			$score = preg_match( '/[áéíóúñ]|aviso|pol[ií]tica/i', $c[0] ) ? 2 : 0;
			if ( 'privacidad' === $type && false !== strpos( $c[1], 'politica-de-privacidad' ) ) {
				$score += 3;
			}
			if ( 'privacidad' === $type && $privacy_id && (int) $c[2] === $privacy_id ) {
				++$score;
			}
			if ( null === $best || $score > $best[0] ) {
				$best = array( $score, $c[1] );
			}
		}
		if ( $best ) {
			$found[ $type ] = '<li><a href="' . esc_url( $best[1] ) . '">' . esc_html( $t[0] ) . '</a></li>';
		}
	}
	if ( $found ) {
		echo '<ul class="legal-links">' . implode( '', $found ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * URL de la política de privacidad publicada (o cadena vacía).
 */
function nexxus_privacy_url() {
	$page = get_page_by_path( 'politica-de-privacidad' );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	$wp_privacy = get_privacy_policy_url();
	return $wp_privacy ? $wp_privacy : '';
}

/**
 * Enlace a una sección de la portada desde cualquier página.
 */
function nexxus_anchor( $id ) {
	return ( is_front_page() ? '' : home_url( '/' ) ) . '#' . $id;
}

/**
 * Huecos de fotografía editables en Apariencia > Personalizar > NEXXUS · Imágenes.
 */
function nexxus_image_slots() {
	return array(
		'img_hero'    => 'Portada · fondo a pantalla completa (imagen 1)',
		'img_hero_2'  => 'Portada · imagen 2 (opcional; las imágenes se alternan)',
		'img_hero_3'  => 'Portada · imagen 3 (opcional)',
		'img_hero_4'  => 'Portada · imagen 4 (opcional)',
		'img_hero_5'  => 'Portada · imagen 5 (opcional)',
		'img_hero_6'  => 'Portada · imagen 6 (opcional)',
		'img_quienes' => 'Quiénes somos (franja panorámica)',
		'img_linea_a' => 'Línea A · Activos terciarios e industriales',
		'img_linea_b' => 'Línea B · Edificación residencial en altura',
		'img_linea_c' => 'Línea C · Vivienda pública y municipios',
		'img_linea_d' => 'Línea D · Naves industriales llave en mano',
		'img_contact' => 'Contacto (fondo de la sección)',
		'img_retrato' => 'Retrato profesional del consultor (contacto y artículos · vertical o cuadrado, 800 px como mínimo)',
	);
}

/**
 * Devuelve la etiqueta de imagen de un hueco, o cadena vacía si no hay foto elegida.
 */
function nexxus_img( $key, $size = 'nexxus-card', $attrs = array() ) {
	$id = absint( get_theme_mod( 'nexxus_' . $key, 0 ) );
	if ( ! $id ) {
		return '';
	}
	$attrs = wp_parse_args( $attrs, array( 'loading' => 'lazy' ) );
	return wp_get_attachment_image( $id, $size, false, $attrs );
}

/**
 * Web de un especialista (o cadena vacía).
 */
function nexxus_partner_url( $partner_id ) {
	return esc_url( get_theme_mod( 'nexxus_url_' . $partner_id, '' ) );
}

/**
 * Dirección del dossier en PDF de una línea (o cadena vacía).
 */
function nexxus_dossier_url( $letter ) {
	$id = absint( get_theme_mod( 'nexxus_dossier_' . strtolower( $letter ), 0 ) );
	if ( ! $id ) {
		return '';
	}
	$url = wp_get_attachment_url( $id );
	return $url ? $url : '';
}

/**
 * Imágenes de fondo de la portada (de una a tres). Vacío si no se ha elegido ninguna.
 */
function nexxus_hero_slides() {
	$slides = array();
	foreach ( array( 'img_hero', 'img_hero_2', 'img_hero_3', 'img_hero_4', 'img_hero_5', 'img_hero_6' ) as $key ) {
		$id = absint( get_theme_mod( 'nexxus_' . $key, 0 ) );
		if ( ! $id ) {
			continue;
		}
		$img = wp_get_attachment_image(
			$id,
			'nexxus-hero',
			false,
			array(
				'alt'           => '',
				'loading'       => $slides ? 'lazy' : 'eager',
				'fetchpriority' => $slides ? 'auto' : 'high',
				'sizes'         => '100vw',
			)
		);
		if ( $img ) {
			$slides[] = $img;
		}
	}
	return $slides;
}

/**
 * Fotografía de un hueco, ampliable a pantalla completa.
 */
function nexxus_photo( $key, $size, $class, $caption = '' ) {
	$id = absint( get_theme_mod( 'nexxus_' . $key, 0 ) );
	if ( ! $id ) {
		return '';
	}
	// Franjas panorámicas: una imagen pequeña (menos de 1.200 px de ancho) se vería pixelada; no se muestra.
	if ( false !== strpos( $class, 'band' ) ) {
		$meta = wp_get_attachment_metadata( $id );
		if ( ! empty( $meta['width'] ) && (int) $meta['width'] < 1200 ) {
			return '';
		}
	}
	$attr = array( 'loading' => 'lazy' );
	if ( $caption && ! trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
		$attr['alt'] = $caption;
	}
	$img  = wp_get_attachment_image( $id, $size, false, $attr );
	$full = wp_get_attachment_image_url( $id, 'full' );
	if ( ! $img || ! $full ) {
		return '';
	}
	return '<figure class="photo ' . esc_attr( $class ) . '"><a class="zoom" href="' . esc_url( $full ) . '" data-caption="' . esc_attr( $caption ) . '" aria-label="Ampliar imagen">' . $img . '</a></figure>';
}

/**
 * Logotipo de un especialista si se ha subido; si no, su nombre.
 */
function nexxus_partner_mark( $partner, $class = 'plogo' ) {
	$id = absint( get_theme_mod( 'nexxus_logo_' . $partner['id'], 0 ) );
	if ( $id ) {
		$img = wp_get_attachment_image(
			$id,
			'medium',
			false,
			array(
				'class'   => $class,
				'alt'     => $partner['name'],
				'loading' => 'lazy',
			)
		);
		if ( $img ) {
			return $img;
		}
	}
	return esc_html( $partner['name'] );
}

/**
 * Vídeo de fondo de la portada: array con 'url' y 'type', o array vacío.
 */
/**
 * Retrato del consultor (si se ha subido en Personalizar > NEXXUS · Imágenes).
 */
function nexxus_portrait( $class = 'portrait', $size = 'medium' ) {
	$id = absint( get_theme_mod( 'nexxus_img_retrato', 0 ) );
	if ( ! $id ) {
		return '';
	}
	return wp_get_attachment_image( $id, $size, false, array( 'class' => $class, 'loading' => 'lazy', 'alt' => nexxus_opt( 'contact_name' ) . ', ' . nexxus_opt( 'contact_role' ) ) );
}

/**
 * Páginas de solicitud (formularios específicos) que se muestran en la sección de contacto.
 * Solo aparecen las que están publicadas.
 */
function nexxus_request_pages() {
	$list = array(
		'solicitud-estudio-proyecto' => array( 'Estudio de proyecto', 'Viviendas, edificio o equipamiento con sistema industrializado.' ),
		'solicitud-estudio-nave'     => array( 'Estudio de nave', 'Nave industrial, logística o agroindustrial llave en mano.' ),
		'estudio-municipal'          => array( 'Vivienda o equipamiento municipal', 'Para ayuntamientos y entidades públicas.' ),
		'busco-activo'               => array( 'Busco un activo', 'Suelo, nave o edificio para invertir o para su actividad.' ),
		'vender-alquilar-activo'     => array( 'Vender o alquilar mi activo', 'Comercialización discreta, sin publicar en portales.' ),
	);
	$out = array();
	if ( function_exists( 'nexxus_template_page' ) && nexxus_template_page( 'template-valoracion.php' ) ) {
		$out[] = array(
			'url'   => nexxus_valuation_url(),
			'title' => 'Valorar o vender mi activo',
			'text'  => 'Valoración orientativa gratuita y confidencial.',
		);
	}
	foreach ( $list as $slug => $d ) {
		if ( 'vender-alquilar-activo' === $slug && $out ) {
			continue; // La página de valoración ya cubre la venta y el alquiler.
		}
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$out[] = array(
				'url'   => get_permalink( $page ),
				'title' => $d[0],
				'text'  => $d[1],
			);
		}
	}
	return $out;
}

function nexxus_hero_video() {
	$id = absint( get_theme_mod( 'nexxus_hero_video', 0 ) );
	if ( ! $id ) {
		return array();
	}
	$url  = wp_get_attachment_url( $id );
	$type = get_post_mime_type( $id );
	if ( ! $url || 0 !== strpos( (string) $type, 'video/' ) ) {
		return array();
	}
	return array(
		'url'  => $url,
		'type' => $type,
	);
}

/**
 * Segundos por imagen de portada, entre 3 y 15.
 */
function nexxus_sanitize_interval( $value ) {
	return max( 3, min( 15, absint( $value ) ) );
}

/**
 * Milisegundos entre imágenes de portada.
 */
function nexxus_hero_interval_ms() {
	return nexxus_sanitize_interval( get_theme_mod( 'nexxus_hero_interval', 5 ) ) * 1000;
}

/**
 * Titular con contraste tipográfico: primera parte en Light y el resto en ExtraBold.
 * Se puede marcar el corte con «|» en el texto; si no, se corta antes de «desde» o «en».
 */
function nexxus_display_title( $text ) {
	$text = trim( (string) $text );
	if ( false !== strpos( $text, '|' ) ) {
		list( $a, $b ) = array_map( 'trim', explode( '|', $text, 2 ) );
	} elseif ( preg_match( '/^(.+?)\s+((?:desde|en)\s.+)$/u', $text, $m ) ) {
		$a = $m[1];
		$b = $m[2];
	} else {
		$words = preg_split( '/\s+/', $text );
		$half  = (int) ceil( count( $words ) / 2 );
		$a     = implode( ' ', array_slice( $words, 0, $half ) );
		$b     = implode( ' ', array_slice( $words, $half ) );
	}
	return esc_html( $a ) . ( '' !== $b ? ' <b>' . esc_html( $b ) . '</b>' : '' );
}

/**
 * Frase breve de cada línea de negocio para las tarjetas de portada.
 */
function nexxus_line_short( $letter ) {
	$map = array(
		'A' => 'Compra, venta, alquiler y puesta en valor de naves, suelo y parques de medianas.',
		'B' => 'Vivienda plurifamiliar, build to rent, residencias y hoteles de hasta 15 plantas en steel frame.',
		'C' => 'Vivienda asequible y equipamientos, con gestión de ayudas del Plan Estatal de Vivienda.',
		'D' => 'Industriales, logísticas y agroindustriales, de la parcela a la entrega de llaves.',
	);
	$letter = strtoupper( (string) $letter );
	return isset( $map[ $letter ] ) ? $map[ $letter ] : '';
}

/**
 * Enlaces antiguos de la portada que ahora están en páginas propias (#club-deal, #preguntas-frecuentes…).
 */
function nexxus_old_anchors_script() {
	if ( ! is_front_page() ) {
		return;
	}
	$map = array(
		'club-deal'            => nexxus_opportunities_url(),
		'oportunidades-abiertas' => nexxus_opportunities_url(),
		'preguntas-frecuentes' => nexxus_faq_url(),
		'ventajas'             => nexxus_ecosystem_url(),
		'como-trabajamos'      => nexxus_ecosystem_url(),
	);
	echo '<script>(function(m){var h=location.hash.slice(1);if(h&&m[h]){location.replace(m[h]);}})(' . wp_json_encode( $map ) . ");</script>\n";
}
add_action( 'wp_head', 'nexxus_old_anchors_script', 1 );
