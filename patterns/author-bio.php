<?php
/**
 * Title: Author Bio
 * Slug: lucky/author-bio
 * Categories: lucky_blog
 * Description: Author biography card with avatar, name, role, and bio text.
 */
?>
<!-- wp:group {"style":{"color":{"background":"var:preset|color|accent-2"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"0"},"border":{"radius":"8px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-2-background-color has-background" style="border-radius:8px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top","columnGap":"var:preset|spacing|40"}} -->
	<div class="wp-block-group">
		<!-- wp:post-author-biography {"avatarSize":80,"showAvatar":true,"showBio":false,"style":{"border":{"radius":"100px"}}} /-->
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"fontSize":"small","style":{"color":{"text":"var:preset|color|accent-3"},"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"}}} -->
			<p class="has-small-font-size has-accent-3-color has-text-color" style="text-transform:uppercase;letter-spacing:0.08em;font-weight:600"><?php esc_html_e( 'Written by', 'lucky' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:post-author {"showAvatar":false,"showBio":false,"fontSize":"large","style":{"typography":{"fontWeight":"700"}}} /-->
			<!-- wp:post-author-biography {"showAvatar":false,"fontSize":"medium"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
