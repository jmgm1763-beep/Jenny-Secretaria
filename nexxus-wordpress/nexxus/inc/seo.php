<?php
/**
 * Visibilidad en buscadores y asistentes de IA.
 *
 * - Datos estructurados de la empresa y de su responsable (schema.org).
 * - Preguntas frecuentes con FAQPage.
 * - /llms.txt: resumen del sitio para asistentes de IA.
 * - robots.txt: dirección del mapa del sitio.
 * - Imagen para compartir en redes (og:image) cuando no la aporta otro plugin.
 *
 * Todo convive con el plugin de SEO instalado: este usa identificadores propios (@id) para no duplicar.
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Imagen corporativa para compartir (1200 × 630).
 */
function nexxus_og_default_image() {
	return get_template_directory_uri() . '/assets/img/og-nexxus.jpg';
}

/**
 * Perfiles externos de la empresa (LinkedIn, Google, etc.), uno por línea en Personalizar.
 */
function nexxus_same_as() {
	$raw  = (string) get_theme_mod( 'nexxus_same_as', '' );
	$urls = array();
	foreach ( preg_split( '/\s+/', $raw ) as $u ) {
		$u = esc_url_raw( trim( $u ) );
		if ( $u ) {
			$urls[] = $u;
		}
	}
	return $urls;
}

/**
 * Preguntas frecuentes (portada y datos estructurados).
 */
function nexxus_faqs() {
	return array(
		array( '¿Qué es NEXXUS Advisor?', 'Es una consultora inmobiliaria que coordina a cinco empresas especialistas en activos terciarios e industriales y en construcción industrializada. El cliente trata con un único responsable desde la búsqueda del suelo hasta la entrega y la comercialización del activo terminado.' ),
		array( '¿En qué zonas trabajan?', 'Trabajamos en toda España. Contamos con red comercial a nivel nacional y con equipos de montaje formados y acreditados que crecen con la demanda.' ),
		array( '¿Qué ventajas tiene la construcción industrializada?', 'Una parte importante de la obra se fabrica en taller. Eso permite plazos de ejecución hasta un 50 % menores, un precio cerrado desde fábrica, más control de calidad y menos coste financiero, porque el capital está inmovilizado menos tiempo.' ),
		array( '¿Hasta qué altura se puede construir con un sistema industrializado?', 'Con el sistema LGSF de REMAGIN, que cuenta con DAU 26/163 del ITeC, se pueden construir edificios residenciales de hasta 15 plantas: vivienda plurifamiliar, build to rent, residencias, hoteles y equipamientos.' ),
		array( '¿Pueden ayudar a un ayuntamiento a promover vivienda pública?', 'Sí. Junto a DS Consultores identificamos las ayudas aplicables, como las del Plan Estatal de Vivienda 2026-2030, tramitamos la solicitud y su justificación, y aportamos el sistema industrializado y el equipo técnico para ejecutar el proyecto.' ),
		array( '¿Construyen naves industriales llave en mano?', 'Sí. Diseñamos y construimos naves industriales, logísticas y agroindustriales con NAVEXX, especialista del ecosistema en naves de estructura metálica industrializada. Coordinamos el suelo, el proyecto y la construcción con un solo interlocutor.' ),
		array( '¿Qué es el Club Deal de NEXXUS?', 'Es una fórmula de coinversión en la que un grupo reducido de inversores participa en una operación inmobiliaria concreta. Cada inversor conoce el activo, el plan y los plazos antes de decidir. No es una oferta pública de inversión: el acceso es privado y está sujeto a verificación previa.' ),
		array( '¿Cómo puedo contactar con NEXXUS Advisor?', 'Por teléfono o WhatsApp en el +34 696 94 55 85, o con el formulario de contacto de esta web. Le atiende directamente Josep M. González, consultor inmobiliario.' ),
	);
}

/**
 * Grafo de datos estructurados: empresa, persona, web y preguntas frecuentes.
 */
