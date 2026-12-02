<?php
/**
 * NEXXUS Properties: ficha ciega de un activo y solicitud de dossier.
 *
 * @package Nexxus
 */

get_header();

while ( have_posts() ) :
	the_post();

	$nexxus_id   = get_the_ID();
	$nexxus_d    = nexxus_asset_data( get_post() );
	$nexxus_nda  = get_theme_mod( 'nexxus_props_nda_url', '' );
	$nexxus_txt  = nexxus_dossier_consent_texts();
	$nexxus_mail = nexxus_opt( 'contact_email' );
	?>

	<article <?php post_class( 'pficha aficha' ); ?>>
		<header class="phero<?php echo has_post_thumbnail() ? ' phero--photo' : ''; ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="phero__bg">
					<a class="zoom" href="<?php echo esc_url( get_the_post_thumbnail_url( $nexxus_id, 'full' ) ); ?>" data-caption="<?php echo esc_attr( get_the_title() ); ?>" aria-label="Ampliar imagen principal">
						<?php the_post_thumbnail( 'nexxus-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw', 'alt' => '' ) ); ?>
					</a>
				</figure>
			<?php endif; ?>
			<div class="wrap phero__in">
				<p class="phero__back"><a href="<?php echo esc_url( nexxus_properties_url() ); ?>">Todos los activos</a></p>
				<p class="phero__tags">
					<?php if ( $nexxus_d['type'] ) : ?>
						<span class="project__status"><?php echo esc_html( $nexxus_d['type']->name ); ?></span>
					<?php endif; ?>
					<?php if ( $nexxus_d['etiqueta'] ) : ?>
						<span class="phero__line"><?php echo esc_html( $nexxus_d['etiqueta'] ); ?></span>
					<?php endif; ?>
					<span class="phero__line">Fuera de mercado</span>
				</p>
				<h1><?php the_title(); ?></h1>
				<p class="phero__lead"><?php echo esc_html( implode( ' · ', array_filter( array( $nexxus_d['zona'], $nexxus_d['referencia'] ? 'Ref. ' . $nexxus_d['referencia'] : '' ) ) ) ); ?></p>
			</div>
		</header>

		<?php if ( $nexxus_d['figures'] ) : ?>
			<div class="afigs-band">
				<dl class="wrap afigs">
					<?php foreach ( $nexxus_d['figures'] as $nexxus_f ) : ?>
						<div>
							<dd><?php echo esc_html( $nexxus_f[0] ); ?></dd>
							<dt><?php echo esc_html( $nexxus_f[1] ); ?></dt>
						</div>
					<?php endforeach; ?>
					<div>
						<dd>A consultar</dd>
						<dt>Precio</dt>
					</div>
				</dl>
			</div>
		<?php endif; ?>

		<div class="wrap aficha__grid">
			<div class="aficha__main">
				<?php if ( $nexxus_d['operacion'] ) : ?>
					<p class="eyebrow">Operación: <?php echo esc_html( $nexxus_d['operacion'] ); ?></p>
				<?php endif; ?>
				<div class="entry__content project-body">
					<?php the_content(); ?>
				</div>

				<?php $nexxus_gal = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( get_the_ID(), '_nexxus_a_galeria', true ) ) ) ); ?>
				<?php if ( $nexxus_gal ) : ?>
					<div class="opgal">
						<?php foreach ( $nexxus_gal as $nexxus_img ) : ?>
							<a class="zoom" href="<?php echo esc_url( wp_get_attachment_image_url( $nexxus_img, 'full' ) ); ?>" data-caption="<?php echo esc_attr( get_the_title() ); ?>" aria-label="Ampliar imagen">
								<?php echo wp_get_attachment_image( $nexxus_img, 'nexxus-card', false, array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $nexxus_d['docs'] ) : ?>
					<div class="adocs">
						<h2 class="adocs__t">Documentación disponible tras la NDA</h2>
						<ul>
							<?php foreach ( $nexxus_d['docs'] as $nexxus_doc ) : ?>
								<li><?php echo esc_html( $nexxus_doc ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<p class="anote">Ficha ciega: la ubicación exacta, el precio y la identidad de la propiedad se facilitan únicamente en el dossier, a inversores validados que hayan aceptado el acuerdo de confidencialidad. La información tiene carácter orientativo y no constituye oferta vinculante.</p>
			</div>

			<aside class="aficha__side" id="solicitar" aria-labelledby="solicitar-t">
				<form class="contact__form dossier__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="nexxus_dossier">
					<input type="hidden" name="activo" value="<?php echo esc_attr( $nexxus_id ); ?>">
					<h2 class="club__form-title" id="solicitar-t">Solicitar dossier</h2>
					<p class="dossier__intro">Rellene sus datos y acepte el acuerdo de confidencialidad. Validaremos su perfil y le enviaremos el dossier por correo.</p>
					<?php nexxus_dossier_notice(); ?>

					<div class="field">
						<label for="df-nombre">Nombre y apellidos <span aria-hidden="true">*</span></label>
						<input id="df-nombre" name="nombre" type="text" autocomplete="name" required>
					</div>
					<div class="field">
						<label for="df-empresa">Empresa o vehículo inversor</label>
						<input id="df-empresa" name="empresa" type="text" autocomplete="organization">
					</div>
					<div class="field">
						<label for="df-email">Correo electrónico <span aria-hidden="true">*</span></label>
						<input id="df-email" name="email" type="email" autocomplete="email" required>
					</div>
					<div class="field">
						<label for="df-telefono">Teléfono</label>
						<input id="df-telefono" name="telefono" type="tel" autocomplete="tel">
					</div>
					<div class="field">
						<label for="df-perfil">Perfil</label>
						<select id="df-perfil" name="perfil">
							<option value="">Seleccione…</option>
							<?php foreach ( nexxus_dossier_profiles() as $nexxus_k => $nexxus_v ) : ?>
								<option value="<?php echo esc_attr( $nexxus_k ); ?>"><?php echo esc_html( $nexxus_v ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="field">
						<label for="df-criterio">Criterio de inversión (opcional)</label>
						<textarea id="df-criterio" name="criterio" rows="3" placeholder="Tipo de activo, zona, ticket…"></textarea>
					</div>
					<div class="field field--trap" aria-hidden="true">
						<label for="df-web">No rellene este campo</label>
						<input id="df-web" name="web" type="text" tabindex="-1" autocomplete="off">
					</div>
					<div class="field field--check">
						<input id="df-nda" name="nda" type="checkbox" value="1" required>
						<label for="df-nda">
							<?php echo esc_html( $nexxus_txt['nda'] ); ?>
							<?php if ( $nexxus_nda ) : ?>
								<a href="<?php echo esc_url( $nexxus_nda ); ?>" target="_blank" rel="noopener">Leer el acuerdo</a>.
							<?php endif; ?>
							<span aria-hidden="true">*</span>
						</label>
					</div>
					<div class="field field--check">
						<input id="df-privacidad" name="privacidad" type="checkbox" value="1" required>
						<label for="df-privacidad">
							<?php echo esc_html( $nexxus_txt['privacy'] ); ?>
							<?php if ( nexxus_privacy_url() ) : ?>
								<a href="<?php echo esc_url( nexxus_privacy_url() ); ?>">Política de privacidad</a>.
							<?php endif; ?>
							<span aria-hidden="true">*</span>
						</label>
					</div>
					<div class="field field--check">
						<input id="df-comunicaciones" name="comunicaciones" type="checkbox" value="1">
						<label for="df-comunicaciones"><?php echo esc_html( $nexxus_txt['marketing'] ); ?> (Opcional)</label>
					</div>
					<p class="form-legal">Responsable: NEXXUS Advisor. Finalidad: gestionar su solicitud de dossier y, solo si lo ha marcado, enviarle otras oportunidades. Puede ejercer sus derechos de acceso, rectificación y supresión escribiendo a <?php echo esc_html( antispambot( $nexxus_mail ) ); ?>.</p>
					<button class="btn" type="submit">Solicitar dossier</button>
				</form>
			</aside>
		</div>
	</article>

	<?php
	$nexxus_others = array_slice(
		array_filter(
			nexxus_get_assets( 4 ),
			function ( $p ) use ( $nexxus_id ) {
				return $p->ID !== $nexxus_id;
			}
		),
		0,
		3
	);
	?>
	<?php if ( $nexxus_others ) : ?>
		<section class="section section--tint" aria-labelledby="otros-t">
			<div class="wrap">
				<div class="section__head section__head--row">
					<div>
						<p class="eyebrow">NEXXUS Properties</p>
						<h2 id="otros-t">Otros activos.</h2>
					</div>
					<a class="btn btn--sm" href="<?php echo esc_url( nexxus_properties_url() ); ?>">Ver el catálogo</a>
				</div>
				<div class="assets">
					<?php foreach ( $nexxus_others as $nexxus_a ) : ?>
						<?php $nexxus_od = nexxus_asset_data( $nexxus_a ); ?>
						<article class="asset">
							<a class="asset__img<?php echo has_post_thumbnail( $nexxus_a ) ? '' : ' asset__img--empty asset__img--' . esc_attr( $nexxus_od['type'] ? $nexxus_od['type']->slug : 'x' ); ?>" href="<?php echo esc_url( get_permalink( $nexxus_a ) ); ?>" tabindex="-1" aria-hidden="true">
								<?php if ( has_post_thumbnail( $nexxus_a ) ) : ?>
									<?php echo get_the_post_thumbnail( $nexxus_a, 'nexxus-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
								<?php else : ?>
									<?php echo nexxus_asset_placeholder( $nexxus_od ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php endif; ?>
								<?php if ( $nexxus_od['type'] ) : ?>
									<span class="asset__type"><?php echo esc_html( $nexxus_od['type']->name ); ?></span>
								<?php endif; ?>
							</a>
							<p class="asset__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $nexxus_od['zona'], $nexxus_od['referencia'] ) ) ) ); ?></p>
							<h3><a class="project__link" href="<?php echo esc_url( get_permalink( $nexxus_a ) ); ?>"><?php echo esc_html( get_the_title( $nexxus_a ) ); ?></a></h3>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
