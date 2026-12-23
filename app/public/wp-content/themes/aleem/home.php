<?php
/**
 * News blog index template.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/page-banner' );
?>

<section class="archive-shell section-pad">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'aleem-card' );
					if ( ! $thumb_url ) {
						$thumb_url = get_template_directory_uri() . '/images/graphic-node-dm-9lIgr_K0-unsplash.webp';
					}
					$categories = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'story-card gs-reveal' ); ?>>
						<a class="story-card__media" href="<?php the_permalink(); ?>">
							<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
						</a>
						<div class="story-card__body">
							<div class="story-card__meta">
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
									<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
								</time>
								<?php if ( ! empty( $categories ) ) : ?>
									<span>&middot; <?php echo esc_html( $categories[0]->name ); ?></span>
								<?php endif; ?>
							</div>
							<h2 class="story-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="story-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
							<a class="story-card__link" href="<?php the_permalink(); ?>">Read Dispatch &rarr;</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="archive-pagination">
				<?php
				the_posts_pagination(
					array(
						'prev_text' => '&larr; Newer',
						'next_text' => 'Older &rarr;',
					)
				);
				?>
			</div>
		<?php else : ?>
			<p class="empty-state">No farm news posts have been published yet.</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
