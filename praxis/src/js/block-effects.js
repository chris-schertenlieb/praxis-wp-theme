/**
 * Block effects: an "Effects" panel in the Styles tab of Groups and Columns.
 *
 * Each switch adds or removes one of the theme's effect classes, so blocks
 * that already have the class (in patterns, or typed under Advanced →
 * Additional CSS class(es)) show the switch on, and the saved markup is the
 * same either way. The CSS is in assets/css/theme.css (reveal) and
 * assets/css/blocks/core-group.css (aurora).
 */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

const EFFECTS = [
	{
		className: 'praxis-reveal',
		blocks: [ 'core/group', 'core/columns' ],
		label: __( 'Animate on scroll', 'praxis' ),
		help: __(
			'The blocks inside fade and rise in as they scroll into view, on the published site. Visitors who prefer reduced motion see them straight away.',
			'praxis'
		),
	},
	{
		className: 'praxis-aurora',
		blocks: [ 'core/group' ],
		label: __( 'Aurora background', 'praxis' ),
		help: __(
			'Slowly drifting color glows and a faint grid behind the content. Made for full-width sections with the Inverse style.',
			'praxis'
		),
	},
];

const effectsFor = ( name ) =>
	EFFECTS.filter( ( effect ) => effect.blocks.includes( name ) );

const hasClass = ( className, token ) =>
	( className || '' ).split( /\s+/ ).includes( token );

function toggleClass( className, token, isOn ) {
	const tokens = ( className || '' )
		.split( /\s+/ )
		.filter( ( entry ) => entry && entry !== token );

	if ( isOn ) {
		tokens.push( token );
	}

	return tokens.length ? tokens.join( ' ' ) : undefined;
}

const withEffectsPanel = createHigherOrderComponent(
	( BlockEdit ) => ( props ) => {
		const effects = effectsFor( props.name );

		if ( ! props.isSelected || ! effects.length ) {
			return <BlockEdit { ...props } />;
		}

		const { className } = props.attributes;

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls group="styles">
					<PanelBody
						title={ __( 'Effects', 'praxis' ) }
						initialOpen={ effects.some( ( effect ) =>
							hasClass( className, effect.className )
						) }
					>
						{ effects.map( ( effect ) => (
							<ToggleControl
								__nextHasNoMarginBottom
								key={ effect.className }
								label={ effect.label }
								help={ effect.help }
								checked={ hasClass(
									className,
									effect.className
								) }
								onChange={ ( isOn ) =>
									props.setAttributes( {
										className: toggleClass(
											className,
											effect.className,
											isOn
										),
									} )
								}
							/>
						) ) }
					</PanelBody>
				</InspectorControls>
			</>
		);
	},
	'withPraxisEffectsPanel'
);

addFilter( 'editor.BlockEdit', 'praxis/effects/panel', withEffectsPanel );
