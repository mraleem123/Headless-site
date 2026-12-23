<?php
/**
 * Theme footer template.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nav_items = aleem_get_nav_items();
?>
</main>

<footer class="site-footer">
	<div class="site-footer__meadow-rule" aria-hidden="true"></div>
	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<p class="site-footer__eyebrow">Est. in Quiet Valley Pastures</p>
			<h2 class="site-footer__title">Aleem Heritage Farm</h2>
			<p class="site-footer__desc">
				A working regenerative farm, orchard, and gentle wildlife sanctuary welcoming neighbors, families, and travelers to slow down and walk the land.
			</p>
		</div>

		<div class="site-footer__col">
			<h3 class="site-footer__heading">Explore</h3>
			<ul class="site-footer__links">
				<?php foreach ( $nav_items as $item ) : ?>
					<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( home_url( '/about-us/our-history/' ) ); ?>">Our History</a></li>
				<li><a href="<?php echo esc_url( home_url( '/about-us/our-vision/' ) ); ?>">Our Vision</a></li>
			</ul>
		</div>

		<div class="site-footer__col">
			<h3 class="site-footer__heading">Visiting Hours</h3>
			<ul class="site-footer__meta">
				<li><strong>Thursday – Sunday:</strong> 8:30 AM – 5:30 PM</li>
				<li><strong>Morning Pasture Walk:</strong> Saturdays at 9:30 AM</li>
				<li><strong>Farmstand &amp; Tea Porch:</strong> Open daily till dusk</li>
			</ul>
		</div>

		<div class="site-footer__col">
			<h3 class="site-footer__heading">Find Us</h3>
			<address class="site-footer__address">
				482 Willow Creek Lane<br>
				Aleem Valley, Meadowbrook<br>
				<a href="<?php echo esc_url( home_url( '/location/' ) ); ?>">Directions &amp; Trail Map &rarr;</a>
			</address>
		</div>
	</div>

	<div class="container site-footer__bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Aleem Heritage Farm. Grown with patience and care.</p>
		<p class="site-footer__note">Handcrafted classic WordPress theme</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
