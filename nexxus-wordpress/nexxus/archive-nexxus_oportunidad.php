<?php
/**
 * Club Deal: oportunidades de inversión (/club-deal/).
 *
 * @package Nexxus
 */

get_header();

$nexxus_ops = nexxus_get_opportunities( 60 );
$nexxus_open = count(
	array_filter(
		$nexxus_ops,
		function ( $p ) {
			return 'cerrada' !== get_post_meta( $p->ID, '_nexxus_o_estado', true );
		}
	)
);
?>

<header class="phero props-hero">
	<div class="wrap phero__in">
		<p class="phero__tags"><span class="phero__line">Club Deal Inmobiliario</span></p>
		<h1>Oportunidades de inversión.</h1>
		<p class="phero__lead">Operaciones seleccionadas en las que un grupo reducido de inversores participa junto a NEXXUS. Cada ficha muestra el proyecto; las condiciones económicas y la documentación se facilitan a inversores validados.</p>
		<ol class="props-steps" aria-label="Cómo funciona">
			<li><span>01</span> Elija una oportunidad</li>
			<li><span>02</span> Solicite información</li>
			<li><span>03</span> Validamos su perfil y le enviamos las condiciones</li>
		</ol>
	</div>
</header>

<section class="section props" id="oportunidades" aria-labelledby="ops-t">
	<div class="wrap">
		<div class="section__head">
			<p class="eyebrow">Club Deal</p>
			<h2 id="ops-t">
				<?php
				if ( ! $nexxus_ops ) {
					echo 'Próximamente.';
				} else {
					echo esc_html( $nexxus_open . ( 1 === $nexxus_open ? ' oportunidad abierta.' : ' oportunidades abiertas.' ) );
				}
				?>
			</h2>
		</div>

		<?php if ( $nexxus_ops ) : ?>
			<div class="assets">
				<?php
				foreach ( $nexxus_ops as $nexxus_op ) {
					echo nexxus_op_card( $nexxus_op ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		<?php else : ?>
			<div class="props-empty">
				<?php echo nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p>Estamos preparando las próximas operaciones. Déjenos sus datos y le avisaremos cuando se abra una.</p>
				<a class="btn" href="#club-deal">Quiero recibir oportunidades</a>
			</div>
		<?php endif; ?>

		<p class="club__legal club__legal--light"><?php echo esc_html( nexxus_opt( 'club_legal' ) ); ?></p>
	</div>
</section>

<?php
if ( get_theme_mod( 'nexxus_club_show', true ) ) {
	get_template_part( 'parts/club', null, array( 'ops' => false ) );
}
get_footer();
