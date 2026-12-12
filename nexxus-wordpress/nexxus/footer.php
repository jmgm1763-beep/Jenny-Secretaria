<?php
/**
 * Pie de página.
 *
 * @package Nexxus
 */

$nexxus_owner = nexxus_owner();
$nexxus_phone = nexxus_opt( 'contact_phone' );
$nexxus_email = nexxus_opt( 'contact_email' );
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer__in">
		<div class="site-footer__brand">
			<p class="footer-logo"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-negativo.svg' ); ?>" alt="NEXXUS Advisor" width="701" height="148" loading="lazy"><span class="logo-tag" aria-hidden="true">Advisor</span></p>
			<p>Consultoría inmobiliaria y construcción industrializada.<br>Un solo interlocutor desde el suelo hasta la entrega.</p>
		</div>

		<nav class="site-footer__col" aria-label="Servicios">
			<p class="site-footer__label">Servicios</p>
			<ul>
				<?php $nexxus_fs = nexxus_get_services(); ?>
				<?php if ( $nexxus_fs ) : ?>
					<?php foreach ( $nexxus_fs as $nexxus_s ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $nexxus_s ) ); ?>"><?php echo esc_html( get_the_title( $nexxus_s ) ); ?></a></li>
					<?php endforeach; ?>
				<?php else : ?>
					<?php foreach ( nexxus_lines() as $nexxus_l ) : ?>
						<li><a href="<?php echo esc_url( nexxus_anchor( 'lineas' ) ); ?>"><?php echo esc_html( $nexxus_l['title'] ); ?></a></li>
					<?php endforeach; ?>
				<?php endif; ?>
			</ul>
		</nav>

		<nav class="site-footer__col" aria-label="NEXXUS">
			<p class="site-footer__label">NEXXUS</p>
			<ul>
				<li><a href="<?php echo esc_url( nexxus_ecosystem_url() ); ?>">Ecosistema</a></li>
				<?php if ( nexxus_get_projects( 1 ) ) : ?>
					<li><a href="<?php echo esc_url( nexxus_projects_url() ); ?>">Proyectos</a></li>
				<?php endif; ?>
				<?php if ( get_theme_mod( 'nexxus_club_show', true ) ) : ?>
					<li><a href="<?php echo esc_url( nexxus_opportunities_url() ); ?>">Club Deal</a></li>
				<?php endif; ?>
				<?php if ( nexxus_get_articles( 1 ) ) : ?>
					<li><a href="<?php echo esc_url( nexxus_articles_url() ); ?>">Análisis y actualidad</a></li>
				<?php endif; ?>
				<?php if ( nexxus_template_page( 'template-faq.php' ) ) : ?>
					<li><a href="<?php echo esc_url( nexxus_faq_url() ); ?>">Preguntas frecuentes</a></li>
				<?php endif; ?>
				<?php if ( function_exists( 'nexxus_author_page' ) && nexxus_author_page() ) : ?>
					<li><a href="<?php echo esc_url( nexxus_author_url() ); ?>">Sobre <?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?></a></li>
				<?php endif; ?>
			</ul>
		</nav>

		<div class="site-footer__col">
			<p class="site-footer__label">Contacto</p>
			<ul>
				<li><strong><?php echo esc_html( nexxus_opt( 'contact_name' ) ); ?></strong></li>
				<li><?php echo esc_html( nexxus_opt( 'contact_role' ) ); ?></li>
				<li><a href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>"><?php echo esc_html( $nexxus_phone ); ?></a></li>
				<li><a href="<?php echo esc_url( nexxus_whatsapp_url() ); ?>" target="_blank" rel="noopener">WhatsApp</a></li>
				<?php if ( $nexxus_email ) : ?>
					<li><a href="<?php echo esc_attr( 'mailto:' . antispambot( $nexxus_email ) ); ?>"><?php echo esc_html( antispambot( $nexxus_email ) ); ?></a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>

	<div class="wrap site-footer__base">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> NEXXUS Advisor. Los nombres y marcas de los partners pertenecen a sus respectivos titulares.</p>
		<?php nexxus_legal_links(); ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
