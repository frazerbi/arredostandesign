<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementorChild
 */

/**
 * Load child theme css and optional scripts
 *
 * @return void
 */
function hello_elementor_child_enqueue_scripts() {
	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		[
			'hello-elementor-theme-style',
		],
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_scripts', 20 );

/**
 * Shorten WPML language switcher labels to country codes (IT / EN)
 *
 * @param array $languages Active languages passed to the language switcher.
 * @return array
 */
function hello_elementor_child_wpml_short_language_names( $languages ) {
	$short_names = [
		'it' => 'IT',
		'en' => 'EN',
	];

	foreach ( $languages as &$language ) {
		if ( isset( $short_names[ $language['language_code'] ] ) ) {
			$language['native_name']     = $short_names[ $language['language_code'] ];
			$language['translated_name'] = $short_names[ $language['language_code'] ];
		}
	}
	unset( $language );

	return $languages;
}
add_filter( 'icl_ls_languages', 'hello_elementor_child_wpml_short_language_names' );
