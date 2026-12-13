<?php
/**
 * Club Deal: ficha de una oportunidad y solicitud de información.
 *
 * @package Nexxus
 */

get_header();

while ( have_posts() ) :
	the_post();

	$nexxus_id   = get_the_ID();
	$nexxus_d    = nexxus_op_data( get_post() );
	$nexxus_txt  = nexxus_op_consent_texts();
	$nexxus_mail = nexxus_opt( 'contact_email' );
	$nexxus_open = 'cerrada' !== $nexxus_d['estado'];
	?>

	<article <?php post_class( 'pficha aficha' ); ?>>
		<header class="phero<?php echo has_post_thumbnail() ? ' phero--photo' : ''; ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="phero__bg">
					<a class="zoom" href="<?php echo esc_url( get_the_post_thumbnail_url( $nexxus_id, 'full' ) ); ?>" data-caption="<?php echo esc_attr( get_the_title() . ' · Imagen virtual, sin carácter contractual' ); ?>" aria-label="Ampliar imagen principal">
						<?php the_post_thumbnail( 'nexxus-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw', 'alt' => '' ) ); ?>
					</a>
				</figure>
			<?php endif; ?>
			<div class="wrap phero__in">
				<p class="phero__back"><a href="<?php echo esc_url( nexxus_opportunities_url() ); ?>">Todas las oportunidades</a></p>
				<p class="phero__tags">
					<span class="project__status"><?php echo esc_html( $nexxus_d['estado_tx'] ); ?></span>
					<span class="phero__line">Club Deal</span>
					<?php if ( $nexxus_d['tipologia'] ) : ?>
						<span class="phero__line"><?php echo esc_html( $nexxus_d['tipologia'] ); ?></span>
					<?php endif; ?>
				</p>
				<h1><?php the_title(); ?></h1>
				<p class="phero__lead"><?php echo esc_html( implode( ' · ', array_filter( array( $nexxus_d['zona'], $nexxus_d['referencia'] ? 'Ref. ' . $nexxus_d['referencia'] : '' ) ) ) ); ?></p>
			</div>
		</header>

		<div class="afigs-band">
			<dl class="wrap afigs">
				<?php foreach ( $nexxus_d['figures'] as $nexxus_f ) : ?>
					<div>
						<dd><?php echo esc_html( $nexxus_f[0] ); ?></dd>
						<dt><?php echo esc_html( $nexxus_f[1] ); ?></dt>
					</div>
				<?php endforeach; ?>
				<div>
					<dd><?php echo esc_html( $nexxus_d['ticket'] ? $nexxus_d['ticket'] : 'A consultar' ); ?></dd>
					<dt>Ticket mínimo</dt>
				</div>
			</dl>
		</div>

		<div class="wrap aficha__grid">
			<div class="aficha__main">
				<dl class="opterms">
					<div><dt>Inversión total</dt><dd><?php echo esc_html( $nexxus_d['inversion'] ? $nexxus_d['inversion'] : 'A consultar' ); ?></dd></div>
					<div><dt>Plazo previsto</dt><dd><?php echo esc_html( $nexxus_d['plazo'] ? $nexxus_d['plazo'] : 'A consultar' ); ?></dd></div>
					<div><dt>Rentabilidad objetivo</dt><dd>Para inversores validados</dd></div>
				</dl>
				<?php if ( null !== $nexxus_d['pct'] ) : ?>
					<div class="opprog">
						<p><strong><?php echo esc_html( $nexxus_d['pct'] ); ?> %</strong> del capital comprometido</p>
						<div class="opbar" aria-hidden="true"><span style="width:<?php echo esc_attr( $nexxus_d['pct'] ); ?>%"></span></div>
					</div>
				<?php endif; ?>

				<div class="entry__content project-body">
					<?php the_content(); ?>
				</div>

				<?php if ( $nexxus_d['galeria'] ) : ?>
					<div class="opgal">
						<?php foreach ( $nexxus_d['galeria'] as $nexxus_img ) : ?>
							<a class="zoom" href="<?php echo esc_url( wp_get_attachment_image_url( $nexxus_img, 'full' ) ); ?>" data-caption="<?php echo esc_attr( get_the_title() . ' · Imagen virtual, sin carácter contractual' ); ?>" aria-label="Ampliar imagen">
								<?php echo wp_get_attachment_image( $nexxus_img, 'nexxus-card', false, array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<p class="anote">Las imágenes son recreaciones virtuales sin carácter contractual. Esta ficha tiene carácter informativo y no constituye una oferta pública de inversión, una recomendación ni asesoramiento financiero. Las condiciones de la operación se facilitan de forma privada a inversores validados. Toda inversión inmobiliaria conlleva riesgo, incluida la pérdida del capital.</p>
			</div>

			<aside class="aficha__side" id="solicitar" aria-labelledby="solicitar-t">
				<form class="contact__form dossier__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="nexxus_op_request">
					<input type="hidden" name="oportunidad" value="<?php echo esc_attr( $nexxus_id ); ?>">
					<h2 class="club__form-title" id="solicitar-t"><?php echo $nexxus_open ? 'Solicitar información' : 'Operación cerrada'; ?></h2>
					<p class="dossier__intro">
						<?php echo $nexxus_open ? 'Déjenos sus datos. Validaremos su perfil y le enviaremos las condiciones de la operación.' : 'Esta operación ya no admite inversores. Déjenos sus datos y le avisaremos de las próximas.'; ?>
					</p>
					<?php nexxus_dossier_notice( 'club' ); ?>

					<div class="field">
						<label for="op-nombre">Nombre y apellidos <span aria-hidden="true">*</span></label>
						<input id="op-nombre" name="nombre" type="text" autocomplete="name" required>
					</div>
					<div class="field">
						<label for="op-empresa">Empresa o vehículo inversor</label>
						<input id="op-empresa" name="empresa" type="text" autocomplete="organization">
					</div>
					<div class="field">
						<label for="op-email">Correo electrónico <span aria-hidden="true">*</span></label>
						<input id="op-email" name="email" type="email" autocomplete="email" required>
					</div>
					<div class="field">
						<label for="op-telefono">Teléfono</label>
						<input id="op-telefono" name="telefono" type="tel" autocomplete="tel">
					</div>
					<div class="field">
						<label for="op-perfil">Perfil</label>
						<select id="op-perfil" name="perfil">
							<option value="">Seleccione…</option>
							<?php foreach ( nexxus_dossier_profiles() as $nexxus_k => $nexxus_v ) : ?>
								<option value="<?php echo esc_attr( $nexxus_k ); ?>"><?php echo esc_html( $nexxus_v ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field">
						<label for="op-importe">Importe orientativo</label>
						<select id="op-importe" name="importe">
							<?php foreach ( nexxus_op_amounts() as $nexxus_k => $nexxus_v ) : ?>
								<option value="<?php echo esc_attr( $nexxus_k ); ?>"><?php echo esc_html( $nexxus_v ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field">
						<label for="op-mensaje">Comentarios (opcional)</label>
						<textarea id="op-mensaje" name="mensaje" rows="3"></textarea>
					</div>
					<div class="field field--trap" aria-hidden="true">
						<label for="op-web">No rellene este campo</label>
						<input id="op-web" name="web" type="text" tabindex="-1" autocomplete="off">
					</div>
					<div class="field field--check">
						<input id="op-riesgo" name="riesgo" type="checkbox" value="1" required>
						<label for="op-riesgo"><?php echo esc_html( $nexxus_txt['risk'] ); ?> <span aria-hidden="true">*</span></label>
					</div>
					<div class="field field--check">
						<input id="op-privacidad" name="privacidad" type="checkbox" value="1" required>
						<label for="op-privacidad">
							<?php echo esc_html( $nexxus_txt['privacy'] ); ?>
							<?php if ( nexxus_privacy_url() ) : ?>
								<a href="<?php echo esc_url( nexxus_privacy_url() ); ?>">Política de privacidad</a>.
							<?php endif; ?>
							<span aria-hidden="true">*</span>
						</label>
					</div>
					<div class="field field--check">
						<input id="op-comunicaciones" name="comunicaciones" type="checkbox" value="1">
						<label for="op-comunicaciones"><?php echo esc_html( $nexxus_txt['marketing'] ); ?> (Opcional)</label>
					</div>
					<p class="form-legal">Responsable: NEXXUS Advisor. Finalidad: atender su solicitud y, solo si lo ha marcado, enviarle otras oportunidades. Puede ejercer sus derechos de acceso, rectificación y supresión escribiendo a <?php echo esc_html( antispambot( $nexxus_mail ) ); ?>.</p>
					<button class="btn" type="submit"><?php echo $nexxus_open ? 'Solicitar información' : 'Avisarme de próximas operaciones'; ?></button>
				</form>
			</aside>
		</div>
	</article>

	<?php
	$nexxus_others = array_slice(
		array_filter(
			nexxus_get_opportunities( 4, true ),
			function ( $p ) use ( $nexxus_id ) {
				return $p->ID !== $nexxus_id;
			}
		),
		0,
		3
	);
	?>
	<?php if ( $nexxus_others ) : ?>
		<section class="section section--tint" aria-labelledby="otras-t">
			<div class="wrap">
				<div class="section__head section__head--row">
					<div>
						<p class="eyebrow">Club Deal</p>
						<h2 id="otras-t">Otras oportunidades.</h2>
					</div>
					<a class="btn btn--sm" href="<?php echo esc_url( nexxus_opportunities_url() ); ?>">Ver todas</a>
				</div>
				<div class="assets">
					<?php
					foreach ( $nexxus_others as $nexxus_o ) {
						echo nexxus_op_card( $nexxus_o ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
