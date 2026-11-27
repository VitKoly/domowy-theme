<?php
/**
 * Шапка сайту.
 *
 * @package domowy
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Перейти до вмісту', 'domowy-react' ); ?></a>

<header class="site-header">
	<div class="container site-header__inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'thumbnail', false, array( 'class' => 'site-brand__logo' ) ); ?>
			<?php else : ?>
				<span class="site-brand__mark" aria-hidden="true"><?php echo esc_html( mb_substr( get_bloginfo( 'name' ), 0, 1 ) ); ?></span>
			<?php endif; ?>
			<span class="site-brand__name"><?php bloginfo( 'name' ); ?></span>
		</a>

		<div id="domowy-nav" class="site-nav">
			<?php
			// Fallback без JS; React замінить його інтерактивним меню.
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => 'nav',
					'menu_class'     => 'site-nav__list',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>

		<div id="domowy-theme-toggle" class="theme-toggle-slot"></div>
	</div>
</header>

<main id="content" class="site-main">
