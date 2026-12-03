<?php
/**
 * Artículos iniciales de «Análisis y actualidad».
 * Se crean como borrador desde Actualidad → Todos los artículos, para revisarlos antes de publicar.
 *
 * Datos normativos contrastados con el BOE y La Moncloa (diciembre de 2026).
 * Datos de los partners: los mismos que publica la web (información pública de cada empresa).
 *
 * @package Nexxus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contenido de los artículos.
 */
function nexxus_seed_articles_data() {
	return array(
		array(
			'slug'    => 'plan-estatal-vivienda-2026-2030-claves',
			'title'   => 'Plan Estatal de Vivienda 2026-2030: claves para ayuntamientos, promotores e inversores',
			'excerpt' => 'El nuevo Plan Estatal de Vivienda multiplica los recursos para vivienda asequible e incentiva por primera vez la construcción industrializada. Qué cambia, quién gestiona las ayudas y cómo preparar un proyecto para optar a ellas.',
			'body'    => array(
				array( 'p', 'El <strong>Plan Estatal de Vivienda 2026-2030</strong>, regulado por el Real Decreto 326/2026, de 22 de abril, es el marco que ordena las ayudas públicas a la vivienda en España durante los próximos cinco años. Su objetivo central es aumentar el parque de vivienda asequible y protegida, y lo hace con una novedad relevante para el sector: <strong>incentiva expresamente la construcción industrializada</strong>.' ),
				array( 'h', 'Qué es y cuántos recursos moviliza' ),
				array( 'p', 'Según el Gobierno, el plan movilizará hasta <strong>7.000 millones de euros</strong>, aproximadamente el triple que el plan anterior. La financiación es compartida: la Administración General del Estado aporta la mayor parte y las comunidades autónomas completan el resto.' ),
				array( 'p', 'El real decreto fija el marco general y los importes máximos; <strong>son las comunidades autónomas quienes convocan y gestionan las ayudas concretas</strong>. Por eso, los requisitos finales, los plazos y las cuantías de cada programa dependen de la convocatoria de cada comunidad.' ),
				array( 'h', 'Las líneas que más afectan a un nuevo proyecto' ),
				array(
					'ul',
					array(
						'<strong>Promoción de vivienda protegida</strong>, en venta o en alquiler, sobre suelo público y privado.',
						'<strong>Vivienda cooperativa en cesión de uso</strong>, como fórmula de acceso estable a precio contenido.',
						'<strong>Construcción industrializada</strong>, con incentivos específicos cuando el proyecto emplea estos sistemas.',
						'Rehabilitación y mejora del parque existente, junto con las ayudas al alquiler.',
					)
				),
				array( 'h', 'Por qué la industrialización gana peso' ),
				array( 'p', 'El plan se alinea con el <strong>PERTE de Vivienda Industrializada</strong>, aprobado por el Gobierno en 2025, que busca fabricar más viviendas, en menos tiempo y con un coste más previsible. La lógica es sencilla: si una parte importante de la obra se fabrica en taller, el plazo se acorta, el precio se cierra antes y el coste financiero del proyecto baja.' ),
				array( 'p', 'Para un ayuntamiento, esto significa poder poner en servicio vivienda pública antes. Para un promotor o un inversor, significa reducir el periodo en el que el capital está inmovilizado y el riesgo de desviaciones de coste.' ),
				array( 'h', 'Cómo preparar un proyecto para optar a las ayudas' ),
				array(
					'ul',
					array(
						'<strong>Disponer de suelo apto</strong> y con el planeamiento resuelto, o de un convenio con el ayuntamiento que lo aporte.',
						'<strong>Elegir el sistema constructivo desde el inicio</strong>: un sistema industrializado con evaluación técnica facilita la tramitación y la financiación.',
						'<strong>Hacer la viabilidad económica con las ayudas incluidas</strong>, y no al revés: el programa elegido condiciona precios, superficies y destino de las viviendas.',
						'<strong>Seguir la convocatoria autonómica</strong>, que es la que fija plazos, documentación y justificación.',
					)
				),
				array( 'h', 'Cómo trabajamos en NEXXUS' ),
				array( 'p', 'En NEXXUS Advisor coordinamos estas piezas bajo una sola dirección. <strong>DS Consultores</strong> identifica la convocatoria adecuada, tramita la solicitud y acompaña la justificación ante el organismo que concede la ayuda, y mantiene la relación con los ayuntamientos. El sistema industrializado lo aporta <strong>REMAGIN</strong> para vivienda en altura, con montaje de <strong>DhHouse</strong>. El resultado es un proyecto que llega a la convocatoria con el suelo, el sistema y los números alineados.' ),
				array( 'p', 'Si es usted un ayuntamiento, un promotor o un propietario de suelo y quiere valorar si su proyecto puede acogerse al plan, le atendemos en el <strong>+34 696 94 55 85</strong>.' ),
				array( 'p', '<em>Este artículo tiene carácter informativo y no sustituye a la lectura de la norma ni de cada convocatoria. Las cifras proceden de fuentes oficiales y pueden variar con la publicación de las convocatorias autonómicas.</em>' ),
				array( 'h', 'Fuentes' ),
				array(
					'src',
					array(
						array( 'Real Decreto 326/2026, de 22 de abril, Plan Estatal de Vivienda 2026-2030 (BOE)', 'https://www.boe.es/eli/es/rd/2026/04/22/326' ),
						array( 'Consejo de Ministros: aprobación del Plan Estatal de Vivienda (La Moncloa)', 'https://www.lamoncloa.gob.es/consejodeministros/resumenes/Paginas/2026/210426-rueda-de-prensa-ministros.aspx' ),
					)
				),
			),
		),
		array(
			'slug'    => 'financiacion-construccion-industrializada-espana',
			'title'   => 'Cómo se financia la construcción industrializada en España',
			'excerpt' => 'La construcción industrializada adelanta pagos a fábrica antes de que la obra exista en el solar, y eso no encaja bien con el préstamo promotor tradicional. Repasamos el problema y las soluciones disponibles: PERTE, líneas ICO, ayudas y estructuras de coinversión.',
			'body'    => array(
				array( 'p', 'La construcción industrializada reduce plazos y fija el coste antes de empezar. Pero tiene una particularidad que conviene entender antes de plantear la financiación: <strong>una parte importante del gasto se produce en fábrica, antes de que la obra exista en el solar</strong>.' ),
				array( 'h', 'El problema: el préstamo promotor tradicional' ),
				array( 'p', 'El préstamo promotor clásico se desembolsa a medida que avanza la obra en el solar, que es lo que la entidad financiera puede comprobar y lo que respalda la garantía. En un proyecto industrializado, la estructura y los paneles se fabrican y se pagan en taller semanas o meses antes del montaje. El propio Ministerio de Vivienda ha señalado que este desfase impide usar con normalidad el crédito hipotecario tradicional, porque lo fabricado no se incorpora al suelo hasta más tarde.' ),
				array( 'h', 'Las herramientas públicas disponibles' ),
				array(
					'ul',
					array(
						'<strong>PERTE de Vivienda Industrializada.</strong> Aprobado en 2025, prevé 1.300 millones de euros de inversión pública en diez años: unos 1.000 millones para financiación y 300 millones para capitalización de empresas del sector. Los instrumentos financieros los ejecuta el ICO.',
						'<strong>Líneas del ICO.</strong> El Gobierno ha anunciado una línea específica de crecimiento para la construcción industrializada, que se suma a las líneas de financiación de vivienda asequible. Sus condiciones se publican en la web del ICO y se canalizan a través de las entidades financieras.',
						'<strong>Subvenciones al impulso de la industrialización.</strong> La Orden VAU/1195/2026, de 6 de noviembre, establece las bases reguladoras de las subvenciones para actividades que impulsen la construcción industrializada de vivienda.',
						'<strong>Plan Estatal de Vivienda 2026-2030.</strong> Incrementa las ayudas cuando la vivienda protegida se construye con sistemas industrializados. Las convocatorias son autonómicas.',
					)
				),
				array( 'h', 'Cómo se estructura una operación en la práctica' ),
				array( 'p', 'Más allá de las líneas públicas, una operación bien planteada combina varias piezas:' ),
				array(
					'ul',
					array(
						'<strong>Certificación por hitos de fabricación.</strong> Cada pago a fábrica se acompaña de un certificado de producción verificable, de modo que la entidad financiera puede desembolsar sobre lo fabricado y no solo sobre lo montado.',
						'<strong>Sistemas con evaluación técnica.</strong> Un sistema con documento de idoneidad (como el DAU del ITeC) facilita que bancos, tasadoras y aseguradoras lo acepten.',
						'<strong>Precio cerrado desde fábrica.</strong> Reduce el riesgo de desviaciones, que es una de las principales preocupaciones de quien financia.',
						'<strong>Capital privado y coinversión.</strong> Fórmulas como el club deal permiten aportar el capital propio que exige la financiación, repartido entre un grupo reducido de inversores.',
						'<strong>Ayudas públicas en la viabilidad.</strong> Cuando el proyecto es de vivienda protegida, la subvención mejora los números y la capacidad de endeudamiento.',
					)
				),
				array( 'h', 'La ventaja financiera del plazo' ),
				array( 'p', 'Un proyecto que se ejecuta en mucho menos tiempo paga intereses durante menos meses y empieza a generar ingresos antes, ya sea por venta o por alquiler. Con sistemas que reducen el plazo de ejecución hasta un 50 %, el ahorro en coste financiero puede ser determinante en la viabilidad.' ),
				array( 'h', 'Cómo le ayudamos' ),
				array( 'p', 'En NEXXUS Advisor preparamos la viabilidad con la financiación integrada desde el primer día: elegimos el sistema adecuado, coordinamos con <strong>DS Consultores</strong> las ayudas y su justificación y, cuando el proyecto lo permite, estructuramos la entrada de capital mediante <strong>Club Deal</strong>. Le atendemos en el <strong>+34 696 94 55 85</strong>.' ),
				array( 'p', '<em>Este artículo tiene carácter informativo y no constituye asesoramiento financiero ni una oferta de financiación. Las condiciones de cada línea pública se rigen por su normativa y por la entidad que la concede.</em>' ),
				array( 'h', 'Fuentes' ),
				array(
					'src',
					array(
						array( 'PERTE de Vivienda Industrializada: resumen ejecutivo (La Moncloa)', 'https://www.lamoncloa.gob.es/consejodeministros/resumenes/Documents/2025/060525-PERTE-%20RESUMEN%20EJECUTIVO.pdf' ),
						array( 'Orden VAU/1195/2026: bases de subvenciones a la construcción industrializada (BOE)', 'https://www.boe.es/diario_boe/txt.php?id=BOE-A-2026-23591' ),
						array( 'Instituto de Crédito Oficial (ICO)', 'https://www.ico.es' ),
					)
				),
			),
		),
		array(
			'slug'    => 'ecosistema-remagin-cualimetal-ds-consultores',
			'title'   => 'REMAGIN, CUALIMETAL y DS Consultores: un ecosistema para industrializar la vivienda y la industria',
			'excerpt' => 'Industrializar un proyecto exige sistema, fábrica, montaje y financiación trabajando a la vez. Así se reparten el trabajo REMAGIN, CUALIMETAL, DS Consultores y DhHouse dentro del ecosistema que coordina NEXXUS Advisor.',
			'body'    => array(
				array( 'p', 'Un proyecto industrializado no depende de una sola empresa. Necesita un sistema constructivo probado, una fábrica, equipos de montaje formados y una financiación que encaje con los pagos a fábrica. Cuando cada pieza la gestiona un proveedor distinto sin coordinación, aparecen los huecos entre empresas. <strong>NEXXUS Advisor existe para cerrar esos huecos</strong>: un único responsable desde el suelo hasta la entrega.' ),
				array( 'h', 'REMAGIN: vivienda en altura con sistema LGSF' ),
				array( 'p', 'REMAGIN aporta el sistema para vivienda plurifamiliar, build to rent, residencias y equipamientos públicos. Se basa en estructura portante de acero ligero conformado en frío (LGSF), con muros y forjados fabricados fuera de obra.' ),
				array(
					'ul',
					array(
						'Hasta <strong>15 plantas</strong> de altura.',
						'Plazos de ejecución <strong>hasta un 50 % menores</strong> que la obra tradicional.',
						'Más de <strong>50.000 viviendas</strong> ejecutadas con el sistema en Reino Unido e Irlanda.',
						'Sistema con <strong>DAU 26/163 del ITeC</strong> e integración de componentes del Grupo Etex para fuego, acústica y térmica.',
						'Referencias en España en Estepona, Fuengirola, Sevilla, Badajoz y Castellón.',
					)
				),
				array( 'h', 'CUALIMETAL: naves y estructuras industriales' ),
				array( 'p', 'CUALIMETAL construye el producto de la línea terciaria e industrial: naves logísticas y de producción, cubiertas para medianas, pabellones y estructuras fotovoltaicas, con fabricación propia y precio cerrado desde fábrica.' ),
				array(
					'ul',
					array(
						'<strong>2.783 proyectos</strong> ejecutados y estructuras en <strong>53 países</strong>.',
						'<strong>7 sistemas propios</strong> registrados y luces libres de hasta <strong>40 metros</strong>.',
						'Ingeniería, fabricación y montaje, o supervisión del montaje, en un solo proveedor.',
					)
				),
				array( 'h', 'DS Consultores: ayudas públicas y relación con los ayuntamientos' ),
				array( 'p', 'DS Consultores abre la puerta de la vivienda pública. Detecta las convocatorias, redacta y tramita las solicitudes, acompaña la justificación ante el organismo que concede la ayuda y firma convenios con entidades locales para impulsar proyectos de vivienda. Cuenta con <strong>14 comerciales repartidos por España</strong> y trabaja con un enfoque de 360°, de la convocatoria a la justificación final.' ),
				array( 'h', 'DhHouse: el montaje y la formación de equipos' ),
				array( 'p', 'Un sistema industrializado es tan bueno como su montaje. DhHouse monta el sistema en altura y, junto a REMAGIN, forma y acredita a los equipos y constructoras locales a través de su Escuela de Montaje. Así el ecosistema puede crecer en todo el territorio sin perder calidad.' ),
				array( 'h', 'Cómo encajan las piezas' ),
				array(
					'ul',
					array(
						'<strong>Origen del activo:</strong> búsqueda de suelo y activos, con Trading Habitat.',
						'<strong>Viabilidad y financiación:</strong> DS Consultores y NEXXUS Advisor.',
						'<strong>Ingeniería y sistema:</strong> REMAGIN en residencial y CUALIMETAL en industrial.',
						'<strong>Fabricación y montaje:</strong> DhHouse y CUALIMETAL.',
						'<strong>Comercialización y salida:</strong> venta o alquiler del producto terminado.',
					)
				),
				array( 'p', 'Para el cliente, sea un ayuntamiento, una empresa que necesita una nave o un inversor, el resultado es <strong>un solo interlocutor, un plazo corto y un coste cerrado</strong>. Si quiere estudiar su proyecto con nosotros, llámenos al <strong>+34 696 94 55 85</strong>.' ),
				array( 'p', '<em>Los nombres y marcas de los partners pertenecen a sus respectivos titulares. Datos según la información pública de cada empresa.</em>' ),
			),
		),
	);
}
