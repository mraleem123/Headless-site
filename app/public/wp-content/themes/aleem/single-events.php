<?php
/**
 * Single event detail template.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$raw_date   = (string) aleem_get_field( 'event_date', get_the_ID() );
	$date       = aleem_format_event_date( $raw_date );
	$time       = (string) aleem_get_field( 'event_time', get_the_ID() );
	$location   = (string) aleem_get_field( 'event_location', get_the_ID() );
	$events_url = get_post_type_archive_link( 'events' ) ? get_post_type_archive_link( 'events' ) : home_url( '/events/' );
	?>

	<?php get_template_part( 'template-parts/page-banner' ); ?>

	<section class="page-shell section-pad">
		<div class="container page-layout page-layout--with-sidebar">
			<aside class="section-sidebar gs-reveal" aria-label="Event Information">
				<div class="section-sidebar__card">
					<p class="section-sidebar__eyebrow">Event Schedule</p>
					<h2 class="section-sidebar__title">Gathering Details</h2>
					<dl class="event-details-list">
						<div>
							<dt>Date</dt>
							<dd><?php echo esc_html( $date['full'] ); ?></dd>
						</div>
						<?php if ( $time ) : ?>
							<div>
								<dt>Time</dt>
								<dd><?php echo esc_html( $time ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $location ) : ?>
							<div>
								<dt>Farm Area</dt>
								<dd><?php echo esc_html( $location ); ?></dd>
							</div>
						<?php endif; ?>
					</dl>
				</div>

				<div class="section-sidebar__visit">
					<h3>Arrival Notes</h3>
					<p>Wear comfortable boots for grass trails. Parking is beside the Orchard Barn.</p>
					<a href="<?php echo esc_url( home_url( '/location/' ) ); ?>">Directions &rarr;</a>
				</div>
			</aside>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article gs-reveal' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="article-featured-image">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<div class="article-footer-nav">
					<a class="btn btn--ghost" href="<?php echo esc_url( $events_url ); ?>">&larr; Back to All Events</a>
				</div>
			</article>
		</div>
	</section>

<?php
endwhile;

get_footer();
