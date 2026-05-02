<?php
/**
 * Title: Newsletter Signup
 * Slug: lucky/newsletter-signup
 * Categories: lucky_page, call-to-action
 * Description: Newsletter subscription section with heading and email search form.
 */
?>
<!-- wp:group {"align":"full","style":{"color":{"background":"var:preset|color|primary","text":"var:preset|color|base"},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-base-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default","contentSize":"640px"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2,"fontSize":"xx-large","textAlign":"center","style":{"color":{"text":"var:preset|color|base"}}} -->
		<h2 class="wp-block-heading has-xx-large-font-size has-base-color has-text-color has-text-align-center"><?php esc_html_e( 'Stay in the Loop', 'lucky' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textAlign":"center","fontSize":"large","style":{"color":{"text":"var:preset|color|accent-4"}}} -->
		<p class="has-large-font-size has-accent-4-color has-text-color has-text-align-center"><?php esc_html_e( 'Get the best articles delivered directly to your inbox. No spam, unsubscribe any time.', 'lucky' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:search {"label":"<?php esc_attr_e( 'Subscribe to Newsletter', 'lucky' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Enter your email address', 'lucky' ); ?>","buttonText":"<?php esc_attr_e( 'Subscribe', 'lucky' ); ?>","buttonPosition":"button-inside","buttonUseIcon":false,"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->

		<!-- wp:paragraph {"textAlign":"center","fontSize":"small","style":{"color":{"text":"var:preset|color|accent-4"}}} -->
		<p class="has-small-font-size has-accent-4-color has-text-color has-text-align-center"><?php esc_html_e( 'By subscribing you agree to our Privacy Policy.', 'lucky' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
