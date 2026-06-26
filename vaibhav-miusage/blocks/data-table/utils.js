/**
 * Column definitions shared between editor and frontend.
 */

export const COLUMN_DEFINITIONS = [
	{ key: 'id', label: 'ID' },
	{ key: 'fname', label: 'First Name' },
	{ key: 'lname', label: 'Last Name' },
	{ key: 'email', label: 'Email' },
	{ key: 'date', label: 'Date' },
];

/**
 * Default visible columns.
 *
 * @return {Object} Column visibility map.
 */
export function getDefaultShowColumns() {
	return {
		id: true,
		fname: true,
		lname: true,
		email: true,
		date: true,
	};
}

/**
 * Fetch data from the plugin AJAX endpoint.
 *
 * @return {Promise<Object>} Parsed API payload.
 */
export async function fetchMiusageData() {
	const response = await fetch( vaibhavMiusageData.ajaxUrl, {
		method: 'GET',
		credentials: 'same-origin',
		headers: {
			Accept: 'application/json',
		},
	} );

	const payload = await response.json();

	if ( ! response.ok || ! payload.success ) {
		const message =
			payload?.data?.message || vaibhavMiusageData.i18n.error;
		throw new Error( message );
	}

	return payload.data;
}

/**
 * Format a cell value for display.
 *
 * @param {string} key   Row field key.
 * @param {*}      value Raw value.
 * @return {string} Formatted value.
 */
export function formatCellValue( key, value ) {
	if ( value === null || value === undefined ) {
		return '';
	}

	if ( key === 'date' ) {
		const timestamp = Number( value ) * 1000;
		const date = new Date( timestamp );

		if ( Number.isNaN( date.getTime() ) ) {
			return String( value );
		}

		return date.toLocaleDateString( undefined, {
			year: 'numeric',
			month: 'short',
			day: 'numeric',
		} );
	}

	return String( value );
}

/**
 * Build table HTML from API data.
 *
 * @param {Object} data        API response data.
 * @param {Object} showColumns Column visibility map.
 * @return {string} Table HTML.
 */
export function buildTableHtml( data, showColumns ) {
	const title = data?.title || '';
	const rows = data?.data?.rows || {};
	const visibleColumns = COLUMN_DEFINITIONS.filter(
		( column ) => showColumns[ column.key ]
	);

	if ( ! visibleColumns.length ) {
		return `<p class="vaibhav-miusage-block__empty">${ vaibhavMiusageData.i18n.noData }</p>`;
	}

	const rowValues = Object.values( rows );

	if ( ! rowValues.length ) {
		return `<p class="vaibhav-miusage-block__empty">${ vaibhavMiusageData.i18n.noData }</p>`;
	}

	const headerCells = visibleColumns
		.map(
			( column ) =>
				`<th scope="col">${ escapeHtml( column.label ) }</th>`
		)
		.join( '' );

	const bodyRows = rowValues
		.map( ( row ) => {
			const cells = visibleColumns
				.map( ( column ) => {
					const value = formatCellValue(
						column.key,
						row[ column.key ]
					);
					return `<td>${ escapeHtml( value ) }</td>`;
				} )
				.join( '' );

			return `<tr>${ cells }</tr>`;
		} )
		.join( '' );

	return `
		${ title ? `<h3 class="vaibhav-miusage-block__title">${ escapeHtml( title ) }</h3>` : '' }
		<div class="vaibhav-miusage-block__table-wrap">
			<table class="vaibhav-miusage-block__table">
				<thead><tr>${ headerCells }</tr></thead>
				<tbody>${ bodyRows }</tbody>
			</table>
		</div>
	`;
}

/**
 * Escape HTML entities.
 *
 * @param {string} value Raw string.
 * @return {string} Escaped string.
 */
export function escapeHtml( value ) {
	return String( value )
		.replace( /&/g, '&amp;' )
		.replace( /</g, '&lt;' )
		.replace( />/g, '&gt;' )
		.replace( /"/g, '&quot;' )
		.replace( /'/g, '&#039;' );
}
