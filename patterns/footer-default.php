<?php
/**
 * Title: Footer Default
 * Slug: lucky/footer-default
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Footer with site title, tagline, navigation columns, and copyright.
 */
?>
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent-4","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent-4);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:site-title {"level":2} /-->
			<!-- wp:site-tagline /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group">
			<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Home', 'lucky' ); ?>","url":"/"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Blog', 'lucky' ); ?>","url":"/blog"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_html_e( 'About', 'lucky' ); ?>","url":"/about"} /-->
			<!-- /wp:navigation -->

			<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Archive', 'lucky' ); ?>","url":"/archive"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Search', 'lucky' ); ?>","url":"/search"} /-->
				<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Contact', 'lucky' ); ?>","url":"/contact"} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:spacer {"height":"var:preset|spacing|60"} -->
	<div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div>
	<!-- /wp:spacer -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-3"}}} -->
		<p class="has-small-font-size has-accent-3-color has-text-color">&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'lucky' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-3"}}} -->
		<p class="has-small-font-size has-accent-3-color has-text-color"><?php printf( esc_html__( 'Powered by %s', 'lucky' ), '<a href="https://wordpress.org" rel="nofollow">WordPress</a>' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
