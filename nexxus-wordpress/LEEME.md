# Web corporativa NEXXUS · Tema para WordPress

Tema a medida construido a partir del **Dossier Corporativo NEXXUS (Ed. 01 · noviembre 2026)** y del **Manual de Identidad v1.0**.

- `nexxus-tema-wordpress.zip` — archivo listo para instalar en WordPress.
- `nexxus/` — código fuente del tema.
- `vista-previa/` — capturas de la web en ordenador y móvil.

## Instalación (5 minutos)

1. En el panel de WordPress: **Apariencia → Temas → Añadir nuevo → Subir tema**.
2. Seleccione `nexxus-tema-wordpress.zip`, pulse **Instalar ahora** y después **Activar**.
3. La web queda publicada en la portada del sitio, sin más pasos.

## Qué puede cambiar sin tocar código

En **Apariencia → Personalizar**:

- **NEXXUS · Contacto**: nombre, cargo, teléfono, correo visible y correo que recibe el formulario.
- **NEXXUS · Portada**: titular principal, texto de apoyo y descripción para buscadores.

El resto de textos (partners, líneas de negocio, cifras) está en `nexxus/inc/content.php`.

## Imágenes y proyectos (desde la versión 1.1)

- **Fotos de los apartados:** Apariencia → Personalizar → **NEXXUS · Imágenes**. Hay seis huecos (portada, quiénes somos, líneas A, B y C, y fondo de contacto). Si un hueco queda vacío, se muestra el esquema técnico original.
- **Obras de los partners:** menú **Proyectos → Añadir proyecto**. Título, fotografía del proyecto, partner y un extracto breve con la ubicación. Al publicar el primero, aparece la sección «Proyectos» en la portada y en el menú.
- **Símbolos:** van incluidos en el tema; no hay que subir nada.
- Fotografías recomendadas: horizontales, 1600 px de ancho como mínimo, en JPG. Use solo imágenes con permiso de su autor o del partner.

## Enlaces a especialistas y dossieres por línea (desde la versión 1.3)

Apariencia → Personalizar → **NEXXUS · Líneas: enlaces y dossieres**:

