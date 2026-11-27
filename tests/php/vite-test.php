<?php
/**
 * Мінімальні тести для theme/inc/vite.php без WordPress.
 * Запуск: php tests/php/vite-test.php
 */
define( 'ABSPATH', __DIR__ );
function error_log_stub() {}
require __DIR__ . '/../../theme/inc/vite.php';

$failures = 0;
function check( string $name, bool $ok ): void {
	global $failures;
	echo ( $ok ? "PASS " : "FAIL " ) . $name . PHP_EOL;
	if ( ! $ok ) {
		$failures++;
	}
}

function tmpdir(): string {
	$d = sys_get_temp_dir() . '/domowy-' . bin2hex( random_bytes( 4 ) );
	mkdir( $d . '/.vite', 0777, true );
	return $d;
}

// 1. Немає manifest і .hot → режим none, без fatal.
$d = tmpdir();
$r = domowy_vite_resolve( $d, 'src/main.tsx' );
check( 'no manifest → mode none', 'none' === $r['mode'] && [] === $r['scripts'] && [] === $r['styles'] );

// 2. Є manifest → build-режим з файлами з manifest.
file_put_contents( $d . '/.vite/manifest.json', json_encode( [
	'src/main.tsx' => [ 'file' => 'assets/main-abc.js', 'isEntry' => true, 'css' => [ 'assets/main-def.css' ] ],
] ) );
$r = domowy_vite_resolve( $d, 'src/main.tsx' );
check( 'manifest → mode build', 'build' === $r['mode'] );
check( 'manifest → script path', [ 'assets/main-abc.js' ] === $r['scripts'] );
check( 'manifest → style path', [ 'assets/main-def.css' ] === $r['styles'] );

// 3. Entry, якого нема в manifest → none.
$r = domowy_vite_resolve( $d, 'src/missing.tsx' );
check( 'unknown entry → mode none', 'none' === $r['mode'] );

// 4. Битий JSON → none, без fatal.
file_put_contents( $d . '/.vite/manifest.json', '{not json' );
$r = domowy_vite_resolve( $d, 'src/main.tsx' );
check( 'broken manifest → mode none', 'none' === $r['mode'] );

// 5. Є .hot → dev-режим, скрипти з dev-сервера.
file_put_contents( $d . '/.hot', "http://localhost:5173\n" );
$r = domowy_vite_resolve( $d, 'src/main.tsx' );
check( '.hot → mode dev', 'dev' === $r['mode'] );
check( '.hot → dev scripts', [ 'http://localhost:5173/@vite/client', 'http://localhost:5173/src/main.tsx' ] === $r['scripts'] );
check( '.hot → dev origin', 'http://localhost:5173' === $r['origin'] );

exit( $failures ? 1 : 0 );
