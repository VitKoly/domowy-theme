<?php
/**
 * Підключення асетів, зібраних Vite.
 *
 * - Якщо існує assets/dist/.hot → dev-режим (скрипти з dev-сервера Vite, HMR).
 * - Інакше читаємо assets/dist/.vite/manifest.json → хешовані файли збірки.
 * - Якщо нічого нема → тема працює без асетів і пише в error_log.
 *
 * @package domowy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Визначає, які файли підключати для entry.
 *
 * @param string $dist_dir Абсолютний шлях до assets/dist.
 * @param string $entry    Entry з vite.config (напр. src/main.tsx).
 * @return array{mode: string, origin: string, scripts: string[], styles: string[]}
 */
function domowy_vite_resolve( string $dist_dir, string $entry ): array {
	$result = array(
		'mode'    => 'none',
		'origin'  => '',
		'scripts' => array(),
		'styles'  => array(),
	);

	$hot = $dist_dir . '/.hot';
	if ( is_file( $hot ) ) {
		$origin = rtrim( trim( (string) file_get_contents( $hot ) ), '/' );
		if ( '' !== $origin ) {
			$result['mode']    = 'dev';
			$result['origin']  = $origin;
			$result['scripts'] = array( $origin . '/@vite/client', $origin . '/' . $entry );
			return $result;
		}
	}

	$manifest_file = $dist_dir . '/.vite/manifest.json';
	if ( ! is_file( $manifest_file ) ) {
		return $result;
	}

	$manifest = json_decode( (string) file_get_contents( $manifest_file ), true );
	if ( ! is_array( $manifest ) || empty( $manifest[ $entry ]['file'] ) ) {
		return $result;
	}

	$chunk             = $manifest[ $entry ];
	$result['mode']    = 'build';
	$result['scripts'] = array( $chunk['file'] );
	$result['styles']  = isset( $chunk['css'] ) && is_array( $chunk['css'] ) ? array_values( $chunk['css'] ) : array();
	return $result;
}

/**
 * Реєструє і підключає асети теми у WordPress.
 *
 * @param string $entry Entry з vite.config.
 */
function domowy_vite_assets( string $entry = 'src/main.tsx' ): void {
	$dist_dir = get_theme_file_path( 'assets/dist' );
	$dist_uri = get_theme_file_uri( 'assets/dist' );
	$assets   = domowy_vite_resolve( $dist_dir, $entry );

	if ( 'none' === $assets['mode'] ) {
		error_log( 'domowy: асети не знайдено. Запустіть `npm run build` або `npm run dev`.' );
		return;
	}

	if ( 'dev' === $assets['mode'] ) {
		$origin = esc_url_raw( $assets['origin'] );
		wp_enqueue_script( 'domowy-vite-client', $assets['scripts'][0], array(), null, false );
		wp_enqueue_script( 'domowy-main', $assets['scripts'][1], array( 'domowy-vite-client' ), null, true );
		// Преамбула для React Fast Refresh (@vitejs/plugin-react).
		add_action(
			'wp_head',
			static function () use ( $origin ) {
				printf(
					'<script type="module">import RefreshRuntime from "%s/@react-refresh";RefreshRuntime.injectIntoGlobalHook(window);window.$RefreshReg$=()=>{};window.$RefreshSig$=()=>(t)=>t;window.__vite_plugin_react_preamble_installed__=true;</script>' . "\n",
					esc_url( $origin )
				);
			},
			1
		);
	} else {
		foreach ( $assets['styles'] as $i => $css ) {
			wp_enqueue_style( 'domowy-style-' . $i, $dist_uri . '/' . $css, array(), null );
		}
		wp_enqueue_script( 'domowy-main', $dist_uri . '/' . $assets['scripts'][0], array(), null, true );
	}

}

/**
 * Скрипти Vite — ES-модулі: додаємо type="module".
 *
 * @param string $tag    HTML тегу script.
 * @param string $handle Handle скрипта.
 */
function domowy_vite_module_tag( string $tag, string $handle ): string {
	if ( in_array( $handle, array( 'domowy-main', 'domowy-vite-client' ), true ) && false === strpos( $tag, 'type="module"' ) ) {
		$tag = str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}
