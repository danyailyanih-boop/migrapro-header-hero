<?php
/**
 * Native fallback controls for installations without ACF.
 *
 * @package Northstar_Hero
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register hero controls in the WordPress Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function northstar_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'northstar_hero', array(
		'title'       => __( 'Hero section', 'northstar-hero' ),
		'description' => __( 'Fallback controls. When ACF fields contain values, ACF takes priority.', 'northstar-hero' ),
		'priority'    => 30,
	) );

	$settings = array(
		'hero_eyebrow' => array(
			'label'    => __( 'Eyebrow', 'northstar-hero' ),
			'default'  => __( 'A smarter way to work', 'northstar-hero' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'hero_title' => array(
			'label'    => __( 'Heading', 'northstar-hero' ),
			'default'  => __( "Turn ambitious ideas\ninto meaningful work", 'northstar-hero' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'hero_text' => array(
			'label'    => __( 'Description', 'northstar-hero' ),
			'default'  => __( 'Plan, collaborate, and move forward with a workspace designed to keep your team in flow.', 'northstar-hero' ),
			'type'     => 'textarea',
			'sanitize' => 'wp_kses_post',
		),
		'hero_button_label' => array(
			'label'    => __( 'Button label', 'northstar-hero' ),
			'default'  => __( 'Start a project', 'northstar-hero' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'hero_button_url' => array(
			'label'    => __( 'Button URL', 'northstar-hero' ),
			'default'  => '#',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
	);

	foreach ( $settings as $name => $config ) {
		$id = 'northstar_' . $name;
		$wp_customize->add_setting( $id, array(
			'default'           => $config['default'],
			'sanitize_callback' => $config['sanitize'],
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $config['label'],
			'section' => 'northstar_hero',
			'type'    => $config['type'],
		) );
	}

	$wp_customize->add_setting( 'northstar_hero_image', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control(
		$wp_customize,
		'northstar_hero_image',
		array(
			'label'     => __( 'Hero image', 'northstar-hero' ),
			'section'   => 'northstar_hero',
			'mime_type' => 'image',
		)
	) );
}
add_action( 'customize_register', 'northstar_customize_register' );
