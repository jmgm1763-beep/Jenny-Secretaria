<?php
/**
 * Cabecera.
 *
 * @package Nexxus
 */

$nexxus_phone = nexxus_opt( 'contact_phone' );
$nexxus_props_on = (bool) nexxus_get_assets( 1 );
$nexxus_news_on  = (bool) nexxus_get_articles( 1 );
$nexxus_serv_on  = (bool) nexxus_get_services();
$nexxus_nav      = array(
	array( 'Quiénes somos', nexxus_anchor( 'quienes-somos' ), false ),
	array( 'Servicios', $nexxus_serv_on ? nexxus_services_url() : nexxus_anchor( 'lineas' ), is_post_type_archive( 'nexxus_servicio' ) || is_singular( 'nexxus_servicio' ) ),
);
if ( nexxus_get_projects( 1 ) ) {
	$nexxus_nav[] = array( 'Proyectos', nexxus_projects_url(), is_post_type_archive( 'nexxus_proyecto' ) || is_singular( 'nexxus_proyecto' ) );
}
$nexxus_nav[] = array( 'Ecosistema', nexxus_ecosystem_url(), is_page_template( 'template-ecosistema.php' ) );
if ( get_theme_mod( 'nexxus_club_show', true ) ) {
	$nexxus_nav[] = array( 'Club Deal', nexxus_opportunities_url(), is_post_type_archive( 'nexxus_oportunidad' ) || is_singular( 'nexxus_oportunidad' ) );
}
if ( $nexxus_props_on ) {
	$nexxus_nav[] = array( 'Properties', nexxus_properties_url(), is_post_type_archive( 'nexxus_activo' ) || is_singular( 'nexxus_activo' ) );
}
if ( $nexxus_news_on ) {
	$nexxus_nav[] = array( 'Actualidad', nexxus_articles_url(), is_post_type_archive( 'nexxus_articulo' ) || is_singular( 'nexxus_articulo' ) );
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<header class="site-header" id="cabecera">
	<div class="wrap site-header__in">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="NEXXUS Advisor · Inicio">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-negativo.svg' ); ?>" alt="NEXXUS Advisor" width="701" height="148">
			<span class="logo-tag" aria-hidden="true">Advisor</span>
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal">
			<span class="nav-toggle__bars" aria-hidden="true"></span>
			<span class="screen-reader-text">Menú</span>
		</button>

		<nav class="site-nav" id="menu-principal" aria-label="Principal">
			<ul>
				<?php foreach ( $nexxus_nav as $nexxus_item ) : ?>
					<li><a href="<?php echo esc_url( $nexxus_item[1] ); ?>"<?php echo $nexxus_item[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $nexxus_item[0] ); ?></a></li>
				<?php endforeach; ?>
				<li class="site-nav__phone"><a href="<?php echo esc_url( nexxus_tel_href( $nexxus_phone ) ); ?>"><?php echo esc_html( $nexxus_phone ); ?></a></li>
				<li class="site-nav__cta"><a class="btn btn--sm" href="<?php echo esc_url( nexxus_anchor( 'contacto' ) ); ?>">Contacto</a></li>
			</ul>
		</nav>
	</div>
</header>

<main id="contenido">
