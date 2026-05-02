<?php
/**
 * Title: Footer Minimal
 * Slug: lucky/footer-minimal
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Minimal footer with copyright and simple navigation.
 */
?>
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|accent-4","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent-4);border-top-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-3"}}} -->
		<p class="has-small-font-size has-accent-3-color has-text-color">&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"right"},"style":{"typography":{"fontSize":"var:preset|font-size|small"}}} -->
			<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Privacy Policy', 'lucky' ); ?>","url":"/privacy-policy"} /-->
			<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Terms', 'lucky' ); ?>","url":"/terms"} /-->
		<!-- /wp:navigation -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
