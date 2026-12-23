<?php
/**
 * Homepage template: SCF Hero Slideshow, Latest News + Upcoming Events two-column section, and Three.js pasture experience.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$front_id = get_queried_object_id();
$slides   = aleem_get_hero_slides( $front_id );

$news_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
	)
);

$events_query = aleem_get_upcoming_events( 3 );
$news_page_id = (int) get_option( 'page_for_posts' );
$news_url     = $news_page_id ? get_permalink( $news_page_id ) : home_url( '/news/' );
$events_url   = get_post_type_archive_link( 'events' ) ? get_post_type_archive_link( 'events' ) : home_url( '/events/' );
?>

<section class="hero-slideshow" data-hero-slideshow aria-label="Farm Highlights Slideshow">
	<div class="hero-slideshow__track">
		<?php foreach ( $slides as $index => $slide ) : ?>
			<article class="hero-slide <?php echo 0 === $index ? 'is-active' : ''; ?>" data-hero-slide aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>">
				<div class="hero-slide__media">
					<img src="<?php echo esc_url( $slide['image_url'] ); ?>" alt="<?php echo esc_attr( $slide['image_alt'] ); ?>" loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>">
					<div class="hero-slide__overlay" aria-hidden="true"></div>
				</div>
				<div class="container">
					<div class="hero-slide__content">
						<span class="hero-slide__eyebrow">Aleem Heritage Farm</span>
						<h1 class="hero-slide__headline"><?php echo esc_html( $slide['headline'] ); ?></h1>
						<?php if ( ! empty( $slide['subtext'] ) ) : ?>
							<p class="hero-slide__subtext"><?php echo esc_html( $slide['subtext'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $slide['link_url'] ) ) : ?>
							<div class="hero-slide__actions">
								<a class="btn btn--primary" href="<?php echo esc_url( $slide['link_url'] ); ?>">
									<?php echo esc_html( $slide['cta_label'] ); ?>
									<span aria-hidden="true">&rarr;</span>
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>

	<?php if ( count( $slides ) > 1 ) : ?>
		<div class="container hero-slideshow__controls">
			<div class="hero-slideshow__dots" role="tablist" aria-label="Choose slide">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<button
						type="button"
						class="hero-slideshow__dot <?php echo 0 === $index ? 'is-active' : ''; ?>"
						data-hero-dot="<?php echo esc_attr( (string) $index ); ?>"
						aria-label="Go to slide <?php echo esc_attr( (string) ( $index + 1 ) ); ?>"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>">
					</button>
				<?php endforeach; ?>
			</div>
			<div class="hero-slideshow__arrows">
				<button type="button" class="hero-arrow" data-hero-prev aria-label="Previous slide">&larr;</button>
				<button type="button" class="hero-arrow" data-hero-next aria-label="Next slide">&rarr;</button>
			</div>
		</div>
	<?php endif; ?>
</section>

<section class="home-dual section-pad">
	<div class="container home-dual__grid">
		<div class="home-dual__col gs-reveal-group">
			<header class="section-header">
				<div>
					<p class="section-eyebrow">Field Journal</p>
					<h2 class="section-title">Latest News</h2>
				</div>
				<a class="section-link" href="<?php echo esc_url( $news_url ); ?>">All News &rarr;</a>
			</header>

			<?php if ( $news_query->have_posts() ) : ?>
				<div class="feed-list">
					<?php
					while ( $news_query->have_posts() ) :
						$news_query->the_post();
						$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'aleem-card' );
						if ( ! $thumb_url ) {
							$thumb_url = get_template_directory_uri() . '/images/graphic-node-dm-9lIgr_K0-unsplash.webp';
						}
						?>
						<article class="feed-card gs-reveal">
							<a class="feed-card__thumb" href="<?php the_permalink(); ?>">
								<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
							</a>
							<div class="feed-card__body">
								<time class="feed-card__meta" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
									<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
								</time>
								<h3 class="feed-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="feed-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<p class="empty-state">Seasonal farm stories are being harvested soon.</p>
			<?php endif; ?>
		</div>

		<div class="home-dual__col gs-reveal-group">
			<header class="section-header">
				<div>
					<p class="section-eyebrow">Calendar on the Land</p>
					<h2 class="section-title">Upcoming Events</h2>
				</div>
				<a class="section-link" href="<?php echo esc_url( $events_url ); ?>">All Events &rarr;</a>
			</header>

			<?php if ( $events_query->have_posts() ) : ?>
				<div class="feed-list">
					<?php
					while ( $events_query->have_posts() ) :
						$events_query->the_post();
						$raw_date = (string) aleem_get_field( 'event_date', get_the_ID() );
						$date     = aleem_format_event_date( $raw_date );
						$time     = (string) aleem_get_field( 'event_time', get_the_ID() );
						$location = (string) aleem_get_field( 'event_location', get_the_ID() );
						$thumb    = get_the_post_thumbnail_url( get_the_ID(), 'aleem-card' );
						if ( ! $thumb ) {
							$thumb = get_template_directory_uri() . '/images/akbar-nemati-AoemK7m1LDc-unsplash.webp';
						}
						?>
						<article class="feed-card feed-card--event gs-reveal">
							<a class="feed-card__thumb" href="<?php the_permalink(); ?>">
								<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
								<div class="event-badge" aria-label="<?php echo esc_attr( $date['full'] ); ?>">
									<span class="event-badge__month"><?php echo esc_html( $date['month'] ); ?></span>
									<span class="event-badge__day"><?php echo esc_html( $date['day'] ); ?></span>
								</div>
							</a>
							<div class="feed-card__body">
								<p class="feed-card__meta">
									<?php
									$meta_parts = array_filter( array( $date['full'], $time, $location ) );
									echo esc_html( implode( ' · ', $meta_parts ) );
									?>
								</p>
								<h3 class="feed-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="feed-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<p class="empty-state">New farm gatherings will be posted shortly.</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="sanctuary-showcase section-pad">
	<div class="container sanctuary-showcase__grid">
		<div class="sanctuary-showcase__copy gs-reveal">
			<p class="section-eyebrow">A Quiet Pasture Sanctuary</p>
			<h2 class="section-title">Come Walk the Hills &amp; Meet Our Animals</h2>
			<p class="sanctuary-showcase__lead">
				Beyond the barn gate, sunlit hillsides slope down to Willow Creek. Our sheep graze beneath century-old oaks, red foxes slip through the tall meadow grass at dusk, and visitors are invited to slow their pace for an afternoon in the open air.
			</p>
			<ul class="sanctuary-highlights">
				<li>Guided weekend pasture walks and seasonal orchard tastings</li>
				<li>Creekside forest paths and wildlife observation overlooks</li>
				<li>Family-friendly barn visits with gentle heritage sheep and barn cats</li>
			</ul>
			<div class="sanctuary-showcase__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Our Story &amp; Vision</a>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/location/' ) ); ?>">Directions &amp; Hours</a>
			</div>
		</div>

		<div class="sanctuary-showcase__stage gs-reveal">
			<div class="farm-canvas-wrap" data-farm-scene>
				<canvas id="farm-pasture-canvas" aria-label="Interactive 3D miniature pasture with grazing sheep under a sunlit oak tree"></canvas>
				<div class="farm-canvas-caption">
					<span>Interactive Pasture Meadow</span>
					<small>Move your cursor gently to look across the hill</small>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="visit-ribbon">
	<div class="container visit-ribbon__inner gs-reveal">
		<div class="visit-ribbon__item">
			<span class="visit-ribbon__label">Open to Visitors</span>
			<strong>Thursday – Sunday, 8:30 AM – 5:30 PM</strong>
		</div>
		<div class="visit-ribbon__item">
			<span class="visit-ribbon__label">Farm Location</span>
			<strong>482 Willow Creek Lane, Aleem Valley</strong>
		</div>
		<div class="visit-ribbon__action">
			<a class="btn btn--light" href="<?php echo esc_url( home_url( '/location/' ) ); ?>">Plan Your Visit &rarr;</a>
		</div>
	</div>
</section>

<?php
get_footer();
