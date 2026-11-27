<?php
/**
 * Сторінка.
 *
 * @package domowy
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post container container--narrow' ); ?>>
		<header class="post__header">
			<h1 class="post__title"><?php the_title(); ?></h1>
		</header>
		<div class="post__content entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
