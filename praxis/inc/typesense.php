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
 * Whether a parsed block is the search template's results area: a Group with
 * the `praxis-search` class.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function praxis_typesense_is_search_area( $block ) {
	return 'core/group' === $block['blockName']
		&& false !== strpos( ' ' . ( $block['attrs']['className'] ?? '' ) . ' ', ' praxis-search ' );
}

/**
 * Tracks where rendering is: inside the search area, and how deep inside
 * Query blocks. render_block_data runs for a block before its inner blocks
 * render and render_block after, so together they bracket the inner blocks.
 *
 * @param array $parsed_block Parsed block.
 * @return array
 */
function praxis_typesense_enter_block( $parsed_block ) {
	global $praxis_typesense_state;

	if ( empty( $praxis_typesense_state['area'] ) && praxis_typesense_is_search_area( $parsed_block ) ) {
		$praxis_typesense_state = array(
			'area'  => is_search()
				&& praxis_typesense_is_ready()
				/**
				 * Filters whether the search results page uses Typesense instant search.
				 *
				 * @param bool $enabled Default true when Search with Typesense is set up.
				 */
				&& apply_filters( 'praxis_typesense_search_page', true ),
			'query' => 0,
			'done'  => false,
		);
	} elseif ( ! empty( $praxis_typesense_state['area'] ) && 'core/query' === $parsed_block['blockName'] ) {
		++$praxis_typesense_state['query'];
	}
	return $parsed_block;
}
add_filter( 'render_block_data', 'praxis_typesense_enter_block' );

/**
 * Reads the results layout from the Query block that instant search replaces,
 * so it's set in the Site Editor: results per page from the Query (or
 * Settings → Reading when it inherits the query) and the number of columns
 * from its Post Template's grid.
 *
 * @param array $block Parsed core/query block.
 * @return int[] Results per page and columns.
 */
function praxis_typesense_query_layout( $block ) {
	$query    = isset( $block['attrs']['query'] ) ? (array) $block['attrs']['query'] : array();
	$per_page = ( ! empty( $query['inherit'] ) || empty( $query['perPage'] ) ) ? (int) get_option( 'posts_per_page' ) : (int) $query['perPage'];
	$columns  = 1;

	foreach ( isset( $block['innerBlocks'] ) ? $block['innerBlocks'] : array() as $inner ) {
		if ( 'core/post-template' === $inner['blockName'] && isset( $inner['attrs']['layout']['type'] ) && 'grid' === $inner['attrs']['layout']['type'] ) {
			$columns = isset( $inner['attrs']['layout']['columnCount'] ) ? (int) $inner['attrs']['layout']['columnCount'] : 3;
		}
	}

	return array( max( 1, min( 100, $per_page ) ), max( 1, min( 6, $columns ) ) );
}

/**
 * Turns the search results page into the plugin's instant search, prefilled
 * with the query, while keeping the template's own blocks. Inside the Group
 * with the `praxis-search` class, the first Query block (the results) becomes
 * instant search, and the Search block (instant search brings its own box) is
 * kept for visitors without JavaScript, like core's results. The Group, the
 * Query Title and anything else in the template render as designed in the
 * Site Editor. Remove the class there, or return false from the
 * `praxis_typesense_search_page` filter, to keep core search.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function praxis_typesense_search_page( $block_content, $block ) {
	global $praxis_typesense_state;

	if ( empty( $praxis_typesense_state['area'] ) ) {
		return $block_content;
	}
	$state = &$praxis_typesense_state;

	if ( praxis_typesense_is_search_area( $block ) ) {
		$done  = $state['done'];
		$state = array();
		if ( ! $done ) {
			return $block_content;
		}
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag() ) {
			$tags->add_class( 'praxis-search--typesense' );
		}
		return $tags->get_updated_html();
	}

	if ( 'core/query' === $block['blockName'] ) {
		--$state['query'];
		if ( $state['done'] || 0 !== $state['query'] ) {
			return $block_content;
		}
		$state['done'] = true;

		list( $per_page, $columns ) = praxis_typesense_query_layout( $block );

		$search = do_shortcode(
			sprintf(
				'[cm_typesense_search columns="%1$d" per_page="%2$d" pagination="show" filter="show" sortby="show" placeholder="%3$s"]',
				$columns,
				$per_page,
				esc_attr( __( 'Search…', 'praxis' ) )
			)
		);
		return $search . '<noscript>' . $block_content . '</noscript>';
	}

	// A Search block outside the results (one inside a Query is already in <noscript>).
	if ( 'core/search' === $block['blockName'] && 0 === $state['query'] ) {
		return '<noscript>' . $block_content . '</noscript>';
	}

	return $block_content;
}
add_filter( 'render_block', 'praxis_typesense_search_page', 20, 2 );
