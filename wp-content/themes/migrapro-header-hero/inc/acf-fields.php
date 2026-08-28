<?php
/**
 * ACF field definitions for the editable hero.
 *
 * @package Migrapro_Header_Hero
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the local field group when ACF is active.
 */
function migrapro_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_migrapro_hero',
		'title'  => __( 'Первый экран', 'migrapro-header-hero' ),
		'fields' => array(
			array(
				'key'           => 'field_migrapro_hero_title',
				'label'         => __( 'Заголовок', 'migrapro-header-hero' ),
				'name'          => 'hero_title',
				'type'          => 'textarea',
				'rows'          => 2,
				'new_lines'     => '',
				'default_value' => "Миграционные услуги\nв Москве и Московской области",
				'instructions'  => __( 'Переносы строк сохраняются. Рекомендуется не более 90 символов.', 'migrapro-header-hero' ),
			),
			array(
				'key'           => 'field_migrapro_hero_text',
				'label'         => __( 'Описание', 'migrapro-header-hero' ),
				'name'          => 'hero_text',
				'type'          => 'textarea',
				'rows'          => 4,
				'new_lines'     => '',
				'default_value' => 'РВП, ВНЖ, гражданство РФ: собираем полный пакет документов и ведём дело до результата. Компаниям — легальное оформление иностранных сотрудников.',
			),
			array(
				'key'           => 'field_migrapro_hero_direction',
				'label'         => __( 'Подводка к карточкам', 'migrapro-header-hero' ),
				'name'          => 'hero_direction',
				'type'          => 'text',
				'default_value' => 'Выберите свой путь.',
			),
			array(
				'key'           => 'field_migrapro_hero_image',
				'label'         => __( 'Изображение', 'migrapro-header-hero' ),
				'name'          => 'hero_image',
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'large',
				'library'       => 'all',
				'mime_types'    => 'jpg,jpeg,png,webp,avif',
				'instructions'  => __( 'Рекомендуемый формат: 3:2, не менее 1200 × 800 px.', 'migrapro-header-hero' ),
			),
			array(
				'key'       => 'field_migrapro_foreign_tab',
				'label'     => __( 'Карточка иностранных граждан', 'migrapro-header-hero' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_migrapro_foreign_eyebrow',
				'label'         => __( 'Надзаголовок', 'migrapro-header-hero' ),
				'name'          => 'hero_foreign_eyebrow',
				'type'          => 'text',
				'default_value' => 'Иностранным гражданам',
			),
			array(
				'key'           => 'field_migrapro_foreign_title',
				'label'         => __( 'Заголовок карточки', 'migrapro-header-hero' ),
				'name'          => 'hero_foreign_title',
				'type'          => 'text',
				'default_value' => 'Оформляю статус себе или семье',
			),
			array(
				'key'           => 'field_migrapro_foreign_text',
				'label'         => __( 'Текст карточки', 'migrapro-header-hero' ),
				'name'          => 'hero_foreign_text',
				'type'          => 'textarea',
				'rows'          => 4,
				'new_lines'     => '',
				'default_value' => 'РВП, ВНЖ, гражданство РФ. Проверим основание, соберём документы, подадим без ошибок. Не знаете, с чего начать — начните с консультации.',
			),
			array(
				'key'           => 'field_migrapro_primary_label',
				'label'         => __( 'Текст основной кнопки', 'migrapro-header-hero' ),
				'name'          => 'hero_primary_label',
				'type'          => 'text',
				'default_value' => 'Бесплатная консультация',
			),
			array(
				'key'           => 'field_migrapro_primary_url',
				'label'         => __( 'Ссылка основной кнопки', 'migrapro-header-hero' ),
				'name'          => 'hero_primary_url',
				'type'          => 'url',
				'default_value' => 'https://migra-pro.com/online_consult',
			),
			array(
				'key'           => 'field_migrapro_secondary_label',
				'label'         => __( 'Текст второй кнопки', 'migrapro-header-hero' ),
				'name'          => 'hero_secondary_label',
				'type'          => 'text',
				'default_value' => 'Смотреть услуги и цены',
			),
			array(
				'key'           => 'field_migrapro_secondary_url',
				'label'         => __( 'Ссылка второй кнопки', 'migrapro-header-hero' ),
				'name'          => 'hero_secondary_url',
				'type'          => 'url',
				'default_value' => 'https://migra-pro.com/uslugi',
			),
			array(
				'key'       => 'field_migrapro_business_tab',
				'label'     => __( 'Карточка работодателей', 'migrapro-header-hero' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_migrapro_business_eyebrow',
				'label'         => __( 'Надзаголовок', 'migrapro-header-hero' ),
				'name'          => 'hero_business_eyebrow',
				'type'          => 'text',
				'default_value' => 'Работодателям',
			),
			array(
				'key'           => 'field_migrapro_business_title',
				'label'         => __( 'Заголовок карточки', 'migrapro-header-hero' ),
				'name'          => 'hero_business_title',
				'type'          => 'text',
				'default_value' => 'Оформляю иностранных сотрудников',
			),
			array(
				'key'           => 'field_migrapro_business_text',
				'label'         => __( 'Текст карточки', 'migrapro-header-hero' ),
				'name'          => 'hero_business_text',
				'type'          => 'textarea',
				'rows'          => 4,
				'new_lines'     => '',
				'default_value' => 'Разрешения на работу, ВКС, кадровые уведомления в МВД. Более 10 лет в миграционном праве, работаем с компаниями Москвы и области.',
			),
			array(
				'key'           => 'field_migrapro_business_label',
				'label'         => __( 'Текст кнопки', 'migrapro-header-hero' ),
				'name'          => 'hero_business_label',
				'type'          => 'text',
				'default_value' => 'Решение для работодателей',
			),
			array(
				'key'           => 'field_migrapro_business_url',
				'label'         => __( 'Ссылка кнопки', 'migrapro-header-hero' ),
				'name'          => 'hero_business_url',
				'type'          => 'url',
				'default_value' => 'https://migra-pro.com/rnr',
			),
			array(
				'key'       => 'field_migrapro_location_tab',
				'label'     => __( 'География', 'migrapro-header-hero' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_migrapro_offices_text',
				'label'         => __( 'Офисы', 'migrapro-header-hero' ),
				'name'          => 'hero_offices_text',
				'type'          => 'text',
				'default_value' => 'ОФИСЫ В ПОДОЛЬСКЕ И ОДИНЦОВО',
			),
			array(
				'key'           => 'field_migrapro_area_text',
				'label'         => __( 'Регион работы', 'migrapro-header-hero' ),
				'name'          => 'hero_area_text',
				'type'          => 'text',
				'default_value' => 'РАБОТАЕМ ПО МОСКВЕ И МОСКОВСКОЙ ОБЛАСТИ',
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
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
		'show_in_rest'          => 1,
	) );
}
add_action( 'acf/init', 'migrapro_register_acf_fields' );

/**
 * Explain the optional dependency without breaking the front end.
 */
function migrapro_acf_notice() {
	if ( function_exists( 'acf_add_local_field_group' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<p><?php esc_html_e( 'Установите Advanced Custom Fields, чтобы редактировать первый экран на главной странице.', 'migrapro-header-hero' ); ?></p>
	</div>
	<?php
}
add_action( 'admin_notices', 'migrapro_acf_notice' );
