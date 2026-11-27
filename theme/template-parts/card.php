<?php
/**
 * Картка запису в списку.
 *
 * @package domowy
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php endif; ?>
	<div class="card__body">
		<?php domowy_post_meta(); ?>
		<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="card__excerpt"><?php the_excerpt(); ?></div>
		<a class="card__more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Читати далі', 'domowy-react' ); ?> <span aria-hidden="true">→</span>
		</a>
	</div>
</article>
