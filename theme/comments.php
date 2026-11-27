<?php
/**
 * Коментарі.
 *
 * @package domowy
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title">
			<?php
			printf(
				/* translators: %s: кількість коментарів */
				esc_html( _n( '%s коментар', '%s коментарів', get_comments_number(), 'domowy-react' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="comments__closed"><?php esc_html_e( 'Коментарі закрито.', 'domowy-react' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit'       => 'button',
			'title_reply_before' => '<h2 id="reply-title" class="comments__title">',
			'title_reply_after'  => '</h2>',
		)
	);
	?>
</section>
