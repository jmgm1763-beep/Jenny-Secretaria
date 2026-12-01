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
