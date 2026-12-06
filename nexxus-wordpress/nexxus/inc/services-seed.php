<?php
/**
 * Textos iniciales de las páginas de servicio y de la página del autor.
 *
 * Se crean como borrador desde el escritorio para que se revisen antes de publicarlos.
 * Solo usan datos ya presentes en la web (partners, sistemas y plazos).
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Páginas de servicio, una por línea de negocio.
 */
function nexxus_seed_services_data() {
	return array(
		array(
			'slug'    => 'naves-industriales-llave-en-mano',
			'line'    => 'd',
			'title'   => 'Naves industriales llave en mano',
			'excerpt' => 'Diseño y construcción de naves industriales, logísticas y agroindustriales con sistema industrializado: un solo interlocutor desde la parcela hasta la entrega de llaves y plazos hasta un 50 % menores.',
			'body'    => array(
				array( 'p', 'Una nave <strong>llave en mano</strong> es aquella en la que el cliente encarga el resultado final, no las partidas por separado. NEXXUS Advisor coordina la búsqueda o el análisis del suelo, el proyecto técnico, las licencias y la construcción, y entrega la nave lista para empezar a trabajar.' ),
				array( 'h', 'Qué incluye el servicio' ),
				array(
					'ul',
					array(
						'<strong>Suelo:</strong> búsqueda de parcela o análisis de la que ya tiene (edificabilidad, usos y accesos).',
						'<strong>Proyecto:</strong> diseño a medida según superficie, altura libre, cargas, muelles y oficinas.',
						'<strong>Tramitación:</strong> licencias y permisos con el ayuntamiento.',
						'<strong>Construcción industrializada:</strong> estructura y cerramientos fabricados en taller y montados en obra.',
						'<strong>Entrega:</strong> recepción de la obra y documentación final.',
					),
				),
				array( 'h', 'Por qué un sistema industrializado' ),
				array( 'p', 'La estructura se fabrica en taller mientras se prepara la parcela. Eso permite plazos de ejecución hasta un 50 % menores que la obra tradicional, un precio cerrado desde fábrica y un control de calidad que no depende del tiempo atmosférico. Para la empresa significa empezar a operar antes y con menos capital inmovilizado.' ),
				array( 'h', 'El especialista que lo ejecuta' ),
				array( 'p', 'La construcción la realiza <strong>CUALIMETAL</strong>, partner del ecosistema NEXXUS, con más de 2.783 proyectos industriales ejecutados y luces libres de hasta 40 metros. NEXXUS Advisor actúa como su único interlocutor durante todo el proceso.' ),
				array( 'h', 'Para quién' ),
				array(
					'ul',
					array(
						'Empresas que necesitan ampliar, trasladar o centralizar su actividad.',
						'Operadores logísticos y de distribución.',
						'Industria agroalimentaria y agroindustrial.',
						'Promotores e inversores de suelo industrial que quieren construir para alquilar o vender.',
					),
				),
				array( 'h', 'Cómo empezamos' ),
				array( 'p', 'Nos cuenta la superficie, la altura, el uso, la ubicación y el plazo que necesita. Con esos datos preparamos una primera propuesta a medida, sin compromiso.' ),
				array( 'h', 'Preguntas frecuentes' ),
				array(
					'faq',
					array(
						array( '¿Cuánto tarda en construirse una nave industrial llave en mano?', 'Depende de la superficie, de la tramitación municipal y de la complejidad del proyecto. Con sistema industrializado, la fase de obra puede reducirse hasta un 50 % respecto a la construcción tradicional, porque la estructura se fabrica en taller mientras se prepara la parcela.' ),
						array( '¿Pueden encontrar también el suelo?', 'Sí. NEXXUS Advisor busca la parcela adecuada o analiza la que ya tiene el cliente: usos permitidos, edificabilidad, accesos y servicios.' ),
						array( '¿El precio es cerrado?', 'La propuesta se prepara con precio cerrado desde fábrica para la parte industrializada, una vez definidos la superficie, la altura y las características técnicas de la nave.' ),
						array( '¿En qué zonas trabajan?', 'En toda España, con equipos de montaje formados y acreditados.' ),
					),
				),
			),
		),
		array(
			'slug'    => 'edificacion-residencial-industrializada-steel-frame',
			'line'    => 'b',
			'title'   => 'Edificación residencial industrializada en steel frame (LGSF)',
			'excerpt' => 'Vivienda plurifamiliar, build to rent, residencias y hoteles de hasta 15 plantas con el sistema LGSF de REMAGIN: plazos hasta un 50 % menores y precio cerrado desde fábrica.',
			'body'    => array(
				array( 'p', 'El <strong>steel frame</strong> o <strong>LGSF</strong> (perfiles de acero ligero conformados en frío) es un sistema de construcción industrializada en el que la estructura y buena parte de los cerramientos se fabrican en taller. En obra se montan, en lugar de construirse pieza a pieza.' ),
				array( 'h', 'Qué edificios se pueden construir' ),
				array(
					'ul',
					array(
						'Vivienda plurifamiliar y promociones de <strong>build to rent</strong>.',
						'Residencias de estudiantes y de mayores.',
						'Hoteles y apartamentos turísticos.',
						'Equipamientos públicos y privados.',
					),
				),
				array( 'p', 'Con el sistema LGSF de <strong>REMAGIN</strong>, que cuenta con el DAU 26/163 del ITeC, se pueden construir edificios residenciales de <strong>hasta 15 plantas</strong>. El montaje lo realiza DhHouse con equipos formados en el sistema.' ),
				array( 'h', 'Ventajas para el promotor y el inversor' ),
				array(
					'ul',
					array(
						'<strong>Plazo:</strong> ejecución hasta un 50 % más rápida que la obra tradicional.',
						'<strong>Coste:</strong> precio cerrado desde fábrica y menos imprevistos en obra.',
						'<strong>Financiación:</strong> el capital está inmovilizado menos tiempo y el activo empieza a generar ingresos antes.',
						'<strong>Calidad:</strong> fabricación controlada en taller, con tolerancias que la obra húmeda no alcanza.',
						'<strong>Sostenibilidad:</strong> menos residuos y menos peso de estructura.',
					),
				),
				array( 'h', 'Cómo trabajamos' ),
				array( 'p', 'NEXXUS Advisor coordina el ciclo completo: viabilidad del suelo, financiación, ingeniería con el sistema industrializado, fabricación, montaje y, si el cliente lo necesita, la comercialización del activo terminado. El cliente trata con un único responsable.' ),
				array( 'h', 'Preguntas frecuentes' ),
				array(
					'faq',
					array(
						array( '¿Hasta cuántas plantas se puede construir en steel frame?', 'Con el sistema LGSF de REMAGIN, que cuenta con el DAU 26/163 del ITeC, se pueden construir edificios residenciales de hasta 15 plantas.' ),
						array( '¿Una vivienda en steel frame dura lo mismo que una tradicional?', 'El sistema LGSF de REMAGIN cuenta con evaluación técnica para uso residencial (DAU 26/163 del ITeC). Como en cualquier sistema, la durabilidad depende de un buen proyecto y de un montaje correcto.' ),
						array( '¿Es más barato que la construcción tradicional?', 'El ahorro principal está en el plazo y en la certeza del coste: precio cerrado desde fábrica, menos imprevistos y menos coste financiero. Cada proyecto se estudia con sus cifras.' ),
						array( '¿Sirve para build to rent?', 'Sí. Es uno de los usos más habituales, porque reducir el plazo adelanta los ingresos por alquiler.' ),
					),
				),
			),
		),
		array(
			'slug'    => 'vivienda-publica-ayuntamientos',
			'line'    => 'c',
			'title'   => 'Vivienda pública y equipamientos para ayuntamientos',
			'excerpt' => 'Vivienda asequible y protegida y equipamientos municipales con construcción industrializada, con apoyo en la búsqueda y tramitación de ayudas como las del Plan Estatal de Vivienda 2026-2030.',
			'body'    => array(
				array( 'p', 'Muchos municipios necesitan vivienda asequible o nuevos equipamientos y no disponen de equipo técnico propio para promoverlos. NEXXUS Advisor reúne en un solo interlocutor la gestión de ayudas, el sistema constructivo y el equipo que lo ejecuta.' ),
				array( 'h', 'Qué ofrecemos a los ayuntamientos' ),
				array(
					'ul',
					array(
						'<strong>Ayudas y financiación:</strong> con DS Consultores identificamos las líneas aplicables, como las del Plan Estatal de Vivienda 2026-2030, y tramitamos la solicitud y su justificación.',
						'<strong>Sistema industrializado:</strong> vivienda y equipamientos construidos en plazos hasta un 50 % menores.',
						'<strong>Equipo técnico:</strong> proyecto, ingeniería, fabricación y montaje coordinados.',
						'<strong>Licitación:</strong> apoyo en la preparación de la documentación técnica.',
					),
				),
				array( 'h', 'El Plan Estatal de Vivienda 2026-2030' ),
				array( 'p', 'El Real Decreto 326/2026, de 22 de abril, aprueba el Plan Estatal de Vivienda 2026-2030, con una dotación de hasta 7.000 millones de euros. Las ayudas las gestionan las comunidades autónomas, que publican sus propias convocatorias. Por eso es importante estudiar cada caso con tiempo.' ),
				array( 'h', 'Por qué construcción industrializada en lo público' ),
				array( 'p', 'Plazos más cortos significan que la vivienda llega antes a las familias y que el proyecto se ajusta mejor a los calendarios de las ayudas. El precio cerrado desde fábrica da certeza presupuestaria al ayuntamiento.' ),
				array( 'h', 'Preguntas frecuentes' ),
				array(
					'faq',
					array(
						array( '¿Un ayuntamiento pequeño puede promover vivienda pública?', 'Sí. Las ayudas del Plan Estatal y de las comunidades autónomas también se dirigen a municipios pequeños. Lo importante es preparar bien el proyecto y la solicitud dentro de plazo.' ),
						array( '¿Quién gestiona las ayudas?', 'DS Consultores, partner del ecosistema NEXXUS, identifica las ayudas aplicables y tramita la solicitud y su justificación.' ),
						array( '¿Qué tipo de equipamientos se pueden construir?', 'Vivienda asequible y protegida, residencias, centros sociales, educativos o deportivos, entre otros, según las necesidades del municipio.' ),
					),
				),
			),
		),
		array(
			'slug'    => 'consultoria-activos-terciarios-industriales',
			'line'    => 'a',
			'title'   => 'Consultoría de activos terciarios e industriales',
			'excerpt' => 'Compra, venta, alquiler y puesta en valor de naves, suelo industrial y logístico y parques de medianas y retail, con análisis técnico y financiero de cada operación.',
			'body'    => array(
				array( 'p', 'NEXXUS Advisor asesora a propietarios, inversores y empresas en operaciones con <strong>activos terciarios e industriales</strong>: naves, suelo industrial, terciario y logístico, y parques de medianas y retail.' ),
				array( 'h', 'Qué hacemos' ),
				array(
					'ul',
					array(
						'<strong>Compra:</strong> búsqueda del activo o del suelo que encaja con su actividad o con su estrategia de inversión.',
						'<strong>Venta y alquiler:</strong> comercialización discreta, sin publicar en portales cuando el propietario lo prefiere.',
						'<strong>Puesta en valor:</strong> análisis de lo que se puede construir, ampliar o reconvertir en un suelo o un edificio.',
						'<strong>Promoción:</strong> si el activo necesita obra, la coordinamos con el sistema industrializado del ecosistema NEXXUS.',
					),
				),
				array( 'h', 'Un enfoque distinto' ),
				array( 'p', 'Al coordinar también la construcción, podemos valorar un activo no solo por lo que es hoy, sino por lo que puede llegar a ser: cuánto cuesta y cuánto tarda transformarlo. Esa información ayuda a comprar mejor y a vender mejor.' ),
				array( 'h', 'Preguntas frecuentes' ),
				array(
					'faq',
					array(
						array( '¿Publican mi activo en portales inmobiliarios?', 'Solo si usted lo decide. Muchas operaciones se cierran de forma discreta con inversores y empresas de nuestra red.' ),
						array( '¿Pueden valorar qué se puede construir en un suelo?', 'Sí. Analizamos la normativa urbanística, la edificabilidad y los usos, y estimamos plazos y costes con sistema industrializado.' ),
						array( '¿Trabajan con inversores?', 'Sí, tanto en operaciones individuales como en coinversión a través del Club Deal de NEXXUS, de acceso privado.' ),
					),
				),
			),
		),
	);
}

