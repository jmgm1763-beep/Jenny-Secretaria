<?php
/**
 * NEXXUS Properties: catálogo de activos fuera de mercado (/properties/).
 *
 * @package Nexxus
 */

get_header();

$nexxus_assets = array();
while ( have_posts() ) {
	the_post();
	$nexxus_assets[] = get_post();
}
wp_reset_postdata();

// Tipos presentes en el catálogo, con su número de activos.
$nexxus_types = array();
foreach ( $nexxus_assets as $nexxus_a ) {
	$nexxus_t = nexxus_asset_data( $nexxus_a )['type'];
	if ( $nexxus_t ) {
		if ( ! isset( $nexxus_types[ $nexxus_t->slug ] ) ) {
			$nexxus_types[ $nexxus_t->slug ] = array( $nexxus_t->name, 0 );
		}
		++$nexxus_types[ $nexxus_t->slug ][1];
	}
}

$nexxus_sell = nexxus_sell_url();
?>

<header class="phero props-hero">
	<div class="wrap phero__in">
		<p class="phero__tags"><span class="phero__line">NEXXUS Properties</span></p>
		<h1><?php echo esc_html( get_theme_mod( 'nexxus_props_title', 'Activos fuera de mercado.' ) ); ?></h1>
		<p class="phero__lead"><?php echo esc_html( get_theme_mod( 'nexxus_props_text', 'Una selección de suelos, naves y edificios que no están en los portales. Cada ficha muestra lo esencial, sin precio ni propietario. El dossier completo se envía a inversores validados, tras firmar un acuerdo de confidencialidad.' ) ); ?></p>
		<ol class="props-steps" aria-label="Cómo funciona">
			<li><span>01</span> Elija un activo</li>
			<li><span>02</span> Solicite el dossier y acepte la NDA</li>
			<li><span>03</span> Validamos su perfil y le enviamos la información</li>
		</ol>
	</div>
</header>

<section class="section props" id="catalogo" aria-labelledby="catalogo-t">
	<div class="wrap">
		<div class="section__head section__head--row">
			<div>
				<p class="eyebrow">Catálogo</p>
				<h2 id="catalogo-t">
					<?php if ( ! $nexxus_assets ) : ?>
						Próximamente.
					<?php else : ?>
						<?php echo esc_html( count( $nexxus_assets ) ); ?> <?php echo 1 === count( $nexxus_assets ) ? 'activo disponible.' : 'activos disponibles.'; ?>
					<?php endif; ?>
				</h2>
			</div>
			<?php if ( count( $nexxus_types ) > 1 ) : ?>
				<div class="pfilter" role="group" aria-label="Filtrar por tipo de activo" data-filter-target="#catalogo .asset">
					<button class="pfilter__btn is-on" type="button" data-filter="*" aria-pressed="true">Todos<span><?php echo esc_html( count( $nexxus_assets ) ); ?></span></button>
					<?php foreach ( $nexxus_types as $nexxus_slug => $nexxus_tp ) : ?>
						<button class="pfilter__btn" type="button" data-filter="<?php echo esc_attr( $nexxus_slug ); ?>" aria-pressed="false"><?php echo esc_html( $nexxus_tp[0] ); ?><span><?php echo esc_html( $nexxus_tp[1] ); ?></span></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $nexxus_assets ) : ?>
			<div class="assets">
				<?php foreach ( $nexxus_assets as $nexxus_a ) : ?>
					<?php
					$nexxus_d    = nexxus_asset_data( $nexxus_a );
					$nexxus_slug = $nexxus_d['type'] ? $nexxus_d['type']->slug : '';
					$nexxus_link = get_permalink( $nexxus_a );
					?>
					<article class="asset" data-type="<?php echo esc_attr( $nexxus_slug ); ?>">
						<a class="asset__img<?php echo has_post_thumbnail( $nexxus_a ) ? '' : ' asset__img--empty asset__img--' . esc_attr( $nexxus_d['type'] ? $nexxus_d['type']->slug : 'x' ); ?>" href="<?php echo esc_url( $nexxus_link ); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail( $nexxus_a ) ) : ?>
								<?php echo get_the_post_thumbnail( $nexxus_a, 'nexxus-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
							<?php else : ?>
								<?php echo nexxus_asset_placeholder( $nexxus_d ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
							<?php if ( $nexxus_d['type'] ) : ?>
								<span class="asset__type"><?php echo esc_html( $nexxus_d['type']->name ); ?></span>
							<?php endif; ?>
							<?php if ( $nexxus_d['etiqueta'] ) : ?>
								<span class="asset__tag"><?php echo esc_html( $nexxus_d['etiqueta'] ); ?></span>
							<?php endif; ?>
						</a>
						<p class="asset__meta">
							<?php echo esc_html( implode( ' · ', array_filter( array( $nexxus_d['zona'], $nexxus_d['referencia'] ) ) ) ); ?>
						</p>
						<h3><a class="project__link" href="<?php echo esc_url( $nexxus_link ); ?>"><?php echo esc_html( get_the_title( $nexxus_a ) ); ?></a></h3>
						<?php if ( $nexxus_d['figures'] ) : ?>
							<dl class="asset__figs">
								<?php foreach ( array_slice( $nexxus_d['figures'], ( has_post_thumbnail( $nexxus_a ) || count( $nexxus_d['figures'] ) < 2 ) ? 0 : 1, 2 ) as $nexxus_f ) : ?>
									<div>
										<dt><?php echo esc_html( $nexxus_f[1] ); ?></dt>
										<dd><?php echo esc_html( $nexxus_f[0] ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>
						<p class="asset__foot">
							<span><?php echo esc_html( $nexxus_d['operacion'] ? $nexxus_d['operacion'] : 'Operación a consultar' ); ?> · Precio a consultar</span>
						</p>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="props-empty">
				<?php echo nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p>Estamos preparando las primeras fichas. Si busca un activo concreto, cuéntenos su criterio y le avisaremos.</p>
				<a class="btn" href="<?php echo esc_url( nexxus_anchor( 'contacto' ) ); ?>">Enviar mi criterio de inversión</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--dark props-cta" aria-labelledby="props-cta-t">
	<div class="wrap props-cta__in">
		<div>
			<p class="eyebrow">Propietarios</p>
			<h2 id="props-cta-t">¿Tiene un activo para vender o alquilar?</h2>
			<p class="lead">Lo presentamos con discreción a inversores y operadores cualificados, con ficha ciega y sin publicarlo en portales.</p>
		</div>
		<div class="props-cta__btns">
			<a class="btn" href="<?php echo esc_url( $nexxus_sell ? $nexxus_sell : nexxus_anchor( 'contacto' ) ); ?>">Vender o alquilar mi activo</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( nexxus_anchor( 'contacto' ) ); ?>">Busco un activo</a>
		</div>
	</div>
</section>

<?php
get_footer();
