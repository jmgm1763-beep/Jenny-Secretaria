<?php
/**
 * Template Name: Ecosistema
 *
 * Los cinco partners de NEXXUS Advisor y lo que gana el cliente.
 *
 * @package Nexxus
 */

get_header();
?>

<header class="phero props-hero">
	<div class="wrap phero__in">
		<p class="phero__tags"><span class="phero__line">Ecosistema NEXXUS</span></p>
		<h1>El ecosistema NEXXUS.</h1>
		<p class="phero__lead">Cada partner mantiene su empresa, su equipo y su experiencia. NEXXUS Advisor aporta la dirección estratégica, la captación de oportunidades y la coordinación entre todos ellos.</p>
	</div>
</header>

<?php
get_template_part( 'parts/ecosystem' );
get_template_part( 'parts/advantages' );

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
?>

<section class="section cta-band">
	<div class="wrap cta-band__in">
		<h2 class="display">¿Tiene un proyecto? <b>Hablemos.</b></h2>
		<a class="btn" href="<?php echo esc_url( nexxus_anchor( 'contacto' ) ); ?>">Contactar</a>
	</div>
</section>

<?php
get_footer();
