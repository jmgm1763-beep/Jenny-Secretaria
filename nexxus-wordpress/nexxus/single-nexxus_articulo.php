<?php
/**
 * Artículo de «Análisis y actualidad». Sin fecha visible.
 *
 * @package Nexxus
 */

get_header();

while ( have_posts() ) :
	the_post();
	$nexxus_id    = get_the_ID();
	$nexxus_phone = nexxus_opt( 'contact_phone' );
	?>

	<article <?php post_class( 'pficha article' ); ?>>
		<header class="phero<?php echo has_post_thumbnail() ? ' phero--photo' : ''; ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="phero__bg">
					<?php the_post_thumbnail( 'nexxus-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) ); ?>
				</figure>
			<?php endif; ?>
			<div class="wrap phero__in">
				<p class="phero__back"><a href="<?php echo esc_url( nexxus_articles_url() ); ?>">Análisis y actualidad</a></p>
				<p class="phero__tags">
					<span class="phero__line">Análisis</span>
					<span class="phero__line"><?php echo esc_html( nexxus_reading_time( $nexxus_id ) ); ?> min de lectura</span>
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

			<aside class="article__side" aria-label="Autor y contacto">
				<div class="author">
					<?php
					$nexxus_face = nexxus_portrait( 'author__photo' );
					echo $nexxus_face ? $nexxus_face : nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
					<p class="author__label">Sobre el autor</p>
					<p class="author__name"><a href="<?php echo esc_url( nexxus_author_url() ); ?>" rel="author"><?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?></a></p>
					<p class="author__role"><?php echo esc_html( nexxus_opt( 'contact_role' ) ); ?> · NEXXUS Advisor</p>
					<p class="author__bio"><?php echo esc_html( nexxus_author_bio() ); ?></p>
				</div>
				<div class="article__cta">
					<p class="article__cta-t">¿Tiene un proyecto?</p>
					<p>Le ayudamos a valorarlo sin compromiso.</p>
					<a class="btn" href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>" data-nx-ev="llamada">Llamar ahora</a>
					<a class="btn btn--line" href="<?php echo esc_url( nexxus_whatsapp_url() ); ?>" target="_blank" rel="noopener" data-nx-ev="whatsapp">Escribir por WhatsApp</a>
					<a class="article__cta-link" href="<?php echo esc_url( nexxus_anchor( 'contacto' ) ); ?>">O envíenos una consulta</a>
				</div>
			</aside>
		</div>
	</article>

	<?php $nexxus_more = nexxus_get_articles( 3, $nexxus_id ); ?>
	<?php if ( $nexxus_more ) : ?>
		<section class="section section--tint" aria-labelledby="mas-t">
			<div class="wrap">
				<div class="section__head">
					<p class="eyebrow">Siga leyendo</p>
					<h2 id="mas-t">Más análisis.</h2>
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
