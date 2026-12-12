<?php
/**
 * Preguntas frecuentes (página propia).
 *
 * @package Nexxus
 */

?>
<section class="section faq" id="preguntas-frecuentes" aria-labelledby="faq-t">
	<div class="wrap faq__in">
		<div class="section__head">
			<p class="eyebrow">Preguntas frecuentes</p>
			<h2 id="faq-t">Lo que nos preguntan antes de empezar.</h2>
			<p class="lead">Si no encuentra su respuesta, llámenos o escríbanos por WhatsApp al <a href="<?php echo esc_url( nexxus_tel_href( nexxus_opt( 'contact_phone' ) ) ); ?>"><?php echo esc_html( nexxus_opt( 'contact_phone' ) ); ?></a>.</p>
		</div>
		<div class="faq__list">
			<?php foreach ( nexxus_faqs() as $nexxus_i => $nexxus_f ) : ?>
				<details class="faq__item"<?php echo 0 === $nexxus_i ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $nexxus_f[0] ); ?></summary>
					<p><?php echo esc_html( $nexxus_f[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
