<?php
/**
 * Головний шаблон: список записів.
 *
 * @package domowy
 */

get_header();
?>
<div class="container">
	<?php if ( ( is_home() && ! is_front_page() ) || is_archive() || is_search() ) : ?>
		<header class="page-header">
			<h1 class="page-title">
				<?php
				if ( is_search() ) {
					/* translators: %s: пошуковий запит */
					printf( esc_html__( 'Результати пошуку: %s', 'domowy-react' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				} elseif ( is_archive() ) {
					echo wp_kses_post( get_the_archive_title() );
				} else {
					single_post_title();
				}
				?>
			</h1>
		</header>
	<?php else : ?>
		<section class="hero">
			<h1 class="hero__title"><?php bloginfo( 'name' ); ?></h1>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="hero__lead"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="cards">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card' );
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => '←',
				'next_text' => '→',
			)
		);
		?>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'Записів поки немає.', 'domowy-react' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
