<?php
/**
 * Title: Hero Banner
 * Slug: lucky/hero-banner
 * Categories: lucky_page, featured
 * Description: Full-width hero section with large heading, tagline, and CTA buttons.
 */
?>
<!-- wp:group {"align":"full","style":{"color":{"background":"var:preset|color|primary","text":"var:preset|color|base"},"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-base-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"level":1,"fontSize":"jumbo","style":{"color":{"text":"var:preset|color|base"}}} -->
		<h1 class="wp-block-heading has-jumbo-font-size has-base-color has-text-color"><?php esc_html_e( 'Ideas Worth Reading', 'lucky' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"x-large","style":{"color":{"text":"var:preset|color|accent-4"},"spacing":{"margin":{"top":"0"}}}} -->
		<p class="has-x-large-font-size has-accent-4-color has-text-color" style="margin-top:0"><?php esc_html_e( 'Thoughtful writing on design, technology, and the human condition. Published weekly.', 'lucky' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
			<!-- wp:button {"backgroundColor":"accent-1","textColor":"contrast","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-accent-1-background-color has-contrast-color has-text-color has-background wp-element-button"><?php esc_html_e( 'Start Reading', 'lucky' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline","style":{"color":{"text":"var:preset|color|base","background":"transparent"},"border":{"color":"var:preset|color|accent-4"}}} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" style="color:var(--wp--preset--color--base);border-color:var(--wp--preset--color--accent-4)"><?php esc_html_e( 'About Us', 'lucky' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
