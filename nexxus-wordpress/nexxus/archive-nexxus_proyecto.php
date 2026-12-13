<?php
/**
 * Proyectos del ecosistema (/proyectos/).
 *
 * @package Nexxus
 */

get_header();
?>

<header class="phero props-hero">
	<div class="wrap phero__in">
		<p class="phero__tags"><span class="phero__line">Proyectos del ecosistema</span></p>
		<h1>Obras ejecutadas y en proceso.</h1>
		<p class="phero__lead">Edificación residencial en altura, naves industriales y equipamientos realizados por los partners de NEXXUS Advisor con los sistemas industrializados que coordinamos.</p>
	</div>
</header>

<?php get_template_part( 'parts/projects', null, array( 'home' => false ) ); ?>

<?php
get_footer();
