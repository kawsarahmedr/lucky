<?php
/**
 * Title: Hidden Post Meta
 * Slug: lucky/hidden-post-meta
 * Inserter: no
 * Description: Post meta row shown on single posts: categories, date, author.
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"border":{"bottom":{"color":"var:preset|color|accent-4","width":"1px"},"top":{"color":"var:preset|color|accent-4","width":"1px"}},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center","columnGap":"var:preset|spacing|40"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--accent-4);border-top-width:1px;border-bottom-color:var(--wp--preset--color--accent-4);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
	<!-- wp:post-terms {"term":"category","fontSize":"small"} /-->
	<!-- wp:post-author {"showAvatar":false,"showBio":false,"fontSize":"small","byline":"<?php esc_attr_e( 'By', 'lucky' ); ?>"} /-->
	<!-- wp:post-date {"fontSize":"small"} /-->
</div>
<!-- /wp:group -->
