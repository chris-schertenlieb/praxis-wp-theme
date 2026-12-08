<?php
/**
 * Title: Features grid
 * Slug: praxis/features-grid
 * Categories: praxis-features, services
 * Keywords: features, services, grid, cards, benefits
 * Viewport Width: 1400
 * Description: A centered intro above a responsive grid of six numbered feature cards.
 *
 * @package Praxis
 */

$praxis_features = array(
	array( __( 'Strategy', 'praxis' ), __( 'We work out what matters most to you and your audience, and turn it into a clear plan.', 'praxis' ) ),
	array( __( 'Design', 'praxis' ), __( 'Interfaces, identities and layouts that are simple to use and easy to love.', 'praxis' ) ),
	array( __( 'Content', 'praxis' ), __( 'Words, images and structure that say what you mean, written for the people you serve.', 'praxis' ) ),
	array( __( 'Development', 'praxis' ), __( 'Fast, accessible sites built on open tools you own, with no lock-in.', 'praxis' ) ),
	array( __( 'Accessibility', 'praxis' ), __( 'Readable colors, clear focus states and layouts that work for everyone who visits.', 'praxis' ) ),
	array( __( 'Support', 'praxis' ), __( 'Training, updates and a friendly hand whenever something new comes up.', 'praxis' ) ),
);
?>
<!-- wp:group {"metadata":{"name":"Features"},"align":"full","anchor":"features","className":"praxis-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div id="features" class="wp-block-group alignfull praxis-reveal" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
		<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'Features', 'praxis' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Everything you need, nothing you don’t', 'praxis' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
		<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Six ways we help teams move from idea to launch.', 'praxis' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
	<div class="wp-block-group alignwide">
		<?php foreach ( $praxis_features as $praxis_index => $praxis_feature ) : ?>
		<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"primary","fontFamily":"heading","fontSize":"small"} -->
			<p class="has-primary-color has-text-color has-heading-font-family has-small-font-size" style="font-weight:700"><?php echo esc_html( sprintf( '%02d', $praxis_index + 1 ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $praxis_feature[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
			<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $praxis_feature[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
