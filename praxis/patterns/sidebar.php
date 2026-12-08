<?php
/**
 * Title: Sidebar
 * Slug: praxis/sidebar
 * Inserter: no
 * Description: Search, recent posts and topics, used by the sidebar template part.
 *
 * @package Praxis
 */

// Translated attributes are encoded so any translation keeps the block valid.
$praxis_search_attrs = array(
	'label'          => __( 'Search', 'praxis' ),
	'showLabel'      => false,
	'placeholder'    => __( 'Search…', 'praxis' ),
	'buttonText'     => __( 'Search', 'praxis' ),
	'buttonPosition' => 'button-inside',
	'buttonUseIcon'  => true,
);

?>
<!-- wp:group {"tagName":"aside","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<aside class="wp-block-group">
	<!-- wp:search <?php echo serialize_block_attributes( $praxis_search_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Encoded for a block comment. ?> /-->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2,"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"}},"textColor":"muted","fontSize":"x-small"} -->
		<h2 class="wp-block-heading has-muted-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Recent posts', 'praxis' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:latest-posts {"postsToShow":4,"displayPostDate":true,"className":"is-style-praxis-plain-list","fontSize":"small"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"level":2,"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.12em","fontWeight":"600"}},"textColor":"muted","fontSize":"x-small"} -->
		<h2 class="wp-block-heading has-muted-color has-text-color has-x-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php esc_html_e( 'Topics', 'praxis' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:categories {"showPostCounts":true,"className":"is-style-praxis-plain-list","fontSize":"small"} /-->
	</div>
	<!-- /wp:group -->
</aside>
<!-- /wp:group -->
