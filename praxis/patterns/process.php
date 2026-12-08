<?php
/**
 * Title: Process steps
 * Slug: praxis/process
 * Categories: praxis-features, featured
 * Keywords: process, steps, how it works, timeline, method, approach
 * Viewport Width: 1400
 * Description: A heading above four numbered steps in columns, each with a short title and description.
 *
 * @package Praxis
 */

$praxis_steps = array(
	array( __( 'Listen', 'praxis' ), __( 'A kickoff call to understand your goals, your audience and what success looks like.', 'praxis' ) ),
	array( __( 'Plan', 'praxis' ), __( 'A clear scope, timeline and budget, agreed before any work begins.', 'praxis' ) ),
	array( __( 'Design and build', 'praxis' ), __( 'Regular check-ins as the work takes shape, so there are no surprises.', 'praxis' ) ),
	array( __( 'Launch and support', 'praxis' ), __( 'A smooth launch, training for your team, and help whenever you need it.', 'praxis' ) ),
);

?>
<!-- wp:group {"metadata":{"name":"Process"},"align":"full","className":"praxis-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull praxis-reveal" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
		<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'How it works', 'praxis' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Four steps from idea to launch', 'praxis' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide">
		<?php foreach ( $praxis_steps as $praxis_index => $praxis_step ) : ?>
		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"var:preset|color|line","style":"solid","width":"2px"}}}} -->
		<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:2px;padding-top:var(--wp--preset--spacing--30)">
			<!-- wp:paragraph {"textColor":"primary","fontSize":"x-large","style":{"typography":{"fontWeight":"700"}},"fontFamily":"heading"} -->
			<p class="has-primary-color has-text-color has-heading-font-family has-x-large-font-size" style="font-weight:700"><?php echo esc_html( sprintf( '%02d', $praxis_index + 1 ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $praxis_step[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $praxis_step[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