/**
 * Página «Sobre Josep M. González» (borrador con huecos marcados para completar).
 */
function nexxus_seed_author_page_data() {
	return array(
		'slug'    => 'sobre-josep-m-gonzalez',
		'title'   => 'Sobre Josep M. González',
		'excerpt' => 'Consultor inmobiliario y director de NEXXUS Advisor, especializado en activos terciarios e industriales, vivienda y construcción industrializada.',
		'body'    => array(
			array( 'p', 'Josep M. González es consultor inmobiliario y director de NEXXUS Advisor. Coordina a los especialistas del ecosistema NEXXUS en activos terciarios e industriales, vivienda y construcción industrializada, con un único interlocutor desde el suelo hasta la entrega.' ),
			array( 'h', 'Trayectoria' ),
			array( 'p', '[COMPLETAR ANTES DE PUBLICAR: años de experiencia, empresas y cargos anteriores, tipo de operaciones realizadas. Borre este texto entre corchetes.]' ),
			array( 'h', 'Operaciones y proyectos destacados' ),
			array( 'p', '[COMPLETAR: dos o tres operaciones con datos concretos (tipo de activo, superficie, ubicación general, resultado). Sin datos confidenciales de clientes.]' ),
			array( 'h', 'Formación y acreditaciones' ),
			array( 'p', '[COMPLETAR: titulaciones, colegiaciones o registros profesionales, si los hay.]' ),
			array( 'h', 'Cómo trabajo' ),
			array( 'p', 'Cada proyecto empieza escuchando la necesidad del cliente: qué activo busca o tiene, qué plazo maneja y qué rentabilidad o uso espera. A partir de ahí coordino a los especialistas del ecosistema para que el cliente trate con una sola persona durante todo el proceso.' ),
		),
	);
}
