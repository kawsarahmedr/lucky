<?php
/**
 * Title: 404 Content
 * Slug: lucky/404-content
 * Categories: lucky_page
 * Description: 404 not found page content with search.
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"600px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"fontSize":"jumbo","style":{"color":{"text":"var:preset|color|accent-4"},"typography":{"fontWeight":"700","lineHeight":"1"}}} -->
		<p class="has-jumbo-font-size has-accent-4-color has-text-color" style="font-weight:700;line-height:1">404</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"fontSize":"xx-large"} -->
		<h1 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Page Not Found', 'lucky' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"large"} -->
		<p class="has-large-font-size"><?php esc_html_e( "The page you're looking for doesn't exist or has been moved. Try searching for what you need.", 'lucky' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'lucky' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the site...', 'lucky' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'lucky' ); ?>","buttonPosition":"button-outside","buttonUseIcon":true} /-->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/"><?php esc_html_e( '&larr; Back to Home', 'lucky' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
