<?php
/**
 * Página de servicio (/servicios/<nombre>/).
 *
 * @package Nexxus
 */

get_header();

while ( have_posts() ) :
	the_post();
	$nexxus_id     = get_the_ID();
	$nexxus_phone  = nexxus_opt( 'contact_phone' );
	$nexxus_letter = strtolower( (string) get_post_meta( $nexxus_id, '_nexxus_line', true ) );
	$nexxus_req    = nexxus_service_requests( $nexxus_letter );
	?>

	<article <?php post_class( 'pficha article service' ); ?>>
		<header class="phero<?php echo has_post_thumbnail() ? ' phero--photo' : ''; ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="phero__bg">
					<?php the_post_thumbnail( 'nexxus-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) ); ?>
				</figure>
			<?php endif; ?>
			<div class="wrap phero__in">
				<p class="phero__back"><a href="<?php echo esc_url( nexxus_services_url() ); ?>">Servicios</a></p>
				<p class="phero__tags">
					<?php if ( $nexxus_letter ) : ?>
						<span class="phero__line">Línea <?php echo esc_html( strtoupper( $nexxus_letter ) ); ?></span>
					<?php endif; ?>
					<span class="phero__line">Toda España</span>
				</p>
				<h1 class="article__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="phero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="wrap article__grid">
			<div class="entry__content project-body article__body">
				<?php the_content(); ?>
			</div>

			<aside class="article__side" aria-label="Contacto">
				<div class="article__cta">
					<p class="article__cta-t">¿Hablamos de su proyecto?</p>
					<p>Le preparamos una primera propuesta sin compromiso.</p>
					<?php foreach ( $nexxus_req as $nexxus_i => $nexxus_rq ) : ?>
						<a class="btn<?php echo $nexxus_i ? ' btn--line' : ''; ?>" href="<?php echo esc_url( $nexxus_rq['url'] ); ?>"<?php echo false !== strpos( $nexxus_rq['url'], 'valorar' ) ? ' data-nx-ev="valoracion"' : ''; ?>><?php echo esc_html( $nexxus_rq['label'] ); ?></a>
					<?php endforeach; ?>
					<a class="btn<?php echo $nexxus_req ? ' btn--line' : ''; ?>" href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>" data-nx-ev="llamada">Llamar ahora</a>
					<a class="btn btn--line" href="<?php echo esc_url( nexxus_whatsapp_url() ); ?>" target="_blank" rel="noopener" data-nx-ev="whatsapp">Escribir por WhatsApp</a>
					<a class="article__cta-link" href="<?php echo esc_url( nexxus_anchor( 'contacto' ) ); ?>">O envíenos una consulta</a>
				</div>
				<div class="author">
					<?php
					$nexxus_face = nexxus_portrait( 'author__photo' );
					echo $nexxus_face ? $nexxus_face : nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
					<p class="author__label">Su interlocutor</p>
					<p class="author__name"><a href="<?php echo esc_url( nexxus_author_url() ); ?>"><?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?></a></p>
					<p class="author__role"><?php echo esc_html( nexxus_opt( 'contact_role' ) ); ?> · NEXXUS Advisor</p>
				</div>
			</aside>
		</div>
	</article>

	<?php
	$nexxus_rel = array();
	if ( $nexxus_letter ) {
		$nexxus_rel = get_posts(
			array(
				'post_type'   => 'nexxus_proyecto',
				'post_status' => 'publish',
				'numberposts' => 3,
				'orderby'     => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
				'tax_query'   => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'nexxus_linea',
						'field'    => 'slug',
						'terms'    => 'linea-' . $nexxus_letter,
					),
				),
			)
		);
	}
	?>
	<?php if ( $nexxus_rel ) : ?>
		<section class="section" aria-labelledby="obras-t">
			<div class="wrap">
				<div class="section__head">
					<p class="eyebrow">Proyectos del ecosistema</p>
					<h2 id="obras-t">Obras de esta línea.</h2>
				</div>
				<div class="acards">
					<?php foreach ( $nexxus_rel as $nexxus_p ) : ?>
						<article class="acard">
							<a class="acard__img<?php echo has_post_thumbnail( $nexxus_p ) ? '' : ' acard__img--empty'; ?>" href="<?php echo esc_url( get_permalink( $nexxus_p ) ); ?>" tabindex="-1" aria-hidden="true">
								<?php echo has_post_thumbnail( $nexxus_p ) ? get_the_post_thumbnail( $nexxus_p, 'nexxus-card', array( 'loading' => 'lazy' ) ) : nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<h3><a href="<?php echo esc_url( get_permalink( $nexxus_p ) ); ?>"><?php echo esc_html( get_the_title( $nexxus_p ) ); ?></a></h3>
						</article>
					<?php endforeach; ?>
				</div>
				<p class="projects__more"><a class="btn btn--line" href="<?php echo esc_url( nexxus_projects_url() ); ?>">Ver todos los proyectos</a></p>
			</div>
		</section>
	<?php endif; ?>

	<?php $nexxus_others = wp_list_filter( nexxus_get_services(), array( 'ID' => $nexxus_id ), 'NOT' ); ?>
	<?php if ( $nexxus_others ) : ?>
		<section class="section section--tint" aria-labelledby="otros-t">
			<div class="wrap">
				<div class="section__head">
					<p class="eyebrow">Un solo interlocutor</p>
					<h2 id="otros-t">Otros servicios.</h2>
				</div>
				<div class="scards">
					<?php
					foreach ( $nexxus_others as $nexxus_s ) {
						echo nexxus_service_card( $nexxus_s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
