<?php
/**
 * Análisis y actualidad (/actualidad/).
 *
 * @package Nexxus
 */

get_header();

$nexxus_items = nexxus_get_articles( 60 );
?>

<header class="phero props-hero">
	<div class="wrap phero__in">
		<p class="phero__tags"><span class="phero__line">Análisis y actualidad</span></p>
		<h1>Vivienda, financiación e industrialización, explicadas.</h1>
		<p class="phero__lead">Análisis claros sobre el mercado inmobiliario, las ayudas públicas a la vivienda y la construcción industrializada en España, escritos por <?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?>, <?php echo esc_html( mb_strtolower( nexxus_opt( 'contact_role' ) ) ); ?>.</p>
	</div>
</header>

<section class="section" aria-label="Artículos">
	<div class="wrap">
		<?php if ( $nexxus_items ) : ?>
			<div class="acards">
				<?php
				foreach ( $nexxus_items as $nexxus_a ) {
					echo nexxus_article_card( $nexxus_a ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		<?php else : ?>
			<div class="props-empty">
				<?php echo nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p>Estamos preparando los primeros análisis.</p>
				<a class="btn" href="<?php echo esc_url( nexxus_anchor( 'contacto' ) ); ?>">Contactar</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
