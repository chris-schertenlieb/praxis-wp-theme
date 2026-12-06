/**
 * Appearance → Praxis: the theme settings page (inc/settings.php).
 *
 * Reads and saves the `praxis_settings` option (block accents, the overlay
 * header) through the core /wp/v2/settings endpoint, and installs or resets the sample content
 * through praxis/v1/starter-content. Versions, links and the sample content
 * status come from window.praxisSettingsPage.
 */
import apiFetch from '@wordpress/api-fetch';
import {
	BaseControl,
	Button,
	Card,
	CardBody,
	CardFooter,
	CardHeader,
	CheckboxControl,
	ColorPalette,
	Modal,
	Notice,
	PanelBody,
	Spinner,
	ToggleControl,
	VisuallyHidden,
} from '@wordpress/components';
import { createRoot, Fragment, useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

const {
	palette = [],
	defaults = {},
	postTypes = [],
	versions = [],
	links = {},
	starter = { installed: false, pages: [] },
} = window.praxisSettingsPage || {};

const inlineList = {
	display: 'flex',
	flexWrap: 'wrap',
	gap: '0.5rem 1.5rem',
	margin: 0,
	padding: 0,
	listStyle: 'none',
};

function CardTitle( { children } ) {
	return (
		<CardHeader>
			<h2 style={ { margin: 0, fontSize: '1.1em' } }>{ children }</h2>
		</CardHeader>
	);
}

function CardNotice( { notice, onRemove } ) {
	if ( ! notice ) {
		return null;
	}

	return (
		<div style={ { marginBottom: '1rem' } }>
			<Notice status={ notice.status } onRemove={ onRemove }>
				{ notice.message }
			</Notice>
		</div>
	);
}

/**
 * A card that edits some of the settings and saves them on its own. Saving
 * sends the whole option (the REST schema replaces it), built from the last
 * saved settings plus this card's changes, so cards never undo each other.
 *
 * @param {Object}   props
 * @param {string}   props.title     Card title.
 * @param {string[]} props.keys      Setting names this card edits.
 * @param {?Object}  props.settings  Last saved settings, or null while loading.
 * @param {?string}  props.loadError Error message if loading failed.
 * @param {Function} props.onSave    Saves changes, resolving to the new settings.
 * @param {Function} props.children  Renders the controls: ( draft, update ).
 */
function SettingsCard( {
	title,
	keys,
	settings,
	loadError,
	onSave,
	children,
} ) {
	const pick = ( source ) =>
		Object.fromEntries( keys.map( ( key ) => [ key, source[ key ] ] ) );
	const [ draft, setDraft ] = useState( null );
	const [ isSaving, setIsSaving ] = useState( false );
	const [ notice, setNotice ] = useState( null );

	useEffect( () => {
		if ( settings && ! draft ) {
			setDraft( pick( settings ) );
		}
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [ settings ] );

	if ( ! draft ) {
		return (
			<Card>
				<CardTitle>{ title }</CardTitle>
				<CardBody>
					{ loadError ? (
						<Notice status="error" isDismissible={ false }>
							{ loadError }
						</Notice>
					) : (
						<Spinner />
					) }
				</CardBody>
			</Card>
		);
	}

	const save = () => {
		setIsSaving( true );
		setNotice( null );
		onSave( draft )
			.then( ( saved ) => {
				setDraft( pick( saved ) );
				setNotice( {
					status: 'success',
					message: __( 'Settings saved.', 'praxis' ),
				} );
			} )
			.catch( ( error ) =>
				setNotice( { status: 'error', message: error.message } )
			)
			.finally( () => setIsSaving( false ) );
	};

	return (
		<Card>
			<CardTitle>{ title }</CardTitle>
			<CardBody>
				<CardNotice
					notice={ notice }
					onRemove={ () => setNotice( null ) }
				/>
				{ children( draft, ( changes ) =>
					setDraft( { ...draft, ...changes } )
				) }
			</CardBody>
			<CardFooter>
				<Button
					variant="primary"
					onClick={ save }
					isBusy={ isSaving }
					disabled={ isSaving }
					accessibleWhenDisabled
				>
					{ __( 'Save changes', 'praxis' ) }
				</Button>
			</CardFooter>
		</Card>
	);
}

function BlockAccents( props ) {
	return (
		<SettingsCard
			{ ...props }
			title={ __( 'Block accents', 'praxis' ) }
			keys={ [ 'blockAccents', 'accentColor' ] }
		>
			{ ( settings, update ) => {
				const accent = palette.find(
					( color ) => color.slug === settings.accentColor
				);

				return (
					<>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Add accent colors to core blocks',
								'praxis'
							) }
							help={ __(
								'Quote and pullquote rules, separators, list markers, table header rules, accordion and details toggles, the selected tab, code edges and link underlines take a palette color. Text colors don’t change. Each block can pick its own accent in its Styles settings.',
								'praxis'
							) }
							checked={ !! settings.blockAccents }
							onChange={ ( blockAccents ) =>
								update( { blockAccents } )
							}
						/>

						{ settings.blockAccents && (
							<div style={ { marginTop: '1.5rem' } }>
								<BaseControl
									__nextHasNoMarginBottom
									id="praxis-accent-color"
									label={ __(
										'Default accent color',
										'praxis'
									) }
									help={
										accent
											? sprintf(
													/* translators: %s: Palette color name. */
													__(
														'Blocks use %s unless they pick their own accent.',
														'praxis'
													),
													accent.name
											  )
											: __(
													'Pick a palette color.',
													'praxis'
											  )
									}
								>
									<ColorPalette
										colors={ palette }
										value={ accent?.color }
										disableCustomColors
										clearable={ false }
										onChange={ ( color ) => {
											const match = palette.find(
												( entry ) =>
													entry.color === color
											);
											if ( match ) {
												update( {
													accentColor: match.slug,
												} );
											}
										} }
									/>
								</BaseControl>
							</div>
						) }
					</>
				);
			} }
		</SettingsCard>
	);
}

