<?php
/**
 * Title: Hidden Query Loop
 * Slug: lucky/hidden-query-loop
 * Inserter: no
 * Description: Blog index query loop with featured image, meta, title, excerpt, and pagination.
 */
?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":true},"align":"full","layout":{"type":"default"}} -->
<div class="wp-block-query alignfull">
	<!-- wp:post-template {"align":"full","layout":{"type":"default"}} -->
		<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"},"border":{"bottom":{"color":"var:preset|color|accent-4","width":"1px"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);border-bottom-color:var(--wp--preset--color--accent-4);border-bottom-width:1px">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"4px"},"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} /-->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center","columnGap":"var:preset|spacing|30"}} -->
			<div class="wp-block-group">
				<!-- wp:post-terms {"term":"category","fontSize":"small"} /-->
				<!-- wp:post-date {"fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"x-large"} /-->
			<!-- wp:post-excerpt {"excerptLength":35,"moreText":"<?php esc_attr_e( 'Continue reading', 'lucky' ); ?>"} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Sorry, no posts were found. Try a different search or browse the archives.', 'lucky' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)">
		<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
			<!-- wp:query-pagination-previous /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next /-->
		<!-- /wp:query-pagination -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:query -->