function nexxus_schema_graph() {
	if ( ! is_front_page() ) {
		return;
	}
	$home  = trailingslashit( home_url() );
	$phone = nexxus_opt( 'contact_phone' );
	$tel   = preg_replace( '/[^0-9+]/', '', $phone );

	$services = array();
	foreach ( nexxus_lines() as $line ) {
		$services[] = array(
			'@type'       => 'Offer',
			'itemOffered' => array(
				'@type'      => 'Service',
				'name'       => $line['title'],
				'areaServed' => array( '@type' => 'Country', 'name' => 'España' ),
			),
		);
	}

	$org = array(
		'@type'              => array( 'Organization', 'ProfessionalService' ),
		'@id'                => $home . '#organization',
		'name'               => 'NEXXUS Advisor',
		'url'                => $home,
		'logo'               => get_template_directory_uri() . '/assets/img/og-nexxus.jpg',
		'image'              => nexxus_og_default_image(),
		'description'        => nexxus_opt( 'meta_description' ),
		'slogan'             => 'Un solo interlocutor desde el suelo hasta la entrega.',
		'telephone'          => $tel,
		'address'            => array(
			'@type'          => 'PostalAddress',
			'addressCountry' => 'ES',
		),
		'areaServed'         => array( '@type' => 'Country', 'name' => 'España' ),
		'founder'            => array( '@id' => $home . '#josep-m-gonzalez' ),
		'knowsAbout'         => array( 'Consultoría inmobiliaria', 'Activos terciarios e industriales', 'Naves industriales y logísticas', 'Construcción industrializada', 'Steel frame (LGSF)', 'Vivienda asequible y protegida', 'Plan Estatal de Vivienda', 'Club deal inmobiliario' ),
		'contactPoint'       => array(
			'@type'             => 'ContactPoint',
			'telephone'         => $tel,
			'contactType'       => 'customer service',
			'areaServed'        => 'ES',
			'availableLanguage' => array( 'es', 'ca' ),
		),
		'hasOfferCatalog'    => array(
			'@type'           => 'OfferCatalog',
			'name'            => 'Líneas de negocio',
			'itemListElement' => $services,
		),
	);
	$same = nexxus_same_as();
	if ( $same ) {
		$org['sameAs'] = $same;
	}

	$person = array(
		'@type'       => 'Person',
		'@id'         => $home . '#josep-m-gonzalez',
		'name'        => nexxus_opt( 'contact_name' ),
		'jobTitle'    => nexxus_opt( 'contact_role' ),
		'telephone'   => $tel,
		'worksFor'    => array( '@id' => $home . '#organization' ),
		'description' => function_exists( 'nexxus_author_bio' ) ? nexxus_author_bio() : '',
		'url'         => nexxus_author_url(),
	);
	$person_same = nexxus_author_same_as();
	if ( $person_same ) {
		$person['sameAs'] = $person_same;
	}
	$face = absint( get_theme_mod( 'nexxus_img_retrato', 0 ) );
	if ( $face ) {
		$person['image'] = wp_get_attachment_image_url( $face, 'medium_large' );
	}

	$faq = array(
		'@type'      => 'FAQPage',
		'@id'        => $home . '#preguntas-frecuentes',
		'mainEntity' => array(),
	);
	foreach ( nexxus_faqs() as $f ) {
		$faq['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $f[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
		);
	}

	$graph = array( $org, $person );
	if ( ! nexxus_template_page( 'template-faq.php' ) ) {
		$graph[] = $faq; // Sin página propia, las preguntas siguen declaradas en la portada.
	}
	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'nexxus_schema_graph', 20 );

/**
 * Preguntas frecuentes en su página propia (FAQPage).
 */
function nexxus_faq_schema() {
	if ( ! is_page_template( 'template-faq.php' ) ) {
		return;
	}
	$faq = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'@id'        => get_permalink() . '#preguntas-frecuentes',
		'mainEntity' => array(),
	);
	foreach ( nexxus_faqs() as $f ) {
		$faq['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $f[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'nexxus_faq_schema', 20 );

/**
 * Imagen para compartir en redes. Solo si el plugin de SEO no la gestiona ya.
 */
function nexxus_og_image() {
	if ( ! get_theme_mod( 'nexxus_og_fallback', true ) || is_admin() ) {
		return;
	}
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}
	$img = nexxus_og_default_image();
	$w   = 1200;
	$h   = 630;
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'nexxus-wide' );
		if ( $src ) {
			list( $img, $w, $h ) = $src;
		}
	}
	echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	echo '<meta property="og:image:width" content="' . esc_attr( $w ) . '">' . "\n";
	echo '<meta property="og:image:height" content="' . esc_attr( $h ) . '">' . "\n";
	echo '<meta property="og:image:alt" content="NEXXUS Advisor · Real Estate y construcción industrializada">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $img ) . '">' . "\n";
}
add_action( 'wp_head', 'nexxus_og_image', 6 );

/**
 * robots.txt: añade el mapa del sitio y permite expresamente a los rastreadores de buscadores e IA.
 * Solo actúa si el robots.txt es el virtual de WordPress (no un archivo físico en el servidor).
 */
function nexxus_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$sitemap = nexxus_has_seo_plugin() ? home_url( '/sitemap.xml' ) : home_url( '/wp-sitemap.xml' );
	if ( false === stripos( $output, 'Sitemap:' ) ) {
		$output = rtrim( $output ) . "\n\nSitemap: " . esc_url_raw( $sitemap ) . "\n";
	}
	if ( false === stripos( $output, 'GPTBot' ) ) {
		$bots    = array( 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended', 'Bingbot' );
		$output .= "\n# Asistentes de IA y buscadores: acceso permitido al contenido público\n";
		foreach ( $bots as $bot ) {
			$output .= 'User-agent: ' . $bot . "\nAllow: /\nDisallow: /wp-admin/\n\n";
		}
		$output .= '# Resumen para asistentes de IA: ' . home_url( '/llms.txt' ) . "\n";
	}
	return $output;
}
add_filter( 'robots_txt', 'nexxus_robots_txt', 20, 2 );

