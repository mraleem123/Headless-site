<?php
/**
 * Interior page banner with breadcrumbs and unique/fallback image support.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$banner = aleem_get_banner_data();
?>
<section class="page-banner" aria-label="Page Header">
	<div class="page-banner__media">
		<img src="<?php echo esc_url( $banner['image_url'] ); ?>" alt="<?php echo esc_attr( $banner['image_alt'] ); ?>" loading="eager">
		<div class="page-banner__scrim" aria-hidden="true"></div>
	</div>

	<div class="container page-banner__content">
		<?php aleem_render_breadcrumbs(); ?>
		<h1 class="page-banner__title gs-banner-reveal"><?php echo esc_html( $banner['title'] ); ?></h1>
		<?php if ( ! empty( $banner['subtitle'] ) ) : ?>
			<p class="page-banner__subtitle gs-banner-reveal"><?php echo esc_html( $banner['subtitle'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
