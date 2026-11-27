<?php
/**
 * Сторінка 404.
 *
 * @package domowy
 */

get_header();
?>
<section class="container container--narrow not-found">
	<p class="not-found__code">404</p>
	<h1><?php esc_html_e( 'Сторінку не знайдено', 'domowy' ); ?></h1>
	<p><?php esc_html_e( 'Можливо, її перемістили або видалили. Спробуйте пошук:', 'domowy' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'На головну', 'domowy' ); ?></a></p>
</section>
<?php
get_footer();
