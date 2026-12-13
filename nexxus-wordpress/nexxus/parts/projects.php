<?php
/**
 * Rejilla de proyectos del ecosistema. En portada muestra los 6 primeros y enlaza al listado completo.
 *
 * @package Nexxus
 */

$nexxus_home     = ! empty( $args['home'] );
$nexxus_all      = nexxus_get_projects( 60 );
$nexxus_total    = count( $nexxus_all );
$nexxus_projects = $nexxus_home ? array_slice( $nexxus_all, 0, 6 ) : $nexxus_all;
?>
<?php if ( $nexxus_projects ) : ?>
<?php
$nexxus_counts = array(
	'ejecutado'  => 0,
	'en-proceso' => 0,
);
foreach ( $nexxus_projects as $nexxus_pr ) {
	$nexxus_counts[ nexxus_project_status( $nexxus_pr->ID ) ]++;
}
$nexxus_status_labels = array(
	'ejecutado'  => 'Ejecutado',
	'en-proceso' => 'En proceso',
);
?>
<section class="section<?php echo ( ! isset( $args['tint'] ) || $args['tint'] ) ? ' section--tint' : ''; ?><?php echo $nexxus_home ? '' : ' projects-page'; ?>" id="proyectos" aria-labelledby="proyectos-t">
	<div class="wrap">
		<div class="section__head section__head--row reveal">
			<div>
				<p class="eyebrow">Proyectos del ecosistema</p>
				<h2 id="proyectos-t">Ejecutados y en proceso.</h2>
				<p class="projects__note">Obras realizadas por los partners de NEXXUS Advisor con los sistemas que coordinamos.</p>
			</div>
			<?php
			$nexxus_line_counts = array();
			foreach ( $nexxus_projects as $nexxus_pr ) {
				$nexxus_ln = nexxus_project_line( $nexxus_pr->ID );
				if ( $nexxus_ln ) {
					$nexxus_line_counts[ $nexxus_ln ] = isset( $nexxus_line_counts[ $nexxus_ln ] ) ? $nexxus_line_counts[ $nexxus_ln ] + 1 : 1;
				}
			}
			ksort( $nexxus_line_counts );
			$nexxus_show_status = ! $nexxus_home && $nexxus_counts['ejecutado'] && $nexxus_counts['en-proceso'];
			$nexxus_show_lines  = ! $nexxus_home && count( $nexxus_line_counts ) > 1;
			?>
			<?php if ( $nexxus_show_status || $nexxus_show_lines ) : ?>
				<div class="pfilters">
					<?php if ( $nexxus_show_status ) : ?>
						<div class="pfilter" role="group" aria-label="Filtrar proyectos por estado">
							<button type="button" class="pfilter__btn is-on" data-group="status" data-filter="todos" aria-pressed="true">Todos <span><?php echo esc_html( count( $nexxus_projects ) ); ?></span></button>
							<button type="button" class="pfilter__btn" data-group="status" data-filter="ejecutado" aria-pressed="false">Ejecutados <span><?php echo esc_html( $nexxus_counts['ejecutado'] ); ?></span></button>
							<button type="button" class="pfilter__btn" data-group="status" data-filter="en-proceso" aria-pressed="false">En proceso <span><?php echo esc_html( $nexxus_counts['en-proceso'] ); ?></span></button>
						</div>
					<?php endif; ?>
					<?php if ( $nexxus_show_lines ) : ?>
						<div class="pfilter pfilter--line" role="group" aria-label="Filtrar proyectos por línea de negocio">
							<button type="button" class="pfilter__btn is-on" data-group="line" data-filter="todos" aria-pressed="true">Todas las líneas</button>
							<?php foreach ( $nexxus_line_counts as $nexxus_ln => $nexxus_n ) : ?>
								<button type="button" class="pfilter__btn" data-group="line" data-filter="<?php echo esc_attr( $nexxus_ln ); ?>" aria-pressed="false">Línea <?php echo esc_html( strtoupper( $nexxus_ln ) ); ?> <span><?php echo esc_html( $nexxus_n ); ?></span></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="projects">
			<?php foreach ( $nexxus_projects as $nexxus_pr ) : ?>
				<?php
				$nexxus_st      = nexxus_project_status( $nexxus_pr->ID );
				$nexxus_caption = nexxus_nice_title( get_the_title( $nexxus_pr ) ) . ( has_excerpt( $nexxus_pr ) ? ' · ' . get_the_excerpt( $nexxus_pr ) : '' );
				?>
				<article class="project reveal" data-status="<?php echo esc_attr( $nexxus_st ); ?>" data-line="<?php echo esc_attr( nexxus_project_line( $nexxus_pr->ID ) ); ?>">
					<?php if ( has_post_thumbnail( $nexxus_pr ) ) : ?>
						<figure class="photo project__img">
							<a class="zoom" href="<?php echo esc_url( get_the_post_thumbnail_url( $nexxus_pr, 'full' ) ); ?>" data-caption="<?php echo esc_attr( $nexxus_caption ); ?>" aria-label="<?php echo esc_attr( 'Ampliar imagen: ' . nexxus_nice_title( get_the_title( $nexxus_pr ) ) ); ?>"><?php echo get_the_post_thumbnail( $nexxus_pr, 'nexxus-card', array( 'loading' => 'lazy' ) ); ?></a>
							<span class="project__status project__status--<?php echo esc_attr( $nexxus_st ); ?>"><?php echo esc_html( $nexxus_status_labels[ $nexxus_st ] ); ?></span>
						</figure>
					<?php else : ?>
						<div class="project__img project__img--empty">
							<?php echo nexxus_isotipo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="project__status project__status--<?php echo esc_attr( $nexxus_st ); ?>"><?php echo esc_html( $nexxus_status_labels[ $nexxus_st ] ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( nexxus_project_partner( $nexxus_pr->ID ) ) : ?>
						<p class="project__partner"><?php echo esc_html( nexxus_project_partner( $nexxus_pr->ID ) ); ?></p>
					<?php endif; ?>
					<?php if ( nexxus_project_has_detail( $nexxus_pr ) ) : ?>
						<h3><a class="project__link" href="<?php echo esc_url( get_permalink( $nexxus_pr ) ); ?>"><?php echo esc_html( nexxus_nice_title( get_the_title( $nexxus_pr ) ) ); ?></a></h3>
					<?php else : ?>
						<h3><?php echo esc_html( nexxus_nice_title( get_the_title( $nexxus_pr ) ) ); ?></h3>
					<?php endif; ?>
					<?php if ( has_excerpt( $nexxus_pr ) ) : ?>
						<p><?php echo esc_html( get_the_excerpt( $nexxus_pr ) ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( $nexxus_home && $nexxus_total > count( $nexxus_projects ) ) : ?>
			<p class="projects__more"><a class="btn btn--line" href="<?php echo esc_url( nexxus_projects_url() ); ?>">Ver los <?php echo esc_html( $nexxus_total ); ?> proyectos</a></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>
