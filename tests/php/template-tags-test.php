<?php
/**
 * Тести чистих функцій з theme/inc/template-tags.php.
 * Запуск: php tests/php/template-tags-test.php
 */
define( 'ABSPATH', __DIR__ );
require __DIR__ . '/../../theme/inc/template-tags.php';

$failures = 0;
function check( string $name, bool $ok ): void {
	global $failures;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $name . PHP_EOL;
	if ( ! $ok ) {
		$failures++;
	}
}

check( 'apostrophe entity decoded', 'Сім’я' === domowy_plain_text( 'Сім&#8217;я' ) );
check( 'ampersand entity decoded', 'Новини & події' === domowy_plain_text( 'Новини &#038; події' ) );
check( 'tags stripped', 'Блог' === domowy_plain_text( '<b>Блог</b>' ) );
check( 'script content removed', 'Привіт' === domowy_plain_text( '<script>alert(1)</script>Привіт' ) );
check( 'trimmed', 'A' === domowy_plain_text( "  A \n" ) );

exit( $failures ? 1 : 0 );
