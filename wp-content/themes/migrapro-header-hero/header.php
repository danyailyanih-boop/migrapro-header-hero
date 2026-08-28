<?php
/**
 * Site header.
 *
 * @package Migrapro_Header_Hero
 */

$has_primary_menu = has_nav_menu( 'primary' );
$consultation_url = migrapro_get_hero_field( 'hero_primary_url', 'https://migra-pro.com/online_consult' );
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.remove('no-js');document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Перейти к содержимому', 'migrapro-header-hero' ); ?></a>

<header class="site-header" data-site-header>
	<div class="site-header__card container">
		<div class="site-header__top">
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<img src="<?php echo esc_url( MIGRAPRO_URI . '/assets/images/migrapro-logo.png' ); ?>" width="574" height="122" alt="<?php esc_attr_e( 'МиграПро — российское миграционное агентство', 'migrapro-header-hero' ); ?>">
					</a>
				<?php endif; ?>
			</div>

			<div class="site-header__contacts">
				<div class="header-socials" aria-hidden="true">
					<span class="header-social header-social--max">M</span>
					<span class="header-social header-social--telegram">
						<svg viewBox="0 0 24 24" width="24" height="24"><path d="m21.5 3.2-3 16.2c-.2 1.1-.9 1.4-1.8.9l-4.6-3.4-2.2 2.2c-.2.2-.5.5-.9.5l.3-4.7 8.6-7.8c.4-.3-.1-.5-.6-.2L6.7 13.6l-4.6-1.4c-1-.3-1-1 .2-1.5L20.2 3.8c.8-.3 1.6.2 1.3-.6Z" fill="currentColor"/></svg>
					</span>
				</div>

				<div class="header-phone">
					<a href="tel:+74958590051">+7 (495) 859-00-51</a>
					<span><?php esc_html_e( 'Пн–Пт: 09:00–18:00', 'migrapro-header-hero' ); ?></span>
				</div>

				<?php if ( $consultation_url ) : ?>
					<a class="header-consultation" href="<?php echo esc_url( $consultation_url ); ?>"><?php esc_html_e( 'Бесплатная консультация', 'migrapro-header-hero' ); ?></a>
				<?php endif; ?>
			</div>

			<div class="site-header__mobile-actions">
				<a class="header-icon-button" href="tel:+74958590051" aria-label="<?php esc_attr_e( 'Позвонить', 'migrapro-header-hero' ); ?>">
					<svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path d="M7.3 3.5 9 7.3c.2.5.1 1-.3 1.4L7.4 10a15.5 15.5 0 0 0 6.6 6.6l1.3-1.3c.4-.4.9-.5 1.4-.3l3.8 1.7c.5.2.8.7.7 1.3l-.3 2c-.1.7-.7 1.2-1.4 1.2A17.7 17.7 0 0 1 2.8 4.5c0-.7.5-1.3 1.2-1.4l2-.3c.6-.1 1.1.2 1.3.7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>

				<?php if ( $has_primary_menu ) : ?>
					<button class="header-icon-button menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e( 'Открыть меню', 'migrapro-header-hero' ); ?>" data-menu-toggle>
						<span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
					</button>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $has_primary_menu ) : ?>
			<div class="site-header__bottom">
				<nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Основное меню', 'migrapro-header-hero' ); ?>" data-primary-nav>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-menu',
						'fallback_cb'    => false,
						'depth'          => 1,
					) );
					?>
				</nav>

				<div class="header-rating" aria-label="<?php esc_attr_e( 'Рейтинг 4,8 на Яндекс Картах и 2ГИС', 'migrapro-header-hero' ); ?>">
					<span aria-hidden="true">★★★★★</span>
					<strong><?php esc_html_e( '4,8 на Яндекс.Картах и 2ГИС', 'migrapro-header-hero' ); ?></strong>
				</div>
			</div>
		<?php endif; ?>
	</div>
</header>
