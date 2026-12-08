<?php
/**
 * Title: Newsletter
 * Slug: praxis/newsletter
 * Categories: praxis-cta, call-to-action
 * Keywords: newsletter, subscribe, email, signup, mailing list, updates
 * Viewport Width: 1400
 * Description: A tinted band inviting readers to subscribe, with a heading, a short pitch, a button and a privacy note.
 *
 * Praxis doesn't send email: point the button at your newsletter's signup
 * page, or replace it with your email plugin's form block.
 *
 * @package Praxis
 */

?>
<!-- wp:group {"metadata":{"name":"Newsletter"},"align":"full","className":"is-style-section-tint","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group alignfull is-style-section-tint" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} -->
	<p class="has-text-align-center is-style-eyebrow"><?php esc_html_e( 'Newsletter', 'praxis' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'Ideas in your inbox, once a month', 'praxis' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Short notes on what we’re learning, new work and the occasional useful link. No spam, ever.', 'praxis' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Subscribe', 'praxis' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"x-small"} -->
	<p class="has-text-align-center has-muted-color has-text-color has-x-small-font-size"><?php esc_html_e( 'Unsubscribe any time with one click.', 'praxis' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
