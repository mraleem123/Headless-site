<?php
/**
 * Events archive template.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/page-banner' );

$events_query = new WP_Query(
	array(
		'post_type'      => 'events',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'meta_key'       => 'event_date',
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
		'paged'          => max( 1, get_query_var( 'paged' ) ),
	)
);
?>

<section class="archive-shell section-pad">
	<div class="container">
		<?php if ( $events_query->have_posts() ) : ?>
			<div class="card-grid">
				<?php
				while ( $events_query->have_posts() ) :
					$events_query->the_post();
					$raw_date  = (string) aleem_get_field( 'event_date', get_the_ID() );
					$date      = aleem_format_event_date( $raw_date );
					$time      = (string) aleem_get_field( 'event_time', get_the_ID() );
					$location  = (string) aleem_get_field( 'event_location', get_the_ID() );
					$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'aleem-card' );
					if ( ! $thumb_url ) {
						$thumb_url = get_template_directory_uri() . '/images/akbar-nemati-AoemK7m1LDc-unsplash.webp';
					}
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'story-card story-card--event gs-reveal' ); ?>>
						<a class="story-card__media" href="<?php the_permalink(); ?>">
							<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
							<div class="event-badge" aria-label="<?php echo esc_attr( $date['full'] ); ?>">
								<span class="event-badge__month"><?php echo esc_html( $date['month'] ); ?></span>
								<span class="event-badge__day"><?php echo esc_html( $date['day'] ); ?></span>
							</div>
						</a>
						<div class="story-card__body">
							<p class="story-card__meta">
								<?php
								$meta_parts = array_filter( array( $date['full'], $time, $location ) );
								echo esc_html( implode( ' · ', $meta_parts ) );
								?>
							</p>
							<h2 class="story-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="story-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<a class="story-card__link" href="<?php the_permalink(); ?>">Event Details &rarr;</a>
						</div>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<p class="empty-state">No upcoming events are scheduled yet. Please check back soon.</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