function HeaderSettings( props ) {
	return (
		<SettingsCard
			{ ...props }
			title={ __( 'Header', 'praxis' ) }
			keys={ [ 'headerOverlay', 'headerOverlayExcluded' ] }
		>
			{ ( settings, update ) => {
				const excluded = settings.headerOverlayExcluded || [];

				return (
					<>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Overlay the header on pages that open with a hero',
								'praxis'
							) }
							help={ __(
								'When a page opens with a full-width Cover, or a full-width Group with a background color, gradient, image or the Inverse style, the header floats on top of it, with light or dark text to match. Each page and post gets an Overlay header switch in the editor to turn it off. Templates that start with the title, like the default Page and Single templates, keep the normal header.',
								'praxis'
							) }
							checked={ !! settings.headerOverlay }
							onChange={ ( headerOverlay ) =>
								update( { headerOverlay } )
							}
						/>

						{ settings.headerOverlay && postTypes.length > 0 && (
							<div style={ { marginTop: '1.5rem' } }>
								<PanelBody
									title={ sprintf(
										/* translators: 1: Number of post types using the overlay, 2: Number of post types. */
										__(
											'Post types (%1$d of %2$d)',
											'praxis'
										),
										postTypes.filter(
											( type ) =>
												! excluded.includes( type.slug )
										).length,
										postTypes.length
									) }
									initialOpen={ false }
								>
									<p style={ { marginTop: 0 } }>
										{ __(
											'Untick a post type to keep the normal header on all of its posts and hide the switch from its editor.',
											'praxis'
										) }
									</p>
									<div
										style={ {
											display: 'grid',
											gap: '0.75rem',
										} }
									>
										{ postTypes.map( ( type ) => (
											<CheckboxControl
												__nextHasNoMarginBottom
												key={ type.slug }
												label={ type.label }
												checked={
													! excluded.includes(
														type.slug
													)
												}
												onChange={ ( isOn ) =>
													update( {
														headerOverlayExcluded:
															isOn
																? excluded.filter(
																		(
																			slug
																		) =>
																			slug !==
																			type.slug
																  )
																: [
																		...excluded,
																		type.slug,
																  ],
													} )
												}
											/>
										) ) }
									</div>
								</PanelBody>
							</div>
						) }
					</>
				);
			} }
		</SettingsCard>
	);
}

