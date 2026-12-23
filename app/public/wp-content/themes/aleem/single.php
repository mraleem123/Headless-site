<?php
/**
 * Single news post template.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$news_id  = (int) get_option( 'page_for_posts' );
	$news_url = $news_id ? get_permalink( $news_id ) : home_url( '/news/' );
	?>

	<?php get_template_part( 'template-parts/page-banner' ); ?>

	<section class="page-shell section-pad">
		<div class="container page-layout page-layout--single">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article gs-reveal' ); ?>>
				<div class="article-meta-bar">
					<span>Published <?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span>
					<span>By <?php echo esc_html( get_the_author() ); ?></span>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="article-featured-image">
						<?php the_post_thumbnail( 'large' ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<div class="article-footer-nav">
					<a class="btn btn--ghost" href="<?php echo esc_url( $news_url ); ?>">&larr; Back to Farm News</a>
				</div>
			</article>
		</div>
	</section>

<?php
endwhile;

get_footer();
