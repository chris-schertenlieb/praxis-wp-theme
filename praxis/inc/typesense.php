<?php
/**
 * Search with Typesense (CodeManas) compatibility.
 *
 * Praxis doesn't ship its own Typesense integration. When the free Search with
 * Typesense plugin is active, this file:
 *
 * - keeps password-protected and private posts out of the index (the plugin
 *   indexes protected posts in full and leaves posts made private behind,
 *   and its search key is public, so anyone could query them);
 * - offers every public post type on the plugin's settings screen, so no code
 *   is needed to index custom post types;
 * - restyles its search UI with the theme's palette, fonts and radii;
 * - makes the search popup a modal dialog for assistive technology, and names
 *   the filter panels' icon-only collapse buttons;
 * - turns the search results page into the plugin's instant search, keeping
 *   core results for visitors without JavaScript.
 *
 * Every hook here is either one of the plugin's own filters (inert without it)
 * or checks praxis_typesense_is_ready() first, so the theme never depends on
 * the plugin.
 *
 * @package Praxis
 */

/**
 * Whether Search with Typesense is active and set up for searching.
 *
 * @return bool
 */
function praxis_typesense_is_ready() {
	if ( ! class_exists( '\Codemanas\Typesense\Backend\Admin' ) ) {
		return false;
	}
	$settings = \Codemanas\Typesense\Backend\Admin::get_default_settings();
	$config   = \Codemanas\Typesense\Backend\Admin::get_search_config_settings();

	return ! empty( $settings['node'] ) && ! empty( $settings['search_api_key'] ) && ! empty( $config['enabled_post_types'] );
}

/*
 * ------------------------------------------------------------------------
 * Index only what visitors may read.
 * ------------------------------------------------------------------------
 */

/**
 * Removes posts from the index when they become private or scheduled. The
 * plugin only removes drafts and pending posts.
 *
 * @param string[] $statuses Post statuses that remove a post from the index.
 * @return string[]
 */
function praxis_typesense_remove_statuses( $statuses ) {
	return array_unique( array_merge( (array) $statuses, array( 'private', 'future' ) ) );
}
add_filter( 'cm_typesense_post_remove_status', 'praxis_typesense_remove_statuses' );

/**
 * Removes password-protected posts from the index when they're saved.
 *
 * @param bool    $remove Whether to remove the post.
 * @param WP_Post $post   The post being saved.
 * @return bool
 */
function praxis_typesense_remove_protected( $remove, $post ) {
	return $remove || ( $post instanceof WP_Post && '' !== $post->post_password );
}
add_filter( 'cm_typesense_force_remove_post_on_update', 'praxis_typesense_remove_protected', 10, 2 );

/**
 * Skips password-protected posts in the settings screen's bulk index.
 *
 * @param bool            $skip Whether to skip the item.
 * @param WP_Post|WP_Term $item The post or term about to be indexed.
 * @return bool
 */
function praxis_typesense_skip_protected( $skip, $item ) {
	return $skip || ( $item instanceof WP_Post && '' !== $item->post_password );
}
add_filter( 'cm_typesense_bulk_import_skip_post', 'praxis_typesense_skip_protected', 10, 2 );

/**
 * Leaves password-protected posts out of `wp typesense index` and
 * `wp typesense bulkimport`, which query posts without the skip filter above.
 * Only applies while one of those commands runs.
 *
 * @param WP_Query $query The query.
 */
function praxis_typesense_cli_skip_protected( $query ) {
	if ( ! class_exists( 'WP_CLI' ) || ! method_exists( 'WP_CLI', 'get_runner' ) ) {
		return;
	}
	$command = (array) WP_CLI::get_runner()->arguments;
	if ( isset( $command[0], $command[1] ) && 'typesense' === $command[0] && in_array( $command[1], array( 'index', 'bulkimport' ), true ) ) {
		$query->set( 'has_password', false );
	}
}
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	add_action( 'pre_get_posts', 'praxis_typesense_cli_skip_protected' );
}

/*
 * ------------------------------------------------------------------------
 * Offer every public post type on the plugin's settings screen.
 * ------------------------------------------------------------------------
 */

/**
 * Adds every public post type (except media) to the plugin's list of
 * indexable types. The plugin only lists Posts, Pages and Categories.
 *
 * @param array $types Indexable types, keyed by slug, each with label and value.
 * @return array
 */
function praxis_typesense_index_types( $types ) {
	$types = (array) $types;
	foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $name => $type ) {
		if ( 'attachment' === $name || isset( $types[ $name ] ) ) {
			continue;
		}
		$types[ $name ] = array(
			'label' => $type->labels->name,
			'value' => $name,
		);
	}
	return $types;
}
add_filter( 'cm_typesense_available_index_types', 'praxis_typesense_index_types' );

