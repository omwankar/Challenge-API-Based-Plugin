/**
 * Block editor component.
 */

import { useEffect, useState } from '@wordpress/element';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, Spinner } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import {
	buildTableHtml,
	COLUMN_DEFINITIONS,
	fetchMiusageData,
	getDefaultShowColumns,
} from './utils';

/**
 * Editor UI for the Miusage data table block.
 *
 * @param {Object} props Block props.
 * @return {JSX.Element} Editor element.
 */
export default function Edit( { attributes, setAttributes } ) {
	const [ status, setStatus ] = useState( 'loading' );
	const [ tableHtml, setTableHtml ] = useState( '' );
	const showColumns = attributes.showColumns || getDefaultShowColumns();
	const blockProps = useBlockProps( {
		className: 'vaibhav-miusage-block vaibhav-miusage-block--editor',
	} );

	useEffect( () => {
		let isMounted = true;

		setStatus( 'loading' );

		fetchMiusageData()
			.then( ( data ) => {
				if ( ! isMounted ) {
					return;
				}

				setTableHtml( buildTableHtml( data, showColumns ) );
				setStatus( 'success' );
			} )
			.catch( () => {
				if ( ! isMounted ) {
					return;
				}

				setStatus( 'error' );
			} );

		return () => {
			isMounted = false;
		};
	}, [ showColumns ] );

	const updateColumnVisibility = ( key, isVisible ) => {
		setAttributes( {
			showColumns: {
				...showColumns,
				[ key ]: isVisible,
			},
		} );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Table Columns', 'vaibhav-miusage' ) }
					initialOpen={ true }
				>
					{ COLUMN_DEFINITIONS.map( ( column ) => (
						<ToggleControl
							key={ column.key }
							label={ __( column.label, 'vaibhav-miusage' ) }
							checked={ !! showColumns[ column.key ] }
							onChange={ ( isVisible ) =>
								updateColumnVisibility( column.key, isVisible )
							}
						/>
					) ) }
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				{ status === 'loading' && (
					<div className="vaibhav-miusage-block__loading">
						<Spinner />
						<span>{ vaibhavMiusageData.i18n.loading }</span>
					</div>
				) }

				{ status === 'error' && (
					<p className="vaibhav-miusage-block__error">
						{ vaibhavMiusageData.i18n.error }
					</p>
				) }

				{ status === 'success' && (
					<div
						className="vaibhav-miusage-block__content"
						dangerouslySetInnerHTML={ { __html: tableHtml } }
					/>
				) }
			</div>
		</>
	);
}
