/**
 * Frontend script for the Miusage data table block.
 */

import {
	buildTableHtml,
	fetchMiusageData,
	getDefaultShowColumns,
} from './utils';

/**
 * Initialize all block instances on the page.
 */
function initBlocks() {
	const blocks = document.querySelectorAll( '.vaibhav-miusage-block' );

	blocks.forEach( ( block ) => {
		if ( block.dataset.initialized === 'true' ) {
			return;
		}

		block.dataset.initialized = 'true';

		let showColumns = getDefaultShowColumns();

		try {
			if ( block.dataset.showColumns ) {
				showColumns = JSON.parse( block.dataset.showColumns );
			}
		} catch ( error ) {
			showColumns = getDefaultShowColumns();
		}

		block.innerHTML = `<div class="vaibhav-miusage-block__loading"><span>${ vaibhavMiusageData.i18n.loading }</span></div>`;

		fetchMiusageData()
			.then( ( data ) => {
				block.innerHTML = buildTableHtml( data, showColumns );
			} )
			.catch( () => {
				block.innerHTML = `<p class="vaibhav-miusage-block__error">${ vaibhavMiusageData.i18n.error }</p>`;
			} );
	} );
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', initBlocks );
} else {
	initBlocks();
}