- **Web de cada especialista:** escriba la dirección completa (https://…). Aparece como enlace en la tarjeta de su línea de negocio.
- **Dossier de cada línea (PDF):** suba el PDF. Aparece el botón «Descargar dossier» en la tarjeta de esa línea.

Lo que quede vacío no se muestra.

## Portada a pantalla completa, visor, estados y logotipos (desde la versión 1.5)

- **Portada con imagen de fondo:** Personalizar → NEXXUS · Imágenes → «Portada · fondo a pantalla completa». Admite hasta tres imágenes, que se alternan. Sin imagen, se muestra el alzado técnico.
- **Visor a pantalla completa:** al pulsar cualquier fotografía se abre ampliada, con flechas para pasar a la siguiente.
- **Proyectos ejecutados y en proceso:** en cada proyecto, marque el *Estado*. La portada muestra un filtro cuando hay proyectos de ambos tipos.
- **Logotipos de los especialistas:** Personalizar → NEXXUS · Especialistas: logos, webs y dossieres. PNG con fondo transparente o SVG. Sin logotipo, se muestra el nombre.

## Vídeo de portada, filtro por línea y ficha de proyecto (desde la versión 1.6)

- **Vídeo de fondo en la portada:** Personalizar → NEXXUS · Imágenes → «Portada · vídeo de fondo». MP4 sin sonido, 10–20 segundos, 1920×1080 y menos de 8 MB. Incluye un botón para pausarlo.
- **Filtro por línea de negocio:** en cada proyecto, marque su *Línea de negocio*. El filtro aparece cuando hay proyectos de al menos dos líneas.
- **Ficha de proyecto:** al editar un proyecto puede escribir un texto, insertar una galería de fotos y rellenar «Datos del proyecto» (ubicación, superficie, plazo, sistema, año y cliente). Si tiene texto o datos, su título enlaza a una página propia.

## Club Deal Inmobiliario (desde la versión 1.7)

Sección de coinversión con explicación, pasos y formulario propio de solicitud de información.

- Textos, aviso legal y correo de destino: Personalizar → **NEXXUS · Club Deal**. Desde ahí también se puede ocultar la sección.
- Las solicitudes llegan con el asunto «NEXXUS Advisor · Club Deal · Solicitud de …».
- Revise los textos con su asesor legal antes de publicarlos: la captación de inversores está regulada.

## NEXXUS Properties: catálogo de activos fuera de mercado (desde la versión 1.10)

- El catálogo está en **/properties/** y cada activo en **/properties/nombre-del-activo/**. El enlace «Properties» aparece en el menú en cuanto hay un activo publicado y autorizado.
- Los activos se gestionan en el escritorio, menú **Properties → Añadir activo**: título, texto breve, fotografía del activo (columna derecha), tipo (Logístico e industrial, Naves, Retail y terciario, Hoteles, Edificios singulares, Data centers, Suelo residencial y sociosanitario, Inversión patrimonial) y la caja **Ficha ciega** (referencia, zona aproximada, etiqueta, operación, hasta 4 cifras clave y documentación disponible tras la NDA).
- **Ficha ciega**: no ponga precio, propietario, dirección exacta ni fotos con rótulos reconocibles. Eso va en el dossier.
- **Difusión**: un activo solo se ve en la web si tiene marcada la casilla «Difusión autorizada por la propiedad». Sin ella queda oculto aunque esté publicado (la columna «Difusión» del listado lo indica). En activos de terceros, márquela solo con autorización por escrito.
- **Solicitar dossier**: cada ficha tiene un formulario con aceptación de la NDA (obligatoria), privacidad (obligatoria) y comunicaciones comerciales (opcional y desmarcada). Llega un correo y queda guardada la prueba en **Properties → Solicitudes de dossier** (fecha, textos aceptados y si quiere comunicaciones).
- **Importar catálogo** (desde la versión 1.11): Properties → Importar catálogo crea de una vez las 31 fichas ciegas del catálogo, sin precios. Marque «Difusión autorizada» solo en las que la propiedad haya autorizado; las demás quedan ocultas. Puede volver a esa pantalla cuando quiera: no duplica fichas y actualiza la difusión.
- **Personalizar → NEXXUS · Properties**: titular e introducción del catálogo, enlace al PDF de la NDA, correo que recibe las solicitudes y enlace a la página «Vender o alquilar mi activo».
- Los enlaces /properties/ se activan solos al instalar la versión. Si diera «página no encontrada», vaya a Ajustes → Enlaces permanentes y pulse Guardar.

## Club Deal: oportunidades, destacado en portada y alta automática (desde la versión 1.12)

**Oportunidades de inversión.** Nuevo menú *Club Deal* en el escritorio. Cada oportunidad tiene ficha propia (`/club-deal/…`) con estado (abierta, próximamente, en cierre, cerrada), cifras clave, ticket mínimo, plazo, porcentaje comprometido opcional, galería y un formulario de solicitud con aviso de riesgo obligatorio. Las tres primeras abiertas aparecen en la sección Club Deal de la portada. Solo se ven en la web las marcadas en *Publicación → Publicar en la web*. La rentabilidad y el precio no se publican: se envían en privado a inversores validados. Las solicitudes llegan al correo del Club Deal y quedan en *Solicitudes*.

**Oportunidades iniciales.** En *Club Deal → Sincronizar (Sheets)* el botón *Crear oportunidades iniciales* da de alta Favaret (CD-AMP-01, con sus imágenes) y las naves adosadas de Amposta (CD-AMP-02). Revise los textos y complete ticket, plazo e inversión.

**Destacado flotante en portada.** En cualquier activo u oportunidad, la casilla *Destacar en portada* (con fechas *Desde/Hasta* opcionales) lo muestra en una tarjeta discreta abajo a la derecha. Aparece a los 6 segundos o al bajar por la página, rota si hay varios y, si el visitante la cierra, no vuelve a verla hasta su siguiente visita (al cerrar el navegador). Se desactiva por completo en *Personalizar → Líneas de negocio → Mostrar destacado flotante en portada*.

**Alta automática desde Google Sheets.** Activos y oportunidades se gestionan en dos hojas de cálculo (una fila por ficha). La web las lee cada hora y crea, actualiza u oculta las fichas:

1. En la hoja: *Archivo → Compartir → Publicar en la web*, elija la pestaña y el formato *CSV*, y copie el enlace.
2. En WordPress: *Properties → Sincronizar (Sheets)*, pegue los enlaces y pulse *Guardar y sincronizar ahora*.
3. A partir de ahí basta con editar la hoja. Para retirar una ficha, ponga *No* en *publicar* (las filas borradas no se eliminan de la web).

Columnas de **activos**: `referencia`, `publicar` (Sí/No), `tipo`, `titulo`, `zona`, `operacion`, `etiqueta`, `cifra1`…`cifra4`, `etiqueta1`…`etiqueta4`, `descripcion`, `documentacion` (separada por «;»), `fotos`, `destacar`, `desde`, `hasta`, `orden`.
Columnas de **oportunidades**: `referencia`, `publicar`, `estado`, `titulo`, `tipologia`, `zona`, `inversion`, `ticket`, `plazo`, `comprometido`, `cifra1`…`cifra4`, `etiqueta1`…`etiqueta4`, `descripcion`, `fotos`, `destacar`, `desde`, `hasta`, `orden`.

En `fotos` ponga enlaces de Drive (compartidos como «cualquiera con el enlace») separados por espacios: la primera es la imagen principal y el resto la galería. Se descargan una sola vez. **El enlace publicado es público**: ponga en esas pestañas solo datos de ficha ciega y guarde precios, propietarios y direcciones en otra pestaña que no publique.

## Contacto rápido, Análisis y actualidad, reseñas y SEO para IA (desde la versión 1.13)

- **Botones flotantes de llamada y WhatsApp** en todas las páginas, abajo a la izquierda. Se configuran en Apariencia → Personalizar → «NEXXUS · Contacto rápido, reseñas y SEO» (número de WhatsApp y mensaje inicial). Si hay Google Analytics o Tag Manager, cada clic se registra como evento `contact_click`.
- **Análisis y actualidad** (menú «Actualidad» del escritorio, dirección `/actualidad/`): artículos propios **sin fecha visible**. La fecha sí se declara a Google en los datos estructurados. En «Todos los artículos» aparece un botón para crear como **borrador** los tres artículos iniciales (Plan Estatal de Vivienda, financiación de la construcción industrializada y el ecosistema REMAGIN · NAVEXX · DS Consultores). Revíselos y pulse «Publicar». En cuanto haya uno publicado, aparece «Actualidad» en el menú y los tres últimos en la portada.
- **Preguntas frecuentes** en la portada, con datos estructurados FAQPage.
- **Reseñas de Google**: el bloque está oculto hasta que se rellenan el Place ID del Perfil de Empresa y una clave de la API de Places (New). Solo muestra reseñas reales, con su autor y la atribución a Google, y un botón «Déjenos su reseña».
- **Visibilidad en buscadores e IA**: datos estructurados de la empresa y de su responsable (ámbito España), `/llms.txt` con el resumen del sitio, mapa del sitio y permisos para asistentes de IA en `robots.txt`, e imagen corporativa al compartir enlaces (1200 × 630).
- Tras actualizar, vaya a Ajustes → Enlaces permanentes y pulse «Guardar» una vez, para activar `/actualidad/`. Después vacíe la caché del servidor.

## Ajustes de presentación (desde la versión 1.14)

- **Menú más corto**: Quiénes somos · Servicios · Proyectos · Club Deal · Properties · Actualidad · Contacto. Ya no desborda la pantalla en ningún tamaño.
- **Proyectos del ecosistema**: la portada muestra 6 y un botón «Ver los N proyectos» lleva al listado completo, con filtros, en `/proyectos/`. Los títulos escritos en MAYÚSCULAS se muestran con mayúscula inicial.
- **Pie legal**: solo Aviso legal, Política de privacidad y Política de cookies (si existe), una vez cada uno y en castellano.
- **Datos de contacto**: al instalar, «Josep M Gonzalez» pasa a «Josep M. González», «BDM» pasa a «Consultor Inmobiliario» y se corrige la coma del subtítulo de portada. Cualquier otro texto que haya escrito se respeta.
- **Retrato profesional**: nuevo hueco en Personalizar → NEXXUS · Imágenes. Se muestra en Contacto, en cada artículo y en los datos para Google.
- **Franja de «Quiénes somos»**: si la imagen mide menos de 1.200 px de ancho no se muestra, para evitar imágenes pixeladas.
- **Destacado flotante** más compacto. Se aparta al llegar a un formulario o al pie.
- **Solicitudes directas** (desde la 1.14.1): en la sección Contacto, enlaces a las páginas de formulario publicadas (estudio de proyecto, estudio de nave, vivienda o equipamiento municipal, busco un activo, vender o alquilar mi activo). Si una página no está publicada, su enlace no aparece.

## Antes de publicar

- **Textos legales.** Al activar el tema se crean dos páginas en **borrador**: «Aviso legal» y «Política de privacidad». Son un punto de partida con los datos del titular; revíselas con su asesor legal y publíquelas. En cuanto estén publicadas, el enlace aparece solo en el pie y en el formulario.
- **Envío de correo.** El formulario usa el correo de WordPress. Envíe una consulta de prueba; si no llega, pida a su proveedor de alojamiento que configure el envío (SMTP).

## Contenido de la página

Portada · Quiénes somos · El modelo (5 fases) · Líneas de negocio (A, B, C) · Ecosistema (5 partners) · Por qué NEXXUS · Cómo trabajamos · Contacto.

## Características

- Identidad corporativa: azul NEXXUS `#061D38`, azul tecnológico `#00AEEF`, plata `#C0C6D4`, tipografía Montserrat, logotipo en trazados vectoriales.
- Adaptada a móvil, tableta y ordenador.
- Sin plugins, sin cookies y sin llamadas a servicios externos (la tipografía va dentro del tema).
- Formulario de contacto propio, con protección básica contra envíos automáticos.

---

Josep M. González · Consultor Inmobiliario · +34 696 94 55 85

## Versión 1.15: posicionamiento en Google y en asistentes de IA

**Novedades**
- **Páginas de servicio** con dirección propia (`/servicios/…`): naves industriales llave en mano, edificación residencial en steel frame (LGSF), vivienda pública para ayuntamientos y consultoría de activos. Cada una incluye preguntas frecuentes (bloque «Detalles»), datos estructurados Service y FAQPage, obras de su línea y el formulario correspondiente. El menú «Servicios» lleva a `/servicios/` y cada línea de la portada enlaza a su página.
- **Página «Sobre Josep M. González»** (plantilla «Autor»), con datos ProfilePage. Los artículos y los datos estructurados apuntan a ella.
- **Encabezado principal** con palabras clave («Consultoría inmobiliaria y construcción industrializada»). El eslogan se mantiene con el mismo aspecto.
- **Una sola ficha de empresa**: el tema usa el mismo identificador que el plugin de SEO (`#organization`) y Google las fusiona.
- **Textos alternativos** automáticos en las imágenes (los de la biblioteca de medios o el título del contenido).
- **Activos sin fotografía** fuera del índice de Google (noindex, follow) hasta que tengan imágenes.
- `llms.txt` incluye los servicios y el perfil del autor.
- **Aviso en el escritorio** si existe un `robots.txt` físico que anula el del tema.

**Qué hacer tras instalar**
1. Ir a Ajustes > Enlaces permanentes y pulsar «Guardar». Después, vaciar la caché del hosting.
2. En el Escritorio, pulsar **«Crear páginas (borrador)»**. Revisar los 4 servicios en *Servicios* y publicarlos.
3. Completar los textos **[COMPLETAR…]** de la página «Sobre Josep M. González» y publicarla.
4. En Personalizar > NEXXUS · Contacto rápido, reseñas y SEO: añadir el perfil de LinkedIn en **«Perfiles personales del autor»**.
5. Añadir una imagen principal a cada servicio, si se dispone de ella.
6. En BeyondSEO:
   - Título de portada: «NEXXUS Advisor · Consultoría inmobiliaria y construcción industrializada».
   - Revisar el robots.txt: debe incluir `Sitemap: https://nexxusadvisor.com/sitemap.xml`.
   - Excluir del mapa del sitio los activos sin fotografía.

## Versión 1.16: rediseño más ligero y marca NAVEXX

**Qué cambia**

- **Portada en siete bloques:** foto de portada con un titular corto y botón, cifras, quiénes somos con las cinco fases, las cuatro líneas de negocio como tarjetas grandes con foto (01 a 04, consultoría primero), proyectos, ecosistema con acceso al Club Deal, y actualidad con contacto.
- **Estilo:** fondo blanco con detalles en plata. El azul noche queda para la cabecera, las cifras y el pie. Los titulares combinan Montserrat Light y ExtraBold.
- **Páginas propias:** *Ecosistema* (partners y ventajas), *Club Deal* (oportunidades y formulario de alta en `/club-deal/`) y *Preguntas frecuentes*. El tema crea automáticamente las páginas Ecosistema y Preguntas frecuentes al activarse.
- **Se elimina** la sección «Reglas entre partners».
- **Enlaces antiguos:** las direcciones como `/#preguntas-frecuentes` o `/#club-deal` llevan solas a la página nueva.
- **CUALIMETAL pasa a NAVEXX:** es un nombre comercial provisional para el especialista en naves de estructura metálica.
  - Al activar la versión, el tema renombra el partner y sustituye el nombre en los proyectos, artículos, servicios y páginas.
  - El artículo del ecosistema cambia de dirección y la antigua redirige sola.
  - Se retiran las cifras de CUALIMETAL (proyectos, países, sistemas, metros de luz), porque no deben atribuirse a otra marca.
  - Las imágenes que llevan «cualimetal» en el nombre del archivo dejan de mostrarse en la web.
- **Imágenes:** se asignan las fotos actuales de la biblioteca a la portada y a las cuatro líneas. Los valores anteriores quedan guardados como copia por si hay que volver atrás.

**Después de instalar**

1. Abra **Ajustes → Enlaces permanentes** y pulse **Guardar cambios**.
2. Vacíe la caché del hosting o del plugin de caché.
3. Revise las páginas *Ecosistema* y *Preguntas frecuentes* (menú **Páginas**).
4. En **Medios**, busque «cualimetal» y sustituya o borre esas imágenes. El escritorio muestra un aviso mientras queden.
5. Antes de usar NAVEXX de forma definitiva, compruebe la disponibilidad de la marca en la OEPM y del dominio.

## Versión 1.17: captación de propietarios («Valorar mi activo»)

- **Página nueva:** *Valorar o vender mi activo* (`/valorar-mi-activo/`). El tema la crea automáticamente al actualizar. Incluye:
  - tres pasos explicados;
  - un formulario con el tipo de activo, el municipio, la superficie, la situación, la renta y el plazo.
- **El correo que llega** lleva como asunto «Valoración: tipo de activo en municipio (nombre)», con todos los datos ordenados. Teléfono y municipio son obligatorios para poder devolver la llamada.
- **Dónde aparece el botón:**
  - en la portada, junto a «Hablemos de su proyecto»;
  - en un bloque nuevo bajo las cuatro líneas: «¿Tiene un activo?» y «¿Busca un activo?»;
  - en la página del servicio de consultoría, junto a «Busco un activo»;
  - en las solicitudes directas del contacto;
  - como enlace «Vender mi activo» del catálogo Properties, si no existe otra página para ello.
- **Medición:** el clic se registra como evento `valoracion` si tiene la medición activada.
- **Aviso legal:** el formulario indica que la valoración es orientativa y que no sustituye a una tasación oficial. Conviene que su asesor revise ese texto.

## Versión 1.18: protección contra robots y verificación del correo

**Nivel 1 · Filtro invisible en todos los formularios** (contacto, valoración, Club Deal, dossier y oportunidades)

- **Navegador real:** el envío solo se acepta si se hace desde un navegador, después de que la persona haya tocado la página y al menos 3 segundos después de abrirla. Los robots que envían formularios directamente se rechazan.
- **Correos falsos:** se rechazan los correos temporales (yopmail, mailinator, 10minutemail…) y los dominios que no pueden recibir correo.
- **Salvaguarda:** si el servidor no pudiera consultar los dominios, esa comprobación se omite y no se bloquea a nadie.
- **Sin coste para el visitante:** no usa servicios externos ni cookies, y no exige cambiar la política de privacidad.

**Nivel 2 · Verificación del correo con un clic**

- **Dossier de Properties e información de oportunidades:**
  - el interesado recibe el correo «Confirme su correo» con un enlace;
  - al abrirlo, pulsa **Confirmar mi correo**;
  - en ese momento le llega a usted la solicitud, con el asunto marcado con ✔ y la fecha y hora de la verificación;
  - el registro de *Solicitudes de dossier* queda marcado con ✔;
  - si no confirma en 48 horas, la solicitud no se tramita.
- **Contacto, valoración y Club Deal:**
  - la consulta le llega al momento, como antes;
  - el interesado recibe un acuse con un enlace de confirmación;
  - si lo pulsa, usted recibe el aviso «✔ Correo verificado».
- **Antivirus de correo:** la confirmación exige pulsar un botón en la web. Así, los antivirus que abren los enlaces de los correos no pueden confirmar por error.
- **Si falla el envío:** si el correo de confirmación no puede enviarse, la solicitud le llega igualmente, marcada como «⚠ Correo SIN verificar».
- **Desactivar:** en **Apariencia → Personalizar → NEXXUS · Contacto rápido, reseñas y SEO** puede desactivar la confirmación obligatoria.

**Recomendado:** los correos salen desde su WordPress. Si llegan a spam o no llegan, configure el envío autenticado (SMTP) con su cuenta de correo profesional, por ejemplo con el plugin *WP Mail SMTP*. Después, haga una prueba solicitando un dossier con su propio correo.
