<?php
/**
 * Title: CTA Section
 * Slug: lucky/cta-section
 * Categories: lucky_page, call-to-action
 * Description: Call-to-action section with heading, supporting text, and a button.
 */
?>
<!-- wp:group {"align":"full","style":{"color":{"background":"var:preset|color|accent-2"},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-accent-2-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default","contentSize":"640px"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2,"fontSize":"xx-large","textAlign":"center"} -->
		<h2 class="wp-block-heading has-xx-large-font-size has-text-align-center"><?php esc_html_e( 'Ready to Dive In?', 'lucky' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textAlign":"center","fontSize":"large"} -->
		<p class="has-large-font-size has-text-align-center"><?php esc_html_e( 'Join thousands of curious readers getting our weekly digest of the best ideas from across the web.', 'lucky' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Get Started', 'lucky' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
