<?php
/**
 * Title: FAQ
 * Slug: praxis/faq
 * Categories: praxis-faq, text
 * Keywords: faq, questions, answers, accordion, help
 * Viewport Width: 1400
 * Description: A heading and short intro beside a list of questions that open to show their answers, built with the core Accordion block.
 *
 * @package Praxis
 */

$praxis_questions = array(
	array( __( 'How long does a project take?', 'praxis' ), __( 'Most projects take six to ten weeks from kickoff to launch. We agree a timeline with you before any work begins.', 'praxis' ) ),
	array( __( 'How much does it cost?', 'praxis' ), __( 'Every project is different, so we quote after a short call. You get a fixed price for the agreed scope, with no surprise extras.', 'praxis' ) ),
	array( __( 'Can we update the site ourselves afterwards?', 'praxis' ), __( 'Yes. You get a short training session and simple guides, so your team can edit pages, posts and images without help.', 'praxis' ) ),
	array( __( 'Is the work accessible?', 'praxis' ), __( 'We design and build to WCAG AA: readable contrast, visible focus states, clear structure and motion that respects visitor preferences.', 'praxis' ) ),
	array( __( 'What happens after launch?', 'praxis' ), __( 'We stay on hand. Support plans cover updates, backups and small changes, and you can call on us whenever something new comes up.', 'praxis' ) ),
);

$praxis_intro = sprintf(
	/* translators: %s: Link to the contact page. */
	esc_html__( 'Can’t find what you’re looking for? %s and we’ll get back to you.', 'praxis' ),
	'<a href="' . esc_url( praxis_pattern_link( 'contact' ) ) . '">' . esc_html__( 'Send us a message', 'praxis' ) . '</a>'
);
?>
<!-- wp:group {"metadata":{"name":"FAQ"},"align":"full","className":"praxis-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull praxis-reveal" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"38%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
		<div class="wp-block-column" style="flex-basis:38%">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><?php esc_html_e( 'FAQ', 'praxis' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"fontSize":"xx-large"} -->
			<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Questions, answered', 'praxis' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo wp_kses_post( $praxis_intro ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:accordion -->
			<div role="group" class="wp-block-accordion">
			<?php
			foreach ( $praxis_questions as $praxis_index => $praxis_question ) :
				$praxis_open = 0 === $praxis_index;
				?>
				<!-- wp:accordion-item<?php echo $praxis_open ? ' {"openByDefault":true}' : ''; ?> -->
				<div class="wp-block-accordion-item<?php echo $praxis_open ? ' is-open' : ''; ?>">
					<!-- wp:accordion-heading<?php echo $praxis_open ? ' {"openByDefault":true}' : ''; ?> -->
					<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title"><?php echo esc_html( $praxis_question[0] ); ?></span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
					<!-- /wp:accordion-heading -->

					<!-- wp:accordion-panel -->
					<div role="region" class="wp-block-accordion-panel">
						<!-- wp:paragraph -->
						<p><?php echo esc_html( $praxis_question[1] ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:accordion-panel -->
				</div>
				<!-- /wp:accordion-item -->
			<?php endforeach; ?>
			</div>
			<!-- /wp:accordion -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
