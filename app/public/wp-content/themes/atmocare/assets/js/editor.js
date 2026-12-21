/* Page editor helpers (inc/page-fields.php). */
( function ( wp ) {
	wp.domReady( function () {
		// Where to edit what this page shows but does not store (products, categories, shop settings).
		var note = window.atmocareEditorNote;
		if ( note ) {
			wp.data.dispatch( 'core/notices' ).createInfoNotice( note.text, { id: 'atmocare-note', actions: note.links } );
		}
		// The field panel under the text of a policy page starts open, at a height that shows it.
		if ( document.body.classList.contains( 'atmocare-edit-text' ) ) {
			wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'metaBoxesMainIsOpen', true );
			if ( ! ( wp.data.select( 'core/preferences' ).get( 'core/edit-post', 'metaBoxesMainOpenHeight' ) > 150 ) ) {
				wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'metaBoxesMainOpenHeight', 360 );
			}
		}
	} );
}( window.wp ) );
