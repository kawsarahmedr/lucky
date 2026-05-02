<?php
/**
 * Title: Archive Header
 * Slug: lucky/archive-header
 * Categories: lucky_blog
 * Description: Archive page header with archive title and term description.
 */
?>
<!-- wp:group {"style":{"color":{"background":"var:preset|color|accent-2"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"border":{"bottom":{"color":"var:preset|color|accent-4","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-accent-2-background-color has-background" style="border-bottom-color:var(--wp--preset--color--accent-4);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:query-title {"type":"archive","fontSize":"jumbo","style":{"typography":{"fontWeight":"700"}}} /-->
		<!-- wp:term-description {"fontSize":"large","style":{"color":{"text":"var:preset|color|accent-3"}}} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
