<?php
/**
 * Portada (v1.16): siete bloques. Ecosistema completo, Club Deal y Preguntas frecuentes tienen página propia.
 *
 * @package Nexxus
 */

get_header();

$nexxus_phone  = nexxus_opt( 'contact_phone' );
$nexxus_email  = nexxus_opt( 'contact_email' );
$nexxus_slides = nexxus_hero_slides();
$nexxus_hero   = $nexxus_slides ? $nexxus_slides[0] : '';
$nexxus_video  = nexxus_hero_video();
?>

<section class="hx-hero<?php echo ( $nexxus_hero || $nexxus_video ) ? ' hx-hero--photo' : ''; ?>" aria-labelledby="hero-t">
	<?php if ( $nexxus_video ) : ?>
		<div class="hx-hero__bg" aria-hidden="true">
			<video autoplay muted loop playsinline preload="metadata">
				<source src="<?php echo esc_url( $nexxus_video['url'] ); ?>" type="<?php echo esc_attr( $nexxus_video['type'] ); ?>">
			</video>
		</div>
		<button class="hero__pause" type="button" aria-pressed="false">Pausar vídeo</button>
	<?php elseif ( $nexxus_hero ) : ?>
		<figure class="hx-hero__bg" aria-hidden="true"><?php echo $nexxus_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
	<?php endif; ?>
	<div class="wrap hx-hero__in">
		<h1 class="kicker" id="hero-t">Consultoría inmobiliaria y construcción industrializada</h1>
		<p class="hx-hero__title display"><?php echo nexxus_display_title( nexxus_opt( 'hero_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<div class="hx-hero__actions">
			<a class="btn" href="#contacto">Hablemos de su proyecto</a>
			<?php if ( nexxus_template_page( 'template-valoracion.php' ) ) : ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( nexxus_valuation_url() ); ?>" data-nx-ev="valoracion">Valorar mi activo</a>
			<?php endif; ?>
			<a class="hx-hero__tel" href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>" data-nx-ev="llamada"><small>O llámenos</small><?php echo esc_html( $nexxus_phone ); ?></a>
		</div>
	</div>
</section>

<section class="stats" aria-label="NEXXUS Advisor en cifras">
	<div class="wrap">
		<dl class="stats__list">
			<?php foreach ( nexxus_stats() as $nexxus_st ) : ?>
				<div class="stat">
					<dt><span class="count" data-count="<?php echo esc_attr( $nexxus_st['n'] ); ?>" data-prefix="<?php echo esc_attr( $nexxus_st['pre'] ); ?>" data-suffix="<?php echo esc_attr( $nexxus_st['suf'] ); ?>"><?php echo esc_html( $nexxus_st['text'] ); ?></span></dt>
					<dd><?php echo esc_html( $nexxus_st['label'] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section class="section hx-about" id="quienes-somos" aria-labelledby="quienes-t">
	<div class="wrap">
		<div class="hx-about__in">
			<div class="reveal">
				<p class="kicker">Quiénes somos</p>
				<h2 class="display" id="quienes-t">El nodo entre el activo <b>y el sistema que lo construye.</b></h2>
			</div>
			<div class="hx-about__text reveal">
				<p class="hx-lead">NEXXUS Advisor coordina a cinco empresas especialistas en activos terciarios e industriales y en construcción industrializada.</p>
				<p>Promotores, inversores y administraciones trabajan con un único responsable durante todo el proyecto. Usted gana certeza de plazo, de coste y de resultado.</p>
				<p><a class="hx-link" href="<?php echo esc_url( nexxus_ecosystem_url() ); ?>">Conozca el ecosistema</a></p>
			</div>
		</div>
		<ol class="hx-phases" id="modelo" aria-label="Cómo trabajamos: las cinco fases del proyecto">
			<?php foreach ( nexxus_phases() as $nexxus_f ) : ?>
				<li class="reveal">
					<h3><?php echo esc_html( $nexxus_f[0] ); ?></h3>
					<p><?php echo esc_html( $nexxus_f[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="section section--tint" id="lineas" aria-labelledby="lineas-t">
	<div class="wrap">
		<div class="hx-head reveal">
			<div>
				<p class="kicker">Servicios</p>
				<h2 class="display" id="lineas-t">Cuatro líneas de negocio, <b>una sola marca.</b></h2>
			</div>
			<p>Cada línea la ejecuta el especialista adecuado, siempre bajo la coordinación de NEXXUS Advisor.</p>
		</div>
		<div class="hx-lines">
			<?php foreach ( nexxus_lines() as $nexxus_i => $nexxus_l ) : ?>
				<?php
				$nexxus_letter = strtolower( $nexxus_l['letter'] );
				$nexxus_url    = nexxus_service_url_for_line( $nexxus_letter );
				$nexxus_photo  = nexxus_img( 'img_linea_' . $nexxus_letter, 'nexxus-card', array( 'alt' => '' ) );
				?>
				<a class="hx-line reveal<?php echo $nexxus_photo ? '' : ' hx-line--art'; ?>" href="<?php echo esc_url( $nexxus_url ? $nexxus_url : '#contacto' ); ?>"<?php echo ( ! $nexxus_url && ! empty( $nexxus_l['cta'] ) ) ? ' data-tipo="' . esc_attr( $nexxus_l['cta'][1] ) . '"' : ''; ?>>
					<?php if ( $nexxus_photo ) : ?>
						<?php echo $nexxus_photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<span class="hx-line__art" aria-hidden="true"><?php echo nexxus_art_line( $nexxus_l['art'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<?php endif; ?>
					<span class="hx-line__in">
						<span class="hx-line__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $nexxus_i + 1 ) ); ?></span>
						<span class="hx-line__title"><?php echo esc_html( $nexxus_l['title'] ); ?></span>
						<span class="hx-line__text"><?php echo esc_html( nexxus_line_short( $nexxus_l['letter'] ) ); ?></span>
						<span class="hx-link"><?php echo $nexxus_url ? 'Ver el servicio' : 'Solicitar información'; ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
		$nexxus_val_on = (bool) nexxus_template_page( 'template-valoracion.php' );
		$nexxus_buy    = get_page_by_path( 'busco-activo' );
		$nexxus_cat_on = (bool) get_posts( array( 'post_type' => 'nexxus_activo', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $nexxus_cat_on ) {
			$nexxus_buy_url = nexxus_properties_url();
		} elseif ( $nexxus_buy && 'publish' === $nexxus_buy->post_status ) {
			$nexxus_buy_url = get_permalink( $nexxus_buy );
		} else {
			$nexxus_buy_url = '#contacto';
		}
		?>
		<?php if ( $nexxus_val_on ) : ?>
			<div class="hx-capture reveal" aria-label="Compra y venta de activos">
				<a class="hx-capture__item hx-capture__item--main" href="<?php echo esc_url( nexxus_valuation_url() ); ?>" data-nx-ev="valoracion">
					<span class="hx-capture__tag">Propietarios</span>
					<span class="hx-capture__title">¿Tiene un activo? <b>Le decimos cuánto vale.</b></span>
					<span class="hx-capture__text">Valoración orientativa gratuita y confidencial de naves, locales, oficinas, edificios y suelo. Venta o alquiler sin publicarlo en portales.</span>
					<span class="hx-link">Valorar mi activo</span>
				</a>
				<a class="hx-capture__item" href="<?php echo esc_url( $nexxus_buy_url ); ?>"<?php echo '#contacto' === $nexxus_buy_url ? ' data-tipo="terciario"' : ''; ?>>
					<span class="hx-capture__tag">Inversores y empresas</span>
					<span class="hx-capture__title">¿Busca un activo? <b>Se lo encontramos.</b></span>
					<span class="hx-capture__text">Suelo, naves y edificios para invertir o para su actividad, también fuera de mercado.</span>
					<span class="hx-link"><?php echo $nexxus_cat_on ? 'Ver activos disponibles' : 'Busco un activo'; ?></span>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_template_part( 'parts/projects', null, array( 'home' => true, 'tint' => false ) ); ?>

<section class="section section--tint" id="ecosistema" aria-labelledby="eco-t">
	<div class="wrap">
		<div class="hx-head reveal">
			<div>
				<p class="kicker">Ecosistema</p>
				<h2 class="display" id="eco-t">Cinco especialistas. <b>Una dirección.</b></h2>
			</div>
			<p>Cada partner mantiene su empresa y su equipo. NEXXUS Advisor aporta la dirección y la coordinación.</p>
		</div>
		<ul class="hx-eco reveal">
			<?php foreach ( nexxus_partners() as $nexxus_pt ) : ?>
				<li>
					<span class="hx-eco__mark"><?php echo nexxus_partner_mark( $nexxus_pt ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<small><?php echo esc_html( $nexxus_pt['kind'] ); ?></small>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="hx-eco__foot">
			<span>Funciones, servicios y experiencia de cada partner.</span>
			<a class="hx-link" href="<?php echo esc_url( nexxus_ecosystem_url() ); ?>">Ver el ecosistema</a>
		</div>

		<?php if ( get_theme_mod( 'nexxus_club_show', true ) ) : ?>
			<?php
			$nexxus_op     = function_exists( 'nexxus_get_opportunities' ) ? nexxus_get_opportunities( 1, true ) : array();
			$nexxus_op_img = ( $nexxus_op && has_post_thumbnail( $nexxus_op[0] ) ) ? get_the_post_thumbnail( $nexxus_op[0], 'nexxus-card', array( 'loading' => 'lazy', 'alt' => '' ) ) : '';
			?>
			<div class="hx-club reveal<?php echo $nexxus_op_img ? '' : ' hx-club--solo'; ?>" id="club">
				<?php if ( $nexxus_op_img ) : ?>
					<div class="hx-club__img"><?php echo $nexxus_op_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
				<div class="hx-club__in">
					<p class="kicker">Club Deal</p>
					<h2 class="display"><?php echo nexxus_display_title( nexxus_opt( 'club_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<p>Un grupo reducido de inversores participa en operaciones concretas, con el activo, el plan y los plazos sobre la mesa. Acceso privado.</p>
					<a class="btn" href="<?php echo esc_url( nexxus_opportunities_url() ); ?>">Ver oportunidades</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php $nexxus_news = nexxus_get_articles( 3 ); ?>
<?php if ( $nexxus_news ) : ?>
<section class="section" id="actualidad" aria-labelledby="actualidad-t">
	<div class="wrap">
		<div class="hx-head reveal">
			<div>
				<p class="kicker">Análisis y actualidad</p>
				<h2 class="display" id="actualidad-t">Vivienda, financiación e industrialización, <b>explicadas.</b></h2>
			</div>
			<p><a class="hx-link" href="<?php echo esc_url( nexxus_articles_url() ); ?>">Todos los análisis</a></p>
		</div>
		<div class="acards">
			<?php
			foreach ( $nexxus_news as $nexxus_a ) {
				echo nexxus_article_card( $nexxus_a ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php nexxus_reviews_section(); ?>

<section class="section contact contact--light" id="contacto" aria-labelledby="contacto-t">
	<div class="wrap contact__in">
		<div class="contact__info">
			<p class="kicker">Contacto</p>
			<h2 class="display" id="contacto-t">Hablemos de <b>su próximo activo.</b></h2>
			<p class="lead">Un suelo por desarrollar, una nave logística o un edificio de viviendas.</p>

			<div class="contact__card<?php echo nexxus_portrait() ? ' contact__card--photo' : ''; ?>">
				<?php echo nexxus_portrait( 'contact__portrait', 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p class="contact__name"><?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?></p>
				<p class="contact__role"><?php echo esc_html( nexxus_opt( 'contact_role' ) ); ?> · NEXXUS Advisor</p>
				<p class="contact__links">
					<a class="contact__phone" href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>" data-nx-ev="llamada"><?php echo esc_html( $nexxus_phone ); ?></a>
					<?php if ( $nexxus_email ) : ?>
						<a href="<?php echo esc_attr( 'mailto:' . antispambot( $nexxus_email ) ); ?>"><?php echo esc_html( antispambot( $nexxus_email ) ); ?></a>
					<?php endif; ?>
				</p>
			</div>

			<?php $nexxus_requests = nexxus_request_pages(); ?>
			<?php if ( $nexxus_requests ) : ?>
				<nav class="requests" aria-labelledby="requests-t">
					<p class="contact__label" id="requests-t">Solicitudes directas</p>
					<ul>
						<?php foreach ( $nexxus_requests as $nexxus_rq ) : ?>
							<li><a href="<?php echo esc_url( $nexxus_rq['url'] ); ?>"><strong><?php echo esc_html( $nexxus_rq['title'] ); ?></strong><span><?php echo esc_html( $nexxus_rq['text'] ); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>

		<form class="contact__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nexxus_contact">
			<?php nexxus_form_notice(); ?>

			<div class="field">
				<label for="cf-nombre">Nombre y apellidos <span aria-hidden="true">*</span></label>
				<input id="cf-nombre" name="nombre" type="text" autocomplete="name" required>
			</div>
			<div class="field">
				<label for="cf-empresa">Empresa u organismo</label>
				<input id="cf-empresa" name="empresa" type="text" autocomplete="organization">
			</div>
			<div class="field field--half">
				<label for="cf-email">Correo electrónico <span aria-hidden="true">*</span></label>
				<input id="cf-email" name="email" type="email" autocomplete="email" required>
			</div>
			<div class="field field--half">
				<label for="cf-telefono">Teléfono</label>
				<input id="cf-telefono" name="telefono" type="tel" autocomplete="tel">
			</div>
			<div class="field">
				<label for="cf-tipo">Tipo de proyecto</label>
				<select id="cf-tipo" name="tipo">
					<?php foreach ( nexxus_project_types() as $nexxus_k => $nexxus_v ) : ?>
						<option value="<?php echo esc_attr( $nexxus_k ); ?>"><?php echo esc_html( $nexxus_v ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="cf-mensaje">Cuéntenos su proyecto <span aria-hidden="true">*</span></label>
				<textarea id="cf-mensaje" name="mensaje" rows="5" required></textarea>
			</div>
			<div class="field field--trap" aria-hidden="true">
				<label for="cf-web">No rellene este campo</label>
				<input id="cf-web" name="web" type="text" tabindex="-1" autocomplete="off">
			</div>
			<div class="field field--check">
				<input id="cf-privacidad" name="privacidad" type="checkbox" value="1" required>
				<label for="cf-privacidad">
					Acepto que NEXXUS Advisor trate mis datos para responder a esta consulta.
					<?php if ( nexxus_privacy_url() ) : ?>
						<a href="<?php echo esc_url( nexxus_privacy_url() ); ?>">Política de privacidad</a>.
					<?php endif; ?>
				</label>
			</div>
			<p class="form-legal">Responsable: NEXXUS Advisor. Finalidad: atender su consulta. Puede ejercer sus derechos de acceso, rectificación y supresión escribiendo a <?php echo esc_html( antispambot( $nexxus_email ) ); ?>.</p>
			<button class="btn" type="submit">Enviar consulta</button>
		</form>
	</div>
</section>

<?php
get_footer();
