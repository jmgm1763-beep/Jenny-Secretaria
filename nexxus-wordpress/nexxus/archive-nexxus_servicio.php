<?php
/**
 * Listado de servicios (/servicios/).
 *
 * @package Nexxus
 */

get_header();
$nexxus_services = nexxus_get_services();
?>

<header class="phero props-hero">
	<div class="wrap phero__in">
		<p class="phero__tags"><span class="phero__line">Servicios</span><span class="phero__line">Toda España</span></p>
		<h1>Consultoría inmobiliaria y construcción industrializada.</h1>
		<p class="phero__lead">Cuatro líneas de negocio coordinadas por NEXXUS Advisor, con un solo interlocutor desde el suelo hasta la entrega.</p>
	</div>
</header>

<section class="section">
	<div class="wrap">
		<?php if ( $nexxus_services ) : ?>
			<div class="scards">
				<?php
				foreach ( $nexxus_services as $nexxus_s ) {
					echo nexxus_service_card( $nexxus_s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		<?php else : ?>
			<p>Muy pronto encontrará aquí el detalle de cada servicio. Mientras tanto, <a href="<?php echo esc_url( nexxus_anchor( 'lineas' ) ); ?>">vea nuestras líneas de negocio</a>.</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
