/**
 * "Site info" block bindings source, editor side: shows the current copyright
 * line or year in bound blocks, and lists both in the editor's Attributes
 * panel so they can be connected to a Paragraph or Heading. The front end
 * value comes from inc/patterns.php. The values are read-only.
 */
import { registerBlockBindingsSource } from '@wordpress/blocks';
import { store as coreDataStore } from '@wordpress/core-data';
import { __, sprintf } from '@wordpress/i18n';

const year = () => String( new Date().getFullYear() );

function value( key, select ) {
	if ( 'year' === key ) {
		return year();
	}

	const site = select( coreDataStore ).getEntityRecord(
		'root',
		'__unstableBase'
	);

	return sprintf(
		/* translators: 1: Current year, 2: Site name. */
		__( '© %1$s %2$s', 'praxis' ),
		year(),
		site?.name ?? ''
	);
}

registerBlockBindingsSource( {
	name: 'praxis/site-info',
	label: __( 'Site info', 'praxis' ),
	getValues( { select, bindings } ) {
		const values = {};
		for ( const [ attribute, binding ] of Object.entries( bindings ) ) {
			values[ attribute ] = value(
				binding.args?.key ?? 'copyright',
				select
			);
		}
		return values;
	},
	canUserEditValue: () => false,
	getFieldsList() {
		return [
			{
				label: __( 'Copyright line', 'praxis' ),
				type: 'string',
				args: { key: 'copyright' },
			},
			{
				label: __( 'Current year', 'praxis' ),
				type: 'string',
				args: { key: 'year' },
			},
		];
	},
} );
