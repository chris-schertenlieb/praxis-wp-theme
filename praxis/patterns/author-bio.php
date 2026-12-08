<?php
/**
 * Title: Author bio
 * Slug: praxis/author-bio
 * Categories: praxis-posts, posts
 * Keywords: author, bio, biography, writer, about the author, avatar
 * Viewport Width: 1000
 * Description: The post author's photo, name and biography in a soft card, with a link to their other posts. Used by the single post and author templates.
 *
 * The biography comes from the author's profile (Users → Profile →
 * Biographical Info); the block shows nothing when it's empty.
 *
 * @package Praxis
 */

?>
<!-- wp:group {"metadata":{"name":"Author bio"},"className":"is-style-section-surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50"}},"border":{"radius":"var:preset|border-radius|lg"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-section-surface" style="border-radius:var(--wp--preset--border-radius--lg);margin-top:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:avatar {"size":64,"style":{"border":{"radius":"var:preset|border-radius|full"}}} /-->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><?php esc_html_e( 'Written by', 'praxis' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:post-author-name {"isLink":true,"fontSize":"large","style":{"typography":{"fontWeight":"600"}}} /-->

		<!-- wp:post-author-biography {"textColor":"muted","fontSize":"small"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
