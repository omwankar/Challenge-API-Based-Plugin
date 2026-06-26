/**
 * Block save markup.
 */

import { useBlockProps } from '@wordpress/block-editor';

/**
 * Persist block wrapper with column visibility data attributes.
 *
 * @param {Object} props Block props.
 * @return {JSX.Element} Saved markup.
 */
export default function save( { attributes } ) {
	const blockProps = useBlockProps.save( {
		className: 'vaibhav-miusage-block',
		'data-show-columns': JSON.stringify( attributes.showColumns ),
	} );

	return <div { ...blockProps } />;
}
