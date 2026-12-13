<?php
/**
 * Template Name: Autor (Sobre Josep M. González)
 *
 * Página de perfil del consultor: refuerza la autoría de los artículos ante Google y los asistentes de IA.
 *
 * @package Nexxus
 */

get_header();

while ( have_posts() ) :
	the_post();
	$nexxus_phone = nexxus_opt( 'contact_phone' );
	$nexxus_same  = nexxus_author_same_as();
	?>

	<article <?php post_class( 'pficha article profile' ); ?>>
		<header class="phero">
			<div class="wrap phero__in profile__head">
				<div>
					<p class="phero__tags"><span class="phero__line"><?php echo esc_html( nexxus_opt( 'contact_role' ) ); ?></span><span class="phero__line">NEXXUS Advisor</span></p>
					<h1 class="article__title"><?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="phero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
				<?php echo nexxus_portrait( 'profile__photo', 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</header>

		<div class="wrap article__grid">
			<div class="entry__content project-body article__body">
				<?php the_content(); ?>
			</div>

			<aside class="article__side" aria-label="Contacto">
				<div class="article__cta">
					<p class="article__cta-t">Contacto directo</p>
					<a class="btn" href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>" data-nx-ev="llamada">Llamar ahora</a>
					<a class="btn btn--line" href="<?php echo esc_url( nexxus_whatsapp_url() ); ?>" target="_blank" rel="noopener" data-nx-ev="whatsapp">Escribir por WhatsApp</a>
					<?php foreach ( $nexxus_same as $nexxus_u ) : ?>
						<a class="article__cta-link" href="<?php echo esc_url( $nexxus_u ); ?>" target="_blank" rel="noopener me"><?php echo esc_html( false !== stripos( $nexxus_u, 'linkedin' ) ? 'Perfil en LinkedIn' : wp_parse_url( $nexxus_u, PHP_URL_HOST ) ); ?></a>
					<?php endforeach; ?>
				</div>
			</aside>
		</div>
	</article>

	<?php $nexxus_services = nexxus_get_services(); ?>
	<?php if ( $nexxus_services ) : ?>
		<section class="section section--tint" aria-labelledby="esp-t">
			<div class="wrap">
				<div class="section__head">
					<p class="eyebrow">Especialidades</p>
					<h2 id="esp-t">En qué puedo ayudarle.</h2>
				</div>
				<div class="scards">
					<?php
					foreach ( $nexxus_services as $nexxus_s ) {
						echo nexxus_service_card( $nexxus_s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $nexxus_more = nexxus_get_articles( 6 ); ?>
	<?php if ( $nexxus_more ) : ?>
		<section class="section" aria-labelledby="art-t">
			<div class="wrap">
				<div class="section__head">
					<p class="eyebrow">Análisis y actualidad</p>
					<h2 id="art-t">Artículos firmados.</h2>
				</div>
				<div class="acards">
					<?php
					foreach ( $nexxus_more as $nexxus_a ) {
						echo nexxus_article_card( $nexxus_a ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
