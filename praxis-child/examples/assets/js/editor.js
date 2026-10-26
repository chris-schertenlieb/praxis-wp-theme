/*
 * Example: change a block in the editor only.
 *
 * The blocks.registerBlockType filter runs as each block is registered (and
 * again for blocks already registered), so it can change the title, icon,
 * keywords, variations or edit component. Supports and attributes are better
 * changed in PHP with the praxis_block_metadata filter, so the server agrees.
 *
 * Loaded by praxis_child_enqueue_editor_script() in inc/overrides.php.
 */
( function ( wp ) {
	const { __ } = wp.i18n;

	wp.hooks.addFilter(
		'blocks.registerBlockType',
		'praxis-child/callout-title',
		function ( settings, name ) {
			if ( name !== 'praxis/callout' ) {
				return settings;
			}

			return {
				...settings,
				title: __( 'Notice', 'praxis-child' ),
				icon: 'info-outline',
			};
		}
	);
} )( window.wp );
