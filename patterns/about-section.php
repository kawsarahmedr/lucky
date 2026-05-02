<?php
/**
 * Title: About Section
 * Slug: lucky/about-section
 * Categories: lucky_page, about
 * Description: Two-column about section with image and description text.
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","style":{"border":{"radius":"8px"}}} -->
			<figure class="wp-block-image" style="border-radius:8px">
				<img src="" alt="<?php esc_attr_e( 'About Lucky', 'lucky' ); ?>" style="aspect-ratio:4/5;object-fit:cover" />
			</figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-1"},"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.1em"}}} -->
				<p class="has-small-font-size has-accent-1-color has-text-color" style="font-weight:700;text-transform:uppercase;letter-spacing:0.1em"><?php esc_html_e( 'Our Story', 'lucky' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":2,"fontSize":"xx-large"} -->
				<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Writing That Makes You Think Differently', 'lucky' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"fontSize":"large"} -->
				<p class="has-large-font-size"><?php esc_html_e( 'Lucky started as a simple experiment: could we build a publication that respects readers\' intelligence and time? Three years and 50,000 readers later, we think the answer is yes.', 'lucky' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'We cover design, technology, culture, and ideas — always with depth, always with care. Our writers spend weeks on each piece, because we believe good writing is worth the effort.', 'lucky' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
				<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/about"><?php esc_html_e( 'Learn More About Us', 'lucky' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
