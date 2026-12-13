<?php
/**
 * Lo que gana el cliente y a quién nos dirigimos (página «Ecosistema»).
 *
 * @package Nexxus
 */

?>
<section class="section section--tint" id="ventajas" aria-labelledby="ventajas-t">
	<div class="wrap">
		<div class="section__head reveal">
			<p class="eyebrow">Por qué NEXXUS Advisor</p>
			<h2 id="ventajas-t">Lo que gana el cliente.</h2>
		</div>

		<?php $nexxus_adv_icons = array( 'interlocutor', 'certificados', 'financiacion', 'plazo', 'nacional', 'salida' ); ?>
		<ul class="advantages">
			<?php foreach ( nexxus_advantages() as $nexxus_i => $nexxus_a ) : ?>
				<li class="advantage reveal">
					<div class="advantage__head">
						<span class="advantage__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $nexxus_i + 1 ) ); ?></span>
						<?php echo nexxus_icon( $nexxus_adv_icons[ $nexxus_i ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<h3><?php echo esc_html( $nexxus_a[0] ); ?></h3>
					<p><?php echo esc_html( $nexxus_a[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>

		<div class="audiences reveal">
			<h3>A quién nos dirigimos</h3>
			<ul class="chips">
				<?php foreach ( nexxus_audiences() as $nexxus_aud ) : ?>
					<li><?php echo esc_html( $nexxus_aud ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
