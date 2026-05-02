<?php
/**
 * Title: Testimonials
 * Slug: lucky/testimonials
 * Categories: lucky_page, testimonials
 * Description: Three-column testimonial cards with quote, author name, and role.
 */
?>
<!-- wp:group {"style":{"color":{"background":"var:preset|color|accent-2"},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"level":2,"fontSize":"xx-large","textAlign":"center"} -->
		<h2 class="wp-block-heading has-xx-large-font-size has-text-align-center"><?php esc_html_e( 'What Readers Say', 'lucky' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:columns {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
		<div class="wp-block-columns">
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:group {"style":{"color":{"background":"var:preset|color|base"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"8px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-base-background-color has-background" style="border-radius:8px;padding:var(--wp--preset--spacing--50)">
					<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"fontStyle":"italic"}}} -->
					<p class="has-large-font-size" style="font-style:italic"><?php esc_html_e( '"Lucky is the first newsletter I actually look forward to every week. The writing is sharp, the curation is impeccable."', 'lucky' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
					<div class="wp-block-group">
						<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
						<div class="wp-block-group">
							<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
							<p style="font-weight:700"><?php esc_html_e( 'Sarah Chen', 'lucky' ); ?></p>
							<!-- /wp:paragraph -->
							<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-3"}}} -->
							<p class="has-small-font-size has-accent-3-color has-text-color"><?php esc_html_e( 'Product Designer', 'lucky' ); ?></p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:group {"style":{"color":{"background":"var:preset|color|base"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"8px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-base-background-color has-background" style="border-radius:8px;padding:var(--wp--preset--spacing--50)">
					<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"fontStyle":"italic"}}} -->
					<p class="has-large-font-size" style="font-style:italic"><?php esc_html_e( '"The depth of each article is remarkable. It\'s the antidote to shallow internet content I\'ve been searching for."', 'lucky' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
					<div class="wp-block-group">
						<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
						<div class="wp-block-group">
							<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
							<p style="font-weight:700"><?php esc_html_e( 'Marcus Rivera', 'lucky' ); ?></p>
							<!-- /wp:paragraph -->
							<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-3"}}} -->
							<p class="has-small-font-size has-accent-3-color has-text-color"><?php esc_html_e( 'Software Engineer', 'lucky' ); ?></p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:group {"style":{"color":{"background":"var:preset|color|base"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"8px"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-base-background-color has-background" style="border-radius:8px;padding:var(--wp--preset--spacing--50)">
					<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"fontStyle":"italic"}}} -->
					<p class="has-large-font-size" style="font-style:italic"><?php esc_html_e( '"I\'ve referred more people to Lucky than any other publication. It consistently delivers on its promise of quality."', 'lucky' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
					<div class="wp-block-group">
						<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
						<div class="wp-block-group">
							<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
							<p style="font-weight:700"><?php esc_html_e( 'Priya Patel', 'lucky' ); ?></p>
							<!-- /wp:paragraph -->
							<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-3"}}} -->
							<p class="has-small-font-size has-accent-3-color has-text-color"><?php esc_html_e( 'Editor at Large', 'lucky' ); ?></p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
