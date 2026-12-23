<?php
/**
 * Theme header template with hardcoded primary navigation.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nav_items = aleem_get_nav_items();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">Skip to content</a>

<header class="site-header" data-site-header>
	<div class="site-header__inner container">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> Home">
			<span class="site-brand__mark" aria-hidden="true">
				<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="20" cy="20" r="18.5" stroke="currentColor" stroke-width="1.5"/>
					<path d="M9 26.5C13 22 17.5 21.5 21.5 23.5C25 25.2 28 24.5 31 22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
					<path d="M13 29C17 26.5 23 26.5 28 29" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
					<path d="M20 22V12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
					<path d="M20 15.5C17.2 14.8 15.5 13 15.5 10.5C18 10.5 19.7 12.2 20 15.5Z" fill="currentColor" opacity="0.85"/>
					<path d="M20 17.5C22.8 16.8 24.5 15 24.5 12.5C22 12.5 20.3 14.2 20 17.5Z" fill="currentColor" opacity="0.65"/>
				</svg>
			</span>
			<span class="site-brand__text">
				<span class="site-brand__title">Aleem Heritage Farm</span>
				<span class="site-brand__tagline">Pastures, Orchard &amp; Sanctuary</span>
			</span>
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Toggle navigation">
			<span class="nav-toggle__line"></span>
			<span class="nav-toggle__line"></span>
			<span class="nav-toggle__line"></span>
		</button>

		<nav class="site-nav" id="primary-navigation" aria-label="Main Navigation">
			<ul class="site-nav__list">
				<?php foreach ( $nav_items as $item ) : ?>
					<li class="site-nav__item <?php echo $item['active'] ? 'is-active' : ''; ?>">
						<a href="<?php echo esc_url( $item['url'] ); ?>" <?php echo $item['active'] ? 'aria-current="page"' : ''; ?>>
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="site-nav__cta" href="<?php echo esc_url( home_url( '/location/' ) ); ?>">Visit Us</a>
		</nav>
	</div>
</header>

<main id="main-content" class="site-main">
