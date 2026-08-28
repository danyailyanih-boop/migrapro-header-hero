<?php
/**
 * Theme bootstrap.
 *
 * @package Migrapro_Header_Hero
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$migrapro_theme = wp_get_theme();
define( 'MIGRAPRO_VERSION', $migrapro_theme->get( 'Version' ) ?: '1.0.0' );
define( 'MIGRAPRO_DIR', get_template_directory() );
define( 'MIGRAPRO_URI', get_template_directory_uri() );

require_once MIGRAPRO_DIR . '/inc/acf-fields.php';

/**
 * Register theme supports and menu locations.
 */
function migrapro_setup() {
	load_theme_textdomain( 'migrapro-header-hero', MIGRAPRO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 74,
		'width'       => 316,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Основное меню', 'migrapro-header-hero' ),
	) );
}
add_action( 'after_setup_theme', 'migrapro_setup' );

/**
 * Load front-end assets.
 */
function migrapro_enqueue_assets() {
	wp_enqueue_style(
		'migrapro-main',
		MIGRAPRO_URI . '/assets/css/main.css',
		array(),
		MIGRAPRO_VERSION
	);

	if ( has_nav_menu( 'primary' ) ) {
		wp_enqueue_script(
			'migrapro-navigation',
			MIGRAPRO_URI . '/assets/js/navigation.js',
			array(),
			MIGRAPRO_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'migrapro_enqueue_assets' );

/**
 * Return an ACF value while preserving intentionally empty saved fields.
 *
 * @param string $name    Field name.
 * @param mixed  $default Default value.
 * @return mixed
 */
function migrapro_get_hero_field( $name, $default = '' ) {
	$page_id = get_queried_object_id();

	if ( $page_id && metadata_exists( 'post', $page_id, $name ) ) {
		return function_exists( 'get_field' ) ? get_field( $name, $page_id ) : get_post_meta( $page_id, $name, true );
	}

	return $default;
}

/**
 * Normalize the optional ACF hero image.
 *
 * @return array{id:int,url:string,alt:string,width:int,height:int}
 */
function migrapro_get_hero_image() {
	$default = array(
		'id'     => 0,
		'url'    => MIGRAPRO_URI . '/assets/images/migrapro-hero.webp',
		'alt'    => '',
		'width'  => 1536,
		'height' => 1024,
	);
	$page_id = get_queried_object_id();
	$value   = null;

	if ( function_exists( 'get_field' ) && $page_id && metadata_exists( 'post', $page_id, 'hero_image' ) ) {
		$value = get_field( 'hero_image', $page_id );
	}

	$attachment_id = is_array( $value ) && isset( $value['ID'] ) ? (int) $value['ID'] : (int) $value;
	if ( ! $attachment_id ) {
		return $default;
	}

	$source = wp_get_attachment_image_src( $attachment_id, 'full' );
	if ( ! $source ) {
		return $default;
	}

	return array(
		'id'     => $attachment_id,
		'url'    => $source[0],
		'alt'    => (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ),
		'width'  => (int) $source[1],
		'height' => (int) $source[2],
	);
}
