<?php
/**
 * Template Name: Valorar o vender mi activo
 *
 * Página de captación de propietarios: valoración orientativa gratuita y venta o alquiler discretos.
 *
 * @package Nexxus
 */

get_header();

$nexxus_email = nexxus_opt( 'contact_email' );
$nexxus_phone = nexxus_opt( 'contact_phone' );
?>

<header class="phero props-hero">
	<div class="wrap phero__in">
		<p class="phero__tags"><span class="phero__line">Propietarios</span><span class="phero__line">Confidencial</span></p>
		<h1>¿Cuánto vale su activo?</h1>
		<p class="phero__lead">Le preparamos una valoración orientativa gratuita de su nave, local, oficina, edificio o suelo, y le proponemos la mejor forma de venderlo o alquilarlo sin publicarlo en portales.</p>
	</div>
</header>

<section class="section" aria-labelledby="val-pasos-t">
	<div class="wrap">
		<div class="hx-head">
			<div>
				<p class="kicker">Cómo funciona</p>
				<h2 class="display" id="val-pasos-t">Tres pasos, <b>sin compromiso.</b></h2>
			</div>
			<p>Trabajamos con datos de operaciones reales y con nuestra red de inversores y operadores. Usted decide en todo momento si sigue adelante.</p>
		</div>
		<ol class="hx-phases val-steps">
			<li>
				<h3>Nos cuenta su activo</h3>
				<p>Tipo, ubicación, superficie y situación actual. Le llevará dos minutos.</p>
			</li>
			<li>
				<h3>Lo analizamos</h3>
				<p>Estudiamos comparables, renta de mercado y demanda de compradores para su tipo de activo.</p>
			</li>
			<li>
				<h3>Le damos un rango de valor</h3>
				<p>Le llamamos con una horquilla orientativa y una estrategia de salida: venta, alquiler o Club Deal.</p>
			</li>
		</ol>
	</div>
</section>

<section class="section section--tint contact contact--light" id="valoracion" aria-labelledby="val-form-t">
	<div class="wrap contact__in">
		<div class="contact__info">
			<p class="kicker">Valoración gratuita</p>
			<h2 class="display" id="val-form-t">Solicite su <b>valoración.</b></h2>
			<p class="lead">Cuantos más datos nos dé, más precisa será la primera horquilla de valor.</p>
			<ul class="val-points">
				<li>Sin coste y sin compromiso de venta.</li>
				<li>Confidencial: no publicamos su activo sin su autorización.</li>
				<li>Respuesta personal, no automática.</li>
			</ul>
			<div class="contact__card">
				<p class="contact__label">Prefiere hablar directamente</p>
				<p class="contact__name"><?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?></p>
				<p class="contact__role"><?php echo esc_html( nexxus_opt( 'contact_role' ) ); ?> · NEXXUS Advisor</p>
				<div class="contact__links">
					<a class="contact__phone" href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>" data-nx-ev="llamada"><?php echo esc_html( $nexxus_phone ); ?></a>
				</div>
			</div>
		</div>

		<form class="contact__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nexxus_contact">
			<input type="hidden" name="formulario" value="valoracion">
			<input type="hidden" name="tipo" value="vender">
			<?php nexxus_form_notice(); ?>

			<fieldset class="field field--set">
				<legend>¿Qué desea hacer? <span aria-hidden="true">*</span></legend>
				<div class="val-choice">
					<?php foreach ( nexxus_valuation_operations() as $nexxus_k => $nexxus_v ) : ?>
						<label class="check"><input type="radio" name="operacion" value="<?php echo esc_attr( $nexxus_k ); ?>"<?php checked( 'valorar', $nexxus_k ); ?> required> <?php echo esc_html( $nexxus_v ); ?></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<div class="field field--half">
				<label for="vf-activo">Tipo de activo <span aria-hidden="true">*</span></label>
				<select id="vf-activo" name="activo" required>
					<?php foreach ( nexxus_valuation_assets() as $nexxus_k => $nexxus_v ) : ?>
						<option value="<?php echo esc_attr( $nexxus_k ); ?>"><?php echo esc_html( $nexxus_v ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field field--half">
				<label for="vf-municipio">Municipio <span aria-hidden="true">*</span></label>
				<input id="vf-municipio" name="municipio" type="text" autocomplete="address-level2" required>
			</div>
			<div class="field field--half">
				<label for="vf-superficie">Superficie aproximada (m²)</label>
				<input id="vf-superficie" name="superficie" type="text" inputmode="numeric">
			</div>
			<div class="field field--half">
				<label for="vf-situacion">Situación actual</label>
				<select id="vf-situacion" name="situacion">
					<?php foreach ( nexxus_valuation_status() as $nexxus_k => $nexxus_v ) : ?>
						<option value="<?php echo esc_attr( $nexxus_k ); ?>"><?php echo esc_html( $nexxus_v ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field field--half">
				<label for="vf-renta">Renta anual actual, si está alquilado (€)</label>
				<input id="vf-renta" name="renta" type="text" inputmode="numeric">
			</div>
			<div class="field field--half">
				<label for="vf-plazo">¿Cuándo le gustaría operar?</label>
				<select id="vf-plazo" name="plazo">
					<?php foreach ( nexxus_valuation_terms() as $nexxus_k => $nexxus_v ) : ?>
						<option value="<?php echo esc_attr( $nexxus_k ); ?>"><?php echo esc_html( $nexxus_v ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="vf-mensaje">Algo más que debamos saber</label>
				<textarea id="vf-mensaje" name="mensaje" rows="3"></textarea>
			</div>
			<div class="field">
				<label for="vf-nombre">Nombre y apellidos <span aria-hidden="true">*</span></label>
				<input id="vf-nombre" name="nombre" type="text" autocomplete="name" required>
			</div>
			<div class="field field--half">
				<label for="vf-email">Correo electrónico <span aria-hidden="true">*</span></label>
				<input id="vf-email" name="email" type="email" autocomplete="email" required>
			</div>
			<div class="field field--half">
				<label for="vf-telefono">Teléfono <span aria-hidden="true">*</span></label>
				<input id="vf-telefono" name="telefono" type="tel" autocomplete="tel" required>
			</div>
			<div class="field field--trap" aria-hidden="true">
				<label for="vf-web">No rellene este campo</label>
				<input id="vf-web" name="web" type="text" tabindex="-1" autocomplete="off">
			</div>
			<div class="field field--check">
				<input id="vf-privacidad" name="privacidad" type="checkbox" value="1" required>
				<label for="vf-privacidad">
					Acepto que NEXXUS Advisor trate mis datos para preparar la valoración y contactar conmigo.
					<?php if ( nexxus_privacy_url() ) : ?>
						<a href="<?php echo esc_url( nexxus_privacy_url() ); ?>">Política de privacidad</a>.
					<?php endif; ?>
				</label>
			</div>
			<p class="form-legal">La valoración es orientativa y no sustituye a una tasación oficial. Responsable: NEXXUS Advisor. Finalidad: atender su solicitud. Puede ejercer sus derechos de acceso, rectificación y supresión escribiendo a <?php echo esc_html( antispambot( $nexxus_email ) ); ?>.</p>
			<button class="btn" type="submit" data-nx-ev="valoracion">Solicitar valoración</button>
		</form>
	</div>
</section>

<?php
while ( have_posts() ) :
	the_post();
	if ( '' !== trim( get_the_content() ) ) :
		?>
		<section class="section">
			<div class="wrap entry__content project-body"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
