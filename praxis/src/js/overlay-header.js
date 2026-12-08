/**
 * "Header" panel in the post editor's sidebar: the per-post Overlay header
 * switch (inc/overlay-header.php), with a hint that says whether the header
 * will overlay this post and why.
 *
 * Only loaded when the overlay is on under Appearance → Praxis and for this
 * post type. The detection mirrors praxis_overlay_scan() in PHP: the template
 * decides first (window.praxisOverlayHeader.templates, worked out in PHP), and
 * when it starts with the post content, the post's first block does.
 */
import { ToggleControl } from '@wordpress/components';
import { store as blockEditorStore } from '@wordpress/block-editor';
import { useEntityProp } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';

const {
	metaKey = 'praxis_header_overlay',
	templates = {},
	defaultTemplate = 'index',
} = window.praxisOverlayHeader || {};

const PRESET = 'var:preset|color|';

/**
 * @param {string}   value   Palette slug, preset reference or hex color.
 * @param {Object[]} palette Palette entries with slug and color.
 * @return {?string} Hex color.
 */
function resolveColor( value, palette ) {
	if ( typeof value !== 'string' || ! value ) {
		return null;
	}
	if ( /^#[0-9a-f]{3,8}$/i.test( value ) ) {
		return value;
	}
	const slug = value.startsWith( PRESET )
		? value.slice( PRESET.length )
		: value;
	const match = palette.find( ( color ) => color.slug === slug );

	return match ? resolveColor( match.color, palette ) : null;
}

/**
 * @param {string} hex Hex color.
 * @return {boolean} Whether white text reads better on it than black.
 */
function isDark( hex ) {
	let value = hex.replace( '#', '' );
	if ( value.length < 6 ) {
		value = value
			.slice( 0, 3 )
			.split( '' )
			.map( ( c ) => c + c )
			.join( '' );
	}
	const [ r, g, b ] = [ 0, 2, 4 ].map( ( i ) => {
		const c = parseInt( value.slice( i, i + 2 ), 16 ) / 255;
		return c <= 0.03928 ? c / 12.92 : ( ( c + 0.055 ) / 1.055 ) ** 2.4;
	} );

	return 0.2126 * r + 0.7152 * g + 0.0722 * b < 0.179;
}

const SECTION_BACKGROUNDS = {
	'section-primary': 'primary',
	'section-surface': 'surface',
	'section-tint': 'secondary',
};

/**
 * @param {Object}   block            Block from the editor.
 * @param {string}   block.name       Block name.
 * @param {Object}   block.attributes Block attributes.
 * @param {Object[]} palette          Palette entries.
 * @return {?string} 'dark', 'light', or null when the block isn't a hero.
 */
function heroTone( { name, attributes: attrs = {} }, palette ) {
	if ( attrs.align !== 'full' ) {
		return null;
	}
	if ( name === 'core/cover' ) {
		return attrs.isDark === false ? 'light' : 'dark';
	}
	if ( name !== 'core/group' ) {
		return null;
	}
	if (
		` ${ attrs.className || '' } `.includes( ' is-style-section-inverse ' )
	) {
		return 'dark';
	}

	// The other section styles, by the palette color they use as background
	// (kept in step with praxis_overlay_section_backgrounds() in PHP).
	const sectionBackground = Object.entries( SECTION_BACKGROUNDS ).find(
		( [ section ] ) =>
			` ${ attrs.className || '' } `.includes( ` is-style-${ section } ` )
	)?.[ 1 ];

	const style = attrs.style || {};
	const background =
		attrs.backgroundColor || style.color?.background || sectionBackground;
	const imageOrGradient =
		style.background?.backgroundImage ||
		attrs.gradient ||
		style.color?.gradient;

	if ( ! background && ! imageOrGradient ) {
		return null;
	}

	const hex = resolveColor( background, palette );
	if ( hex ) {
		return isDark( hex ) ? 'dark' : 'light';
	}

	const text = resolveColor( attrs.textColor || style.color?.text, palette );
	return text && isDark( text ) ? 'light' : 'dark';
}

/**
 * @param {Object[]} blocks  Editor blocks.
 * @param {Object[]} palette Palette entries.
 * @return {Object} { type: 'hero', tone } or { type: 'none' }.
 */
function scanPost( blocks, palette ) {
	for ( const block of blocks ) {
		if (
			block.name === 'core/paragraph' &&
			! String( block.attributes.content ?? '' ).trim()
		) {
			continue;
		}
		const tone = heroTone( block, palette );
		if ( tone ) {
			return { type: 'hero', tone };
		}
		if ( block.name === 'core/group' && block.innerBlocks.length ) {
			return scanPost( block.innerBlocks, palette );
		}
		return { type: 'none' };
	}
	return { type: 'none' };
}

function OverlayHeaderPanel() {
	const { postType, template, blocks, palette } = useSelect( ( select ) => {
		const editor = select( editorStore );
		const settings = select( blockEditorStore ).getSettings();

		return {
			postType: editor.getCurrentPostType(),
			template: editor.getEditedPostAttribute( 'template' ),
			blocks: editor.getEditorBlocks(),
			palette:
				settings.colors ||
				settings.__experimentalFeatures?.color?.palette?.theme ||
				[],
		};
	}, [] );
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );
	const isOn = meta?.[ metaKey ] !== false;

	const fromTemplate = templates[ template || defaultTemplate ] || {
		type: 'none',
	};
	const result =
		fromTemplate.type === 'content'
			? scanPost( blocks, palette )
			: fromTemplate;

	let hint;
	if ( ! isOn ) {
		hint = __( 'The header stays in its normal place.', 'praxis' );
	} else if ( result.type === 'hero' ) {
		hint =
			result.tone === 'dark'
				? __(
						'The header floats over the opening section, with light text.',
						'praxis'
				  )
				: __(
						'The header floats over the opening section, with dark text.',
						'praxis'
				  );
	} else if ( fromTemplate.type === 'content' ) {
		hint = __(
			'Normal header for now: make the first block a full-width Cover, or a full-width Group with a background, to use the overlay.',
			'praxis'
		);
	} else {
		hint = __(
			'Normal header: this template doesn’t open with the post content or a hero. Pick one that does, such as Page (No Title) or Hero.',
			'praxis'
		);
	}

	return (
		<PluginDocumentSettingPanel
			name="praxis-overlay-header"
			title={ __( 'Header', 'praxis' ) }
		>
			<ToggleControl
				__nextHasNoMarginBottom
				label={ __( 'Overlay header', 'praxis' ) }
				help={ hint }
				checked={ isOn }
				onChange={ ( value ) =>
					setMeta( { ...meta, [ metaKey ]: value } )
				}
			/>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'praxis-overlay-header', { render: OverlayHeaderPanel } );
