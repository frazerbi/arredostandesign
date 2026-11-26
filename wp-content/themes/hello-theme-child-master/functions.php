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
 * Pages where the precompiled design system (assets/css/design-system.css,
 * built from scss/) is active. IDs of the default-language pages: WPML
 * translations are matched automatically.
 *
 * @return int[]
 */
function hello_elementor_child_design_system_pages() {
	return [ 4764 ];
}

/**
 * Whether the current request is a page that uses the design system.
 *
 * @return bool
 */
function hello_elementor_child_design_system_enabled() {
	if ( ! is_page() ) {
		return false;
	}

	$page_id = get_queried_object_id();

	// WPML: map a translation back to the default-language page ID.
	$default_language = apply_filters( 'wpml_default_language', null );
	if ( $default_language ) {
		$page_id = (int) apply_filters( 'wpml_object_id', $page_id, 'page', true, $default_language );
	}

	return in_array( $page_id, hello_elementor_child_design_system_pages(), true );
}

/**
 * Load the design system stylesheet on the enabled pages only.
 *
 * Versioned by file modification time, so every `npm run build` busts the cache.
 *
 * @return void
 */
function hello_elementor_child_enqueue_design_system() {
	if ( ! hello_elementor_child_design_system_enabled() ) {
		return;
	}

	$path = get_stylesheet_directory() . '/assets/css/design-system.css';
	if ( ! file_exists( $path ) ) {
		return;
	}

	wp_enqueue_style(
		'hello-elementor-child-design-system',
		get_stylesheet_directory_uri() . '/assets/css/design-system.css',
		[
			'hello-elementor-child-style',
		],
		(string) filemtime( $path )
	);
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_design_system', 20 );

/**
 * Add the `has-design-system` body class on the enabled pages: the design
 * system's base rules are scoped to it, to outrank the Elementor Kit styles.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function hello_elementor_child_design_system_body_class( $classes ) {
	if ( hello_elementor_child_design_system_enabled() ) {
		$classes[] = 'has-design-system';
	}

	return $classes;
}
add_filter( 'body_class', 'hello_elementor_child_design_system_body_class' );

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
