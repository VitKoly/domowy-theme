<?php
/**
 * Окремий запис.
 *
 * @package domowy
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post container container--narrow' ); ?>>
		<header class="post__header">
			<?php domowy_post_meta(); ?>
			<h1 class="post__title"><?php the_title(); ?></h1>
			<div id="domowy-reading-time" data-words="<?php echo esc_attr( (string) domowy_word_count() ); ?>"></div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="post__media"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>

		<div class="post__content entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>

		<footer class="post__footer">
			<?php the_tags( '<div class="post__tags">', '', '</div>' ); ?>
			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span>←</span> %title',
					'next_text' => '%title <span>→</span>',
				)
			);
			?>
		</footer>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