/*
 * ------------------------------------------------------------------------
 * Theme styles and an accessible popup.
 * ------------------------------------------------------------------------
 */

/**
 * Restyles the plugin's search UI with theme tokens, and makes its popup a
 * modal dialog. Runs after the plugin registers its assets.
 */
function praxis_typesense_assets() {
	if ( ! wp_style_is( 'cm-typesense-frontend-style', 'registered' ) ) {
		return;
	}

	$path = PRAXIS_DIR . '/assets/css/typesense.css';
	wp_enqueue_style( 'praxis-typesense', PRAXIS_URI . '/assets/css/typesense.css', array( 'cm-typesense-frontend-style' ), PRAXIS_VERSION );
	wp_style_add_data( 'praxis-typesense', 'path', $path );

	if ( wp_script_is( 'cm-typesense-popup', 'registered' ) ) {
		wp_add_inline_script(
			'cm-typesense-popup',
			sprintf(
				'window.praxisTypesensePopup = %s;',
				wp_json_encode(
					array(
						'label' => __( 'Search', 'praxis' ),
						'close' => __( 'Close search', 'praxis' ),
					)
				)
			),
			'before'
		);
		wp_add_inline_script( 'cm-typesense-popup', praxis_typesense_popup_script() );
	}

	if ( wp_script_is( 'cm-typesense-instant-search', 'registered' ) ) {
		wp_add_inline_script( 'cm-typesense-instant-search', praxis_typesense_facets_script() );
	}
}
add_action( 'wp_enqueue_scripts', 'praxis_typesense_assets', 20 );

/**
 * The popup's accessibility script: dialog role and label, a named close
 * button, the page behind made inert while it's open (which also keeps
 * keyboard focus inside), and focus returned to where it was on close.
 *
 * @return string
 */
function praxis_typesense_popup_script() {
	return <<<'JS'
( () => {
	const popup = document.querySelector( '.cmswt-InstantSearchPopup' );
	if ( ! popup ) {
		return;
	}
	const text = window.praxisTypesensePopup || {};
	const panel = popup.querySelector( '.cmswt-InstantSearchPopup--results' ) || popup;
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

	const isOpen = () => popup.classList.contains( 'cmswt-InstantSearchPopup--active' );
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
				( el ) => ! el.contains( popup ) && ! el.inert && ! [ 'SCRIPT', 'STYLE', 'TEMPLATE' ].includes( el.tagName )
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
JS;
}

/**
 * Names the filter panels' collapse buttons after their headings (the plugin
 * renders them icon-only). Re-runs as instant search re-renders the panels.
 *
 * @return string
 */
function praxis_typesense_facets_script() {
	return <<<'JS'
( () => {
	const label = () => {
		document.querySelectorAll( '.ais-Panel-collapseButton:not([aria-label])' ).forEach( ( button ) => {
			const heading = button.closest( '.ais-Panel-header' )?.textContent.trim();
			if ( heading ) {
				button.setAttribute( 'aria-label', heading );
			}
		} );
	};
	new window.MutationObserver( label ).observe( document.body, { childList: true, subtree: true } );
	label();
} )();
JS;
}

/*
 * ------------------------------------------------------------------------
 * Instant search on the search results page.
 * ------------------------------------------------------------------------
 */

/**
 * Replaces the search template's results area (the Group with the
 * `praxis-search` class) with the plugin's instant search, prefilled with the
 * query. Core's results stay inside <noscript> for visitors without
 * JavaScript. Remove the class in the Site Editor, or return false from the
 * `praxis_typesense_search_page` filter, to keep core search.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function praxis_typesense_search_page( $block_content, $block ) {
	static $done = false;

	if (
		$done
		|| 'core/group' !== $block['blockName']
		|| ! is_search()
		|| false === strpos( ' ' . ( $block['attrs']['className'] ?? '' ) . ' ', ' praxis-search ' )
		|| ! praxis_typesense_is_ready()
		/**
		 * Filters whether the search results page uses Typesense instant search.
		 *
		 * @param bool $enabled Default true when Search with Typesense is set up.
		 */
		|| ! apply_filters( 'praxis_typesense_search_page', true )
	) {
		return $block_content;
	}
	$done = true;

	$search = do_shortcode(
		sprintf(
			'[cm_typesense_search columns="1" per_page="10" pagination="show" filter="show" sortby="show" placeholder="%s"]',
			esc_attr( __( 'Search…', 'praxis' ) )
		)
	);

	return sprintf(
		'<div class="wp-block-group alignwide praxis-search praxis-search--typesense"><h1 class="wp-block-query-title">%1$s</h1>%2$s<noscript>%3$s</noscript></div>',
		esc_html__( 'Search', 'praxis' ),
		$search,
		$block_content
	);
}
add_filter( 'render_block', 'praxis_typesense_search_page', 20, 2 );
