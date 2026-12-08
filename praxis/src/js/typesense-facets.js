/**
 * Search with Typesense: names the filter panels' collapse buttons after
 * their headings (the plugin renders them icon-only). Re-runs as instant
 * search re-renders the panels. Loaded after the plugin's instant search
 * script by inc/typesense.php.
 */
( () => {
	const label = () => {
		document
			.querySelectorAll( '.ais-Panel-collapseButton:not([aria-label])' )
			.forEach( ( button ) => {
				const heading = button
					.closest( '.ais-Panel-header' )
					?.textContent.trim();
				if ( heading ) {
					button.setAttribute( 'aria-label', heading );
				}
			} );
	};
	new window.MutationObserver( label ).observe( document.body, {
		childList: true,
		subtree: true,
	} );
	label();
} )();