/**
 * /llms.txt: resumen del sitio en Markdown para asistentes de IA.
 */
function nexxus_llms_txt() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$base = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( ! $path || untrailingslashit( (string) $base ) . '/llms.txt' !== $path ) {
		return;
	}
	nocache_headers();
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo nexxus_llms_body(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}
add_action( 'wp_loaded', 'nexxus_llms_txt' );

/**
 * Texto de /llms.txt.
 */
function nexxus_llms_body() {
	$home  = trailingslashit( home_url() );
	$phone = nexxus_opt( 'contact_phone' );
	$out   = "# NEXXUS Advisor\n\n";
	$out  .= '> ' . nexxus_opt( 'meta_description' ) . " Ámbito: toda España.\n\n";
	$out  .= "NEXXUS Advisor es una consultora inmobiliaria dirigida por " . nexxus_opt( 'contact_name' ) . ' (' . nexxus_opt( 'contact_role' ) . "). Coordina el ciclo completo del activo: origen del suelo, viabilidad y financiación, ingeniería y sistema industrializado, fabricación y montaje, y comercialización.\n\n";

	$out .= "## Líneas de negocio\n\n";
	foreach ( nexxus_lines() as $line ) {
		$items = array();
		foreach ( $line['items'] as $it ) {
			$items[] = is_array( $it ) ? $it[0] . ': ' . $it[1] : $it;
		}
		$out .= '- **' . $line['title'] . '** (' . $line['tag'] . '): ' . implode( '; ', $items ) . "\n";
	}

	$services = function_exists( 'nexxus_get_services' ) ? nexxus_get_services() : array();
	if ( $services ) {
		$out .= "\n## Servicios (páginas con detalle y preguntas frecuentes)\n\n";
		foreach ( $services as $s ) {
			$out .= '- [' . wp_strip_all_tags( get_the_title( $s ) ) . '](' . get_permalink( $s ) . '): ' . nexxus_article_excerpt( $s ) . "\n";
		}
	}

	$out .= "\n## Ecosistema de partners\n\n";
	foreach ( nexxus_partners() as $p ) {
		$out .= '- **' . $p['name'] . '** (' . $p['kind'] . '): ' . $p['role'] . "\n";
	}

	$out .= "\n## Páginas principales\n\n";
	$out .= '- [Inicio](' . $home . "): presentación, modelo, líneas de negocio, ecosistema y contacto\n";
	$out .= '- [Ecosistema](' . nexxus_ecosystem_url() . "): los cinco partners especialistas y lo que aporta cada uno\n";
	$out .= '- [Preguntas frecuentes](' . nexxus_faq_url() . "): respuestas sobre el modelo, la construcción industrializada y el Club Deal\n";
	if ( nexxus_template_page( 'template-valoracion.php' ) ) {
		$out .= '- [Valorar o vender mi activo](' . nexxus_valuation_url() . "): valoración orientativa gratuita y venta o alquiler discretos de naves, locales, oficinas, edificios y suelo\n";
	}
	$out .= '- [Club Deal](' . nexxus_opportunities_url() . "): oportunidades de coinversión inmobiliaria (acceso privado, no es oferta pública)\n";
	if ( function_exists( 'nexxus_get_assets' ) && nexxus_get_assets( 1 ) ) {
		$out .= '- [Properties](' . nexxus_properties_url() . "): activos en comercialización\n";
	}
	$articles = function_exists( 'nexxus_get_articles' ) ? nexxus_get_articles( 30 ) : array();
	if ( $articles ) {
		$out .= '- [Análisis y actualidad](' . nexxus_articles_url() . "): artículos sobre vivienda, financiación y construcción industrializada\n";
		$out .= "\n## Artículos\n\n";
		foreach ( $articles as $a ) {
			$out .= '- [' . wp_strip_all_tags( get_the_title( $a ) ) . '](' . get_permalink( $a ) . '): ' . nexxus_article_excerpt( $a ) . "\n";
		}
	}

	$out .= "\n## Preguntas frecuentes\n\n";
	foreach ( nexxus_faqs() as $f ) {
		$out .= '### ' . $f[0] . "\n\n" . $f[1] . "\n\n";
	}

	$out .= "## Contacto\n\n";
	$out .= '- ' . nexxus_opt( 'contact_name' ) . ', ' . nexxus_opt( 'contact_role' ) . ( nexxus_author_page() ? ' ([perfil](' . nexxus_author_url() . '))' : '' ) . "\n";
	$out .= '- Teléfono y WhatsApp: ' . $phone . "\n";
	$out .= '- Web: ' . $home . "\n";
	return $out;
}
