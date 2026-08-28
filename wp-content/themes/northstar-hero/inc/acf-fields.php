<?php
/**
 * ACF field definitions for the editable hero.
 *
 * @package Northstar_Hero
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the local field group when ACF is active.
 */
function northstar_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_northstar_hero',
		'title'  => __( 'Hero section', 'northstar-hero' ),
		'fields' => array(
			array(
				'key'           => 'field_northstar_hero_eyebrow',
				'label'         => __( 'Eyebrow', 'northstar-hero' ),
				'name'          => 'hero_eyebrow',
				'type'          => 'text',
				'default_value' => __( 'A smarter way to work', 'northstar-hero' ),
			),
			array(
				'key'           => 'field_northstar_hero_title',
				'label'         => __( 'Heading', 'northstar-hero' ),
				'name'          => 'hero_title',
				'type'          => 'textarea',
				'rows'          => 3,
				'new_lines'     => '',
				'default_value' => __( "Turn ambitious ideas\ninto meaningful work", 'northstar-hero' ),
				'instructions'  => __( 'Line breaks are preserved. Long words wrap safely.', 'northstar-hero' ),
			),
			array(
				'key'           => 'field_northstar_hero_text',
				'label'         => __( 'Description', 'northstar-hero' ),
				'name'          => 'hero_text',
				'type'          => 'textarea',
				'rows'          => 4,
				'new_lines'     => 'wpautop',
				'default_value' => __( 'Plan, collaborate, and move forward with a workspace designed to keep your team in flow.', 'northstar-hero' ),
			),
			array(
				'key'           => 'field_northstar_hero_button_label',
				'label'         => __( 'Button label', 'northstar-hero' ),
				'name'          => 'hero_button_label',
				'type'          => 'text',
				'default_value' => __( 'Start a project', 'northstar-hero' ),
			),
			array(
				'key'           => 'field_northstar_hero_button_url',
				'label'         => __( 'Button URL', 'northstar-hero' ),
				'name'          => 'hero_button_url',
				'type'          => 'url',
				'default_value' => '#',
			),
			array(
				'key'           => 'field_northstar_hero_image',
				'label'         => __( 'Hero image', 'northstar-hero' ),
				'name'          => 'hero_image',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'large',
				'library'       => 'all',
				'mime_types'    => 'jpg,jpeg,png,webp,avif,svg',
				'instructions'  => __( 'Recommended: at least 1200 × 1100 px. The image is contained and never distorts the layout.', 'northstar-hero' ),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'page_type',
					'operator' => '==',
					'value'    => 'front_page',
				),
			),
		),
		'position'              => 'acf_after_title',
		'style'                 => 'seamless',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
		'show_in_rest'          => 1,
	) );
}
add_action( 'acf/init', 'northstar_register_acf_fields' );

/**
 * Show a clear dependency notice without breaking the front end.
 */
function northstar_acf_notice() {
	if ( function_exists( 'acf_add_local_field_group' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	?>
	<div class="notice notice-info is-dismissible">
		<p><?php esc_html_e( 'Northstar Hero works without plugins, but install Advanced Custom Fields to edit the hero directly on the Home page. A Customizer fallback is available under Appearance → Customize.', 'northstar-hero' ); ?></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'northstar_acf_notice' );
