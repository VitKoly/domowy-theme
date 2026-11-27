<?php
/**
 * Налаштування теми, меню, підключення асетів.
 *
 * @package domowy
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		load_theme_textdomain( 'domowy-react', get_theme_file_path( 'languages' ) );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 64, 'flex-width' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Головне меню', 'domowy-react' ),
				'footer'  => __( 'Меню в підвалі', 'domowy-react' ),
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		domowy_vite_assets( 'src/main.tsx' );

		if ( wp_script_is( 'domowy-main', 'enqueued' ) ) {
			wp_localize_script(
				'domowy-main',
				'domowyData',
				array(
					'siteName' => get_bloginfo( 'name' ),
					'homeUrl'  => home_url( '/' ),
					'restUrl'  => esc_url_raw( rest_url() ),
					'isSingle' => is_singular(),
					'menu'     => domowy_menu_items( 'primary' ),
				)
			);
		}
	}
);

add_filter( 'script_loader_tag', 'domowy_vite_module_tag', 10, 2 );

add_filter( 'excerpt_length', static fn(): int => 24 );
add_filter( 'excerpt_more', static fn(): string => '…' );

/**
 * Без «спалаху»: застосовуємо збережену тему до того, як завантажиться CSS.
 */
add_action(
	'wp_head',
	static function (): void {
		echo "<script>(function(){try{var t=localStorage.getItem('domowy-theme');if(t!=='light'&&t!=='dark'){t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}document.documentElement.dataset.theme=t;}catch(e){}})();</script>\n";
	},
	0
);

/**
 * Пункти меню для React-острова навігації.
 *
 * @param string $location Локація меню.
 * @return array<int, array{id:int,title:string,url:string,current:bool,parent:int}>
 */
function domowy_menu_items( string $location ): array {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}
	$current_url = home_url( add_query_arg( array() ) );
	return array_map(
		static fn( $item ): array => array(
			'id'      => (int) $item->ID,
			'title'   => domowy_plain_text( (string) $item->title ),
			'url'     => esc_url_raw( $item->url ),
			'current' => untrailingslashit( $item->url ) === untrailingslashit( $current_url ),
			'parent'  => (int) $item->menu_item_parent,
		),
		$items
	);
}
