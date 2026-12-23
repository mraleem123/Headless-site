<?php
/**
 * Standard interior page template with banner, breadcrumbs, and parent/child section sidebar.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$section_pages = aleem_get_section_sidebar_pages( get_the_ID() );
	$has_sidebar   = ! empty( $section_pages );
	$is_location   = is_page( 'location' );
	?>

	<?php get_template_part( 'template-parts/page-banner' ); ?>

	<section class="page-shell section-pad">
		<div class="container <?php echo $has_sidebar ? 'page-layout page-layout--with-sidebar' : 'page-layout page-layout--single'; ?>">
			<?php if ( $has_sidebar ) : ?>
				<aside class="section-sidebar gs-reveal" aria-label="Section Navigation">
					<div class="section-sidebar__card">
						<p class="section-sidebar__eyebrow">In This Section</p>
						<h2 class="section-sidebar__title">
							<a href="<?php echo esc_url( get_permalink( $section_pages['root']->ID ) ); ?>"
							   class="<?php echo get_the_ID() === (int) $section_pages['root']->ID ? 'is-current' : ''; ?>">
								<?php echo esc_html( get_the_title( $section_pages['root']->ID ) ); ?>
							</a>
						</h2>
						<ul class="section-sidebar__list">
							<?php foreach ( $section_pages['children'] as $child_page ) : ?>
								<?php $is_current = ( get_the_ID() === (int) $child_page->ID ); ?>
								<li class="<?php echo $is_current ? 'is-current' : ''; ?>">
									<a href="<?php echo esc_url( get_permalink( $child_page->ID ) ); ?>" <?php echo $is_current ? 'aria-current="page"' : ''; ?>>
										<?php echo esc_html( get_the_title( $child_page->ID ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div class="section-sidebar__visit">
						<h3>Visit the Farm</h3>
						<p>Walking trails and pastures are open Thursday through Sunday, 8:30 AM – 5:30 PM.</p>
						<a href="<?php echo esc_url( home_url( '/location/' ) ); ?>">View Directions &rarr;</a>
					</div>
				</aside>
			<?php endif; ?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article gs-reveal' ); ?>>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<?php if ( $is_location ) : ?>
					<div class="location-panel">
						<div class="location-panel__details">
							<p class="section-eyebrow">Visitor Information</p>
							<h2>Finding Aleem Heritage Farm</h2>
							<dl class="location-facts">
								<div>
									<dt>Address</dt>
									<dd>482 Willow Creek Lane, Aleem Valley, Meadowbrook</dd>
								</div>
								<div>
									<dt>Open Hours</dt>
									<dd>Thursday – Sunday: 8:30 AM – 5:30 PM (Farmstand open daily)</dd>
								</div>
								<div>
									<dt>Parking &amp; Trails</dt>
									<dd>Complimentary gravel parking beside the Orchard Barn; stroller-friendly lower meadow loop.</dd>
								</div>
								<div>
									<dt>Coordinates</dt>
									<dd>34.1426&deg; N, 73.2194&deg; E</dd>
								</div>
							</dl>
						</div>
						<div class="location-panel__map">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/images/krisztina-varsanyi-qUt6glf40gQ-unsplash.webp' ); ?>" alt="Willow Creek flowing beside the forest trail at Aleem Heritage Farm" loading="lazy">
							<div class="location-panel__badge">
								<span>Willow Creek Trailhead</span>
								<small>15 min north of Meadowbrook Market Square</small>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</article>
		</div>
	</section>

	<?php if ( is_page( 'about-us' ) || is_page( 'our-vision' ) ) : ?>
		<section class="sanctuary-showcase sanctuary-showcase--compact section-pad">
			<div class="container sanctuary-showcase__grid">
				<div class="sanctuary-showcase__copy gs-reveal">
					<p class="section-eyebrow">Living Landscape</p>
					<h2 class="section-title">Restoring Soil, Water, and Quiet Habitat</h2>
					<p class="sanctuary-showcase__lead">
						Our pastures are rotationally grazed so native grasses recover deeply between seasons, sheltering deer, foxes, and migratory songbirds along the creek corridor.
					</p>
				</div>
				<div class="sanctuary-showcase__stage gs-reveal">
					<div class="farm-canvas-wrap" data-farm-scene>
						<canvas id="farm-pasture-canvas" aria-label="Interactive 3D farm pasture scene"></canvas>
						<div class="farm-canvas-caption">
							<span>Pasture &amp; Oak Grove</span>
							<small>Move your cursor gently to explore</small>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php
endwhile;

get_footer();
