/**
 * Search with Typesense: makes the plugin's search popup an accessible modal
 * dialog. Dialog role and label, a named close button, the page behind made
 * inert while it's open (which also keeps keyboard focus inside), and focus
 * returned to where it was on close. Loaded after the plugin's popup script
 * by inc/typesense.php, which also passes the translated labels.
 */
( () => {
	const popup = document.querySelector( '.cmswt-InstantSearchPopup' );
	if ( ! popup ) {
		return;
	}
	const text = window.praxisTypesensePopup || {};
	const panel =
		popup.querySelector( '.cmswt-InstantSearchPopup--results' ) || popup;
	panel.setAttribute( 'role', 'dialog' );
	panel.setAttribute( 'aria-modal', 'true' );
	panel.setAttribute( 'aria-label', text.label || 'Search' );

	const close = popup.querySelector( '.cmswt-InstantSearchPopup--closeIcon' );
	if ( close ) {
		close.setAttribute( 'role', 'button' );
		close.setAttribute( 'aria-label', text.close || 'Close' );
		close.removeAttribute( 'title' );
		const icon = close.querySelector( 'svg' );
		if ( icon ) {
			icon.setAttribute( 'aria-hidden', 'true' );
			icon.setAttribute( 'focusable', 'false' );
		}
	}

	const isOpen = () =>
		popup.classList.contains( 'cmswt-InstantSearchPopup--active' );
	let opener = null;
	document.addEventListener( 'focusin', ( event ) => {
		if ( ! isOpen() && ! popup.contains( event.target ) ) {
			opener = event.target;
		}
	} );
	document.addEventListener( 'pointerdown', ( event ) => {
		if ( ! isOpen() && ! popup.contains( event.target ) ) {
			opener = event.target.closest( 'input, button, a' ) || opener;
		}
	} );

	// Everything else on the page (site, skip link, admin bar) goes inert.
	let made = [];
	let wasOpen = false;
	new window.MutationObserver( () => {
		const open = isOpen();
		if ( open === wasOpen ) {
			return;
		}
		wasOpen = open;
		if ( open ) {
			made = [ ...document.body.children ].filter(
				( el ) =>
					! el.contains( popup ) &&
					! el.inert &&
					! [ 'SCRIPT', 'STYLE', 'TEMPLATE' ].includes( el.tagName )
			);
			made.forEach( ( el ) => ( el.inert = true ) );
			return;
		}
		made.forEach( ( el ) => ( el.inert = false ) );
		made = [];
		if ( opener && document.contains( opener ) ) {
			opener.focus();
		}
	} ).observe( popup, { attributes: true, attributeFilter: [ 'class' ] } );
} )();
