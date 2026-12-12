<?php
/**
 * Ecosistema: los cinco partners (página «Ecosistema»).
 *
 * @package Nexxus
 */

?>
<section class="section" id="ecosistema" aria-labelledby="eco-t">
	<div class="wrap">
		<div class="split split--center">
			<div class="split__head reveal">
				<p class="eyebrow">Ecosistema</p>
				<h2 id="eco-t"><?php echo is_front_page() ? "Cinco especialistas. Una dirección." : "Cinco especialistas, una sola dirección."; ?></h2>
				<p class="lead">NEXXUS Advisor ocupa el centro: capta la oportunidad, define el equipo para cada proyecto y responde ante el cliente. Cada partner trabaja en lo que mejor sabe hacer.</p>
			</div>
			<div class="split__body hub reveal">
				<?php echo nexxus_art_hub(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<div class="ptabs" role="tablist" aria-label="Partners del ecosistema">
			<?php foreach ( nexxus_partners() as $nexxus_pt ) : ?>
				<button class="ptab" type="button" role="tab" id="tab-<?php echo esc_attr( $nexxus_pt['id'] ); ?>" aria-controls="<?php echo esc_attr( $nexxus_pt['id'] ); ?>" aria-selected="false">
					<span><?php echo esc_html( $nexxus_pt['kind'] ); ?></span>
					<?php echo nexxus_partner_mark( $nexxus_pt ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="partners">
			<?php foreach ( nexxus_partners() as $nexxus_pt ) : ?>
				<article class="partner" id="<?php echo esc_attr( $nexxus_pt['id'] ); ?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $nexxus_pt['id'] ); ?>">
					<header class="partner__head">
						<p class="partner__kind"><?php echo esc_html( $nexxus_pt['kind'] ); ?></p>
						<h3><?php echo nexxus_partner_mark( $nexxus_pt, 'plogo plogo--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
						<p class="partner__meta"><?php echo esc_html( $nexxus_pt['meta'] ); ?> <span class="partner__line"><?php echo esc_html( $nexxus_pt['lines'] ); ?></span></p>
					</header>

					<div class="partner__body">
						<p><?php echo esc_html( $nexxus_pt['intro'] ); ?></p>
						<div class="partner__role">
							<p class="partner__role-label">Papel en NEXXUS Advisor</p>
							<p><?php echo esc_html( $nexxus_pt['role'] ); ?></p>
						</div>
						<details>
							<summary>Servicios</summary>
							<dl class="services">
								<?php foreach ( $nexxus_pt['services'] as $nexxus_s ) : ?>
									<div>
										<dt><?php echo esc_html( $nexxus_s[0] ); ?></dt>
										<dd><?php echo esc_html( $nexxus_s[1] ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						</details>
					</div>

					<dl class="figures">
						<?php foreach ( $nexxus_pt['figures'] as $nexxus_fig ) : ?>
							<div>
								<dt><?php echo esc_html( $nexxus_fig[0] ); ?></dt>
								<dd><?php echo esc_html( $nexxus_fig[1] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
