<?php
/**
 * 404 Not Found template.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/page-banner' );
?>

<section class="page-shell section-pad">
	<div class="container page-layout page-layout--single">
		<div class="page-article not-found-box">
			<h2>Let us guide you back to the farmstead</h2>
			<p>The page you were looking for may have moved with the seasons. Use the main links above or return to the homepage.</p>
			<p><a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Return Home &rarr;</a></p>
		</div>
	</div>
</section>

<?php
get_footer();