function SampleContent() {
	const [ status, setStatus ] = useState( starter );
	const [ isConfirming, setIsConfirming ] = useState( false );
	const [ isBusy, setIsBusy ] = useState( false );
	const [ notice, setNotice ] = useState( null );
	const hasPages = status.pages.length > 0;

	const run = () => {
		setIsConfirming( false );
		setIsBusy( true );
		setNotice( null );
		apiFetch( { path: '/praxis/v1/starter-content', method: 'POST' } )
			.then( ( response ) => {
				setStatus( response );
				setNotice( {
					status: 'success',
					message: hasPages
						? __( 'Sample content reset.', 'praxis' )
						: __( 'Sample content installed.', 'praxis' ),
				} );
			} )
			.catch( ( error ) =>
				setNotice( { status: 'error', message: error.message } )
			)
			.finally( () => setIsBusy( false ) );
	};

	return (
		<Card>
			<CardTitle>{ __( 'Sample content', 'praxis' ) }</CardTitle>
			<CardBody>
				<CardNotice
					notice={ notice }
					onRemove={ () => setNotice( null ) }
				/>

				{ hasPages ? (
					<>
						<p style={ { marginTop: 0 } }>
							{ __(
								'Praxis created these sample pages:',
								'praxis'
							) }
						</p>
						<ul>
							{ status.pages.map( ( page ) => (
								<li key={ page.key }>
									<a href={ page.url }>
										{ page.title ||
											__( '(no title)', 'praxis' ) }
									</a>
									{ page.isFrontPage &&
										` ${ __( '(front page)', 'praxis' ) }` }
									{ ' · ' }
									<a
										href={ page.editUrl }
										aria-label={ sprintf(
											/* translators: %s: Page title. */
											__( 'Edit “%s”', 'praxis' ),
											page.title
										) }
									>
										{ __( 'Edit', 'praxis' ) }
									</a>
								</li>
							) ) }
						</ul>
					</>
				) : (
					<p style={ { marginTop: 0 } }>
						{ status.installed
							? __(
									'The sample pages have been deleted, or this site already had content when Praxis was activated.',
									'praxis'
							  )
							: __(
									'No sample content has been installed on this site.',
									'praxis'
							  ) }
					</p>
				) }

				<p>
					{ __(
						'Sample pages: Home (the landing page, set as the front page), About, Blog, Contact and Pattern demo, plus the Primary and Footer menus. Other pages, posts and menus are never touched.',
						'praxis'
					) }
				</p>
			</CardBody>
			<CardFooter>
				<Button
					variant="secondary"
					onClick={ () => setIsConfirming( true ) }
					isBusy={ isBusy }
					disabled={ isBusy }
					accessibleWhenDisabled
				>
					{ hasPages
						? __( 'Reset sample content…', 'praxis' )
						: __( 'Install sample content…', 'praxis' ) }
				</Button>
			</CardFooter>

			{ isConfirming && (
				<Modal
					title={
						hasPages
							? __( 'Reset sample content?', 'praxis' )
							: __( 'Install sample content?', 'praxis' )
					}
					onRequestClose={ () => setIsConfirming( false ) }
					size="medium"
				>
					<p style={ { marginTop: 0 } }>
						{ hasPages
							? __(
									'The sample pages and menus go back to the theme’s current patterns, so any changes you made to them are lost. Missing ones are recreated, and Home becomes the front page.',
									'praxis'
							  )
							: __(
									'This creates the sample pages and menus, and makes Home the front page.',
									'praxis'
							  ) }
					</p>
					<div
						style={ {
							display: 'flex',
							justifyContent: 'flex-end',
							gap: '0.5rem',
						} }
					>
						<Button
							variant="tertiary"
							onClick={ () => setIsConfirming( false ) }
						>
							{ __( 'Cancel', 'praxis' ) }
						</Button>
						<Button
							variant="primary"
							isDestructive={ hasPages }
							onClick={ run }
						>
							{ hasPages
								? __( 'Reset', 'praxis' )
								: __( 'Install', 'praxis' ) }
						</Button>
					</div>
				</Modal>
			) }
		</Card>
	);
}

