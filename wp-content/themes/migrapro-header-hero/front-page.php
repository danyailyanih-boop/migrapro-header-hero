<?php
/**
 * Front page: header and hero only.
 *
 * @package Migrapro_Header_Hero
 */

get_header();

$title                = migrapro_get_hero_field( 'hero_title', "Миграционные услуги\nв Москве и Московской области" );
$text                 = migrapro_get_hero_field( 'hero_text', 'РВП, ВНЖ, гражданство РФ: собираем полный пакет документов и ведём дело до результата. Компаниям — легальное оформление иностранных сотрудников.' );
$direction            = migrapro_get_hero_field( 'hero_direction', 'Выберите свой путь.' );
$primary_label        = migrapro_get_hero_field( 'hero_primary_label', 'Бесплатная консультация' );
$primary_url          = migrapro_get_hero_field( 'hero_primary_url', 'https://migra-pro.com/online_consult' );
$secondary_label      = migrapro_get_hero_field( 'hero_secondary_label', 'Смотреть услуги и цены' );
$secondary_url        = migrapro_get_hero_field( 'hero_secondary_url', 'https://migra-pro.com/uslugi' );
$foreign_eyebrow      = migrapro_get_hero_field( 'hero_foreign_eyebrow', 'Иностранным гражданам' );
$foreign_title        = migrapro_get_hero_field( 'hero_foreign_title', 'Оформляю статус себе или семье' );
$foreign_text         = migrapro_get_hero_field( 'hero_foreign_text', 'РВП, ВНЖ, гражданство РФ. Проверим основание, соберём документы, подадим без ошибок. Не знаете, с чего начать — начните с консультации.' );
$business_eyebrow     = migrapro_get_hero_field( 'hero_business_eyebrow', 'Работодателям' );
$business_title       = migrapro_get_hero_field( 'hero_business_title', 'Оформляю иностранных сотрудников' );
$business_text        = migrapro_get_hero_field( 'hero_business_text', 'Разрешения на работу, ВКС, кадровые уведомления в МВД. Более 10 лет в миграционном праве, работаем с компаниями Москвы и области.' );
$business_label       = migrapro_get_hero_field( 'hero_business_label', 'Решение для работодателей' );
$business_url         = migrapro_get_hero_field( 'hero_business_url', 'https://migra-pro.com/rnr' );
$offices_text         = migrapro_get_hero_field( 'hero_offices_text', 'ОФИСЫ В ПОДОЛЬСКЕ И ОДИНЦОВО' );
$area_text            = migrapro_get_hero_field( 'hero_area_text', 'РАБОТАЕМ ПО МОСКВЕ И МОСКОВСКОЙ ОБЛАСТИ' );
$hero_image           = migrapro_get_hero_image();

if ( ! is_string( $title ) || '' === trim( $title ) ) {
	$title = get_the_title() ?: 'МиграПро';
}
if ( ! is_string( $foreign_title ) || '' === trim( $foreign_title ) ) {
	$foreign_title = $foreign_eyebrow ?: 'Иностранным гражданам';
}
if ( ! is_string( $business_title ) || '' === trim( $business_title ) ) {
	$business_title = $business_eyebrow ?: 'Работодателям';
}
?>
<main id="main-content" class="site-main">
	<section id="hero" class="hero" aria-labelledby="hero-title">
		<div class="hero__inner container">
			<figure class="hero__media">
				<?php if ( $hero_image['id'] ) : ?>
					<?php
					echo wp_get_attachment_image(
						$hero_image['id'],
						'full',
						false,
						array(
							'class'         => 'hero__image',
							'fetchpriority' => 'high',
							'loading'       => 'eager',
							'decoding'      => 'async',
							'sizes'         => '(max-width: 1199px) 100vw, 49vw',
						)
					);
					?>
				<?php else : ?>
					<img class="hero__image" src="<?php echo esc_url( $hero_image['url'] ); ?>" alt="" width="<?php echo esc_attr( $hero_image['width'] ); ?>" height="<?php echo esc_attr( $hero_image['height'] ); ?>" fetchpriority="high" decoding="async">
				<?php endif; ?>
			</figure>

			<div class="hero__copy">
				<h1 id="hero-title" class="hero__title"><?php echo nl2br( esc_html( $title ) ); ?></h1>
				<?php if ( $text ) : ?>
					<p class="hero__lead"><?php echo nl2br( esc_html( $text ) ); ?></p>
				<?php endif; ?>
				<?php if ( $direction ) : ?>
					<p class="hero__direction"><?php echo esc_html( $direction ); ?></p>
				<?php endif; ?>
			</div>

			<div class="hero__content">
				<div class="hero__cards">
					<article class="path-card">
						<div class="path-card__copy">
							<?php if ( $foreign_eyebrow ) : ?>
								<p class="path-card__eyebrow"><?php echo esc_html( $foreign_eyebrow ); ?></p>
							<?php endif; ?>
							<h2><?php echo esc_html( $foreign_title ); ?></h2>
							<?php if ( $foreign_text ) : ?>
								<p class="path-card__text"><?php echo esc_html( $foreign_text ); ?></p>
							<?php endif; ?>
						</div>

						<div class="path-card__actions">
							<?php if ( $primary_label && $primary_url ) : ?>
								<a class="button button--primary" href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $primary_label ); ?></a>
							<?php endif; ?>
							<?php if ( $secondary_label && $secondary_url ) : ?>
								<a class="button button--secondary" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_label ); ?></a>
							<?php endif; ?>
						</div>
					</article>

					<article class="path-card">
						<div class="path-card__copy">
							<?php if ( $business_eyebrow ) : ?>
								<p class="path-card__eyebrow"><?php echo esc_html( $business_eyebrow ); ?></p>
							<?php endif; ?>
							<h2><?php echo esc_html( $business_title ); ?></h2>
							<?php if ( $business_text ) : ?>
								<p class="path-card__text"><?php echo esc_html( $business_text ); ?></p>
							<?php endif; ?>
						</div>

						<?php if ( $business_label && $business_url ) : ?>
							<div class="path-card__actions">
								<a class="button button--primary button--arrow" href="<?php echo esc_url( $business_url ); ?>">
									<?php echo esc_html( $business_label ); ?>
									<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
								</a>
							</div>
						<?php endif; ?>
					</article>
				</div>

				<?php if ( $offices_text || $area_text ) : ?>
					<aside class="hero__info" aria-label="<?php esc_attr_e( 'География работы', 'migrapro-header-hero' ); ?>">
						<?php if ( $offices_text ) : ?><p><?php echo esc_html( $offices_text ); ?></p><?php endif; ?>
						<?php if ( $area_text ) : ?><p><?php echo esc_html( $area_text ); ?></p><?php endif; ?>
					</aside>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
