<?php
/**
 * Title: Header Centered
 * Slug: lucky/header-centered
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Centered site header with site title above navigation.
 */
?>
<!-- wp:group {"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|accent-4","width":"1px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--accent-4);border-bottom-width:1px">
	<!-- wp:group {"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"center"}} -->
		<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40)">
			<!-- wp:site-title {"level":0,"textAlign":"center"} /-->
			<!-- wp:site-tagline {"textAlign":"center"} /-->
			<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