function Links() {
	const { siteEditor, editor = [], docs = [] } = links;

	return (
		<Card>
			<CardTitle>{ __( 'Site Editor and docs', 'praxis' ) }</CardTitle>
			<CardBody>
				<p style={ { marginTop: 0 } }>
					{ __(
						'Colors, fonts, templates, patterns and menus are all edited in the Site Editor.',
						'praxis'
					) }
				</p>
				<ul style={ inlineList }>
					{ editor.map( ( link ) => (
						<li key={ link.url }>
							<a href={ link.url }>{ link.label }</a>
						</li>
					) ) }
				</ul>
				{ siteEditor && (
					<p>
						<Button variant="secondary" href={ siteEditor }>
							{ __( 'Open the Site Editor', 'praxis' ) }
						</Button>
					</p>
				) }

				{ docs.length > 0 && (
					<>
						<h3
							style={ {
								fontSize: '1em',
								marginBottom: '0.5rem',
							} }
						>
							{ __( 'Documentation', 'praxis' ) }
						</h3>
						<ul style={ inlineList }>
							{ docs.map( ( link ) => (
								<li key={ link.url }>
									{ /* Not ExternalLink: its CSS removes the wp-admin focus ring. */ }
									<a
										href={ link.url }
										target="_blank"
										rel="noopener noreferrer"
									>
										{ link.label }
										<span aria-hidden="true"> ↗</span>
										<VisuallyHidden as="span">
											{ __(
												'(opens in a new tab)',
												'praxis'
											) }
										</VisuallyHidden>
									</a>
								</li>
							) ) }
						</ul>
					</>
				) }
			</CardBody>
		</Card>
	);
}

function Versions() {
	return (
		<Card>
			<CardTitle>{ __( 'Versions', 'praxis' ) }</CardTitle>
			<CardBody>
				<dl
					style={ {
						display: 'grid',
						gridTemplateColumns: 'max-content 1fr',
						gap: '0.5rem 2rem',
						margin: 0,
					} }
				>
					{ versions.map( ( row ) => (
						<Fragment key={ row.label }>
							<dt>{ row.label }</dt>
							<dd style={ { margin: 0 } }>{ row.version }</dd>
						</Fragment>
					) ) }
				</dl>
			</CardBody>
		</Card>
	);
}

function SettingsPage() {
	const [ settings, setSettings ] = useState( null );
	const [ loadError, setLoadError ] = useState( null );

	useEffect( () => {
		apiFetch( { path: '/wp/v2/settings' } )
			.then( ( response ) =>
				setSettings( { ...defaults, ...response.praxis_settings } )
			)
			.catch( ( error ) => setLoadError( error.message ) );
	}, [] );

	const onSave = ( changes ) =>
		apiFetch( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: { praxis_settings: { ...settings, ...changes } },
		} ).then( ( response ) => {
			const saved = { ...defaults, ...response.praxis_settings };
			setSettings( saved );
			return saved;
		} );

	const cardProps = { settings, loadError, onSave };

	return (
		<div
			style={ {
				display: 'grid',
				gap: '1rem',
				maxWidth: '40rem',
				marginTop: '1rem',
			} }
		>
			<BlockAccents { ...cardProps } />
			<HeaderSettings { ...cardProps } />
			<SampleContent />
			<Links />
			<Versions />
		</div>
	);
}

const root = document.getElementById( 'praxis-settings' );

if ( root ) {
	createRoot( root ).render( <SettingsPage /> );
}
