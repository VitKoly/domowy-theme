<?php
/**
 * Допоміжні функції для шаблонів.
 *
 * @package domowy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Простий текст без HTML і з розкодованими сутностями (для передачі в React).
 * React виводить рядок як є, тому `&#8217;` треба перетворити на `’`.
 *
 * @param string $html Рядок з можливим HTML/сутностями.
 */
function domowy_plain_text( string $html ): string {
	$text = preg_replace( '@<(script|style)[^>]*?>.*?</\\1>@si', '', $html );
	$text = strip_tags( (string) $text );
	return trim( html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

/**
 * Кількість слів у контенті запису (для часу читання).
 *
 * @param int|null $post_id ID запису.
 */
function domowy_word_count( ?int $post_id = null ): int {
	$content = get_post_field( 'post_content', $post_id ?? get_the_ID() );
	$text    = wp_strip_all_tags( strip_shortcodes( (string) $content ) );
	return count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
}

/**
 * Дата і автор запису.
 */
function domowy_post_meta(): void {
	$author = get_the_author();
	printf(
		'<div class="post-meta"><time datetime="%1$s">%2$s</time>%3$s</div>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		$author ? '<span class="post-meta__sep" aria-hidden="true">·</span><span>' . esc_html( $author ) . '</span>' : ''
	);
}
