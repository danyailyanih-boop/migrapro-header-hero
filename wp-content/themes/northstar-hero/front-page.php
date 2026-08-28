<?php
/**
 * Front page: header and hero only.
 *
 * @package Northstar_Hero
 */

get_header();

$eyebrow     = northstar_get_hero_field( 'hero_eyebrow', __( 'A smarter way to work', 'northstar-hero' ) );
$title       = northstar_get_hero_field( 'hero_title', __( "Turn ambitious ideas\ninto meaningful work", 'northstar-hero' ) );
$text        = northstar_get_hero_field( 'hero_text', __( 'Plan, collaborate, and move forward with a workspace designed to keep your team in flow.', 'northstar-hero' ) );
$button      = northstar_get_hero_field( 'hero_button_label', __( 'Start a project', 'northstar-hero' ) );
$button_url  = northstar_get_hero_field( 'hero_button_url', '#' );
$hero_image  = northstar_get_hero_image();
?>
<main id="main-content" class="site-main">
	<section id="hero" class="hero" aria-labelledby="hero-title">
		<div class="hero__inner container">
			<div class="hero__copy">
				<?php if ( $eyebrow ) : ?>
					<p class="hero__eyebrow"><span aria-hidden="true"></span><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>

				<h1 id="hero-title" class="hero__title"><?php echo nl2br( esc_html( $title ) ); ?></h1>

				<?php if ( $text ) : ?>
					<div class="hero__text"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
				<?php endif; ?>

				<?php if ( $button && $button_url ) : ?>
					<a class="hero__button" href="<?php echo esc_url( $button_url ); ?>">
						<span><?php echo esc_html( $button ); ?></span>
						<svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true" focusable="false"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</a>
				<?php endif; ?>

				<p class="hero__note"><?php esc_html_e( 'No credit card required · Set up in minutes', 'northstar-hero' ); ?></p>
			</div>

			<figure class="hero__media">
				<div class="hero__media-backdrop" aria-hidden="true"></div>
				<img
					class="hero__image"
					src="<?php echo esc_url( $hero_image['url'] ); ?>"
					alt="<?php echo esc_attr( $hero_image['alt'] ); ?>"
					width="<?php echo esc_attr( $hero_image['width'] ); ?>"
					height="<?php echo esc_attr( $hero_image['height'] ); ?>"
					fetchpriority="high"
					decoding="async"
				>
			</figure>
		</div>
	</section>
</main>
<?php
get_footer();
