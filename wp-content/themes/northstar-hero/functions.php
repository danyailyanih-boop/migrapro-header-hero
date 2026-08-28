<?php
/**
 * Theme bootstrap.
 *
 * @package Northstar_Hero
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Trust only Cloudflare's generated preview host when the local site is tunneled.
 * This keeps asset and admin URLs usable without changing the local database.
 *
 * @return string
 */
function northstar_forwarded_origin() {
	$host = isset( $_SERVER['HTTP_X_FORWARDED_HOST'] ) ? strtolower( trim( wp_unslash( $_SERVER['HTTP_X_FORWARDED_HOST'] ) ) ) : '';
	$host = explode( ',', $host )[0];

	if ( ! $host || ! preg_match( '/^[a-z0-9-]+\\.trycloudflare\\.com$/', $host ) ) {
		return '';
	}

	$_SERVER['HTTPS'] = 'on';
	return 'https://' . $host;
}

$northstar_forwarded_origin = northstar_forwarded_origin();
if ( $northstar_forwarded_origin ) {
	add_filter( 'pre_option_home', function () use ( $northstar_forwarded_origin ) {
		return $northstar_forwarded_origin;
	} );
	add_filter( 'pre_option_siteurl', function () use ( $northstar_forwarded_origin ) {
		return $northstar_forwarded_origin;
	} );
}

$northstar_theme = wp_get_theme();
define( 'NORTHSTAR_VERSION', $northstar_theme->get( 'Version' ) ?: '1.0.0' );

define( 'NORTHSTAR_DIR', get_template_directory() );
define( 'NORTHSTAR_URI', get_template_directory_uri() );

require_once NORTHSTAR_DIR . '/inc/acf-fields.php';
require_once NORTHSTAR_DIR . '/inc/customizer.php';

/**
 * Register theme supports and menu locations.
 */
function northstar_setup() {
	load_theme_textdomain( 'northstar-hero', NORTHSTAR_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 64,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Primary navigation', 'northstar-hero' ),
	) );
}
add_action( 'after_setup_theme', 'northstar_setup' );

/**
 * Load front-end assets.
 */
function northstar_enqueue_assets() {
	wp_enqueue_style(
		'northstar-main',
		NORTHSTAR_URI . '/assets/css/main.css',
		array(),
		NORTHSTAR_VERSION
	);

	wp_enqueue_script(
		'northstar-navigation',
		NORTHSTAR_URI . '/assets/js/navigation.js',
		array(),
		NORTHSTAR_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'northstar_enqueue_assets' );

/**
 * Return an ACF value and gracefully fall back to the Customizer.
 *
 * @param string $name    Field name.
 * @param mixed  $default Default value.
 * @return mixed
 */
function northstar_get_hero_field( $name, $default = '' ) {
	if ( function_exists( 'get_field' ) && is_front_page() ) {
		$value = get_field( $name, get_queried_object_id() );
		if ( false !== $value && null !== $value && '' !== $value ) {
			return $value;
		}
	}

	return get_theme_mod( 'northstar_' . $name, $default );
}

/**
 * Normalize an ACF/Customizer image value for the template.
 *
 * @return array{url:string,alt:string,width:int,height:int}
 */
function northstar_get_hero_image() {
	$default = array(
		'url'    => NORTHSTAR_URI . '/assets/images/hero-visual.svg',
		'alt'    => __( 'Product workspace preview', 'northstar-hero' ),
		'width'  => 720,
		'height' => 700,
	);

	$value = null;
	if ( function_exists( 'get_field' ) && is_front_page() ) {
		$value = get_field( 'hero_image', get_queried_object_id() );
	}
	if ( empty( $value ) ) {
		$value = get_theme_mod( 'northstar_hero_image' );
	}
	if ( empty( $value ) ) {
		return $default;
	}

	$attachment_id = 0;
	if ( is_array( $value ) ) {
		$attachment_id = isset( $value['ID'] ) ? (int) $value['ID'] : 0;
		if ( ! $attachment_id && ! empty( $value['url'] ) ) {
			return array(
				'url'    => esc_url_raw( $value['url'] ),
				'alt'    => ! empty( $value['alt'] ) ? $value['alt'] : $default['alt'],
				'width'  => ! empty( $value['width'] ) ? (int) $value['width'] : $default['width'],
				'height' => ! empty( $value['height'] ) ? (int) $value['height'] : $default['height'],
			);
		}
	} elseif ( is_numeric( $value ) ) {
		$attachment_id = (int) $value;
	} elseif ( is_string( $value ) ) {
		return array_merge( $default, array( 'url' => esc_url_raw( $value ) ) );
	}

	if ( ! $attachment_id ) {
		return $default;
	}

	$source = wp_get_attachment_image_src( $attachment_id, 'full' );
	if ( ! $source ) {
		return $default;
	}

	return array(
		'url'    => $source[0],
		'alt'    => get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ?: $default['alt'],
		'width'  => (int) $source[1],
		'height' => (int) $source[2],
	);
}

/**
 * Seed a minimal editable front page and a genuine WP menu on first activation.
 */
function northstar_seed_demo_content() {
	$front_page_id = (int) get_option( 'page_on_front' );
	if ( ! $front_page_id ) {
		$front_page_id = wp_insert_post( array(
			'post_title'  => __( 'Home', 'northstar-hero' ),
			'post_status' => 'publish',
			'post_type'   => 'page',
		) );
		if ( ! is_wp_error( $front_page_id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $front_page_id );
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu_id = wp_create_nav_menu( __( 'Primary navigation', 'northstar-hero' ) );
		if ( ! is_wp_error( $menu_id ) ) {
			$items = array(
				__( 'Features', 'northstar-hero' ),
				__( 'How it works', 'northstar-hero' ),
				__( 'Pricing', 'northstar-hero' ),
				__( 'Get started', 'northstar-hero' ),
			);
			foreach ( $items as $label ) {
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => $label,
					'menu-item-url'    => home_url( '/#hero' ),
					'menu-item-status' => 'publish',
				) );
			}
			$locations['primary'] = (int) $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}
}
add_action( 'after_switch_theme', 'northstar_seed_demo_content' );
