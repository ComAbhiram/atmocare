/* Page editor helpers (inc/page-fields.php). */
( function ( wp ) {
	wp.domReady( function () {
		// Where to edit what this page shows but does not store (products, categories, shop settings).
		var note = window.atmocareEditorNote;
		if ( note ) {
			wp.data.dispatch( 'core/notices' ).createInfoNotice( note.text, { id: 'atmocare-note', actions: note.links } );
		}
		// Pages without a text canvas get their title field above the sections.
		if ( document.body.classList.contains( 'atmocare-edit-fields' ) ) {
			var editor = wp.data.select( 'core/editor' );
			var label  = document.createElement( 'label' );
			var input  = document.createElement( 'input' );
			label.className = 'atmocare-title';
			label.textContent = window.atmocareEditorTitle;
			input.type = 'text';
			input.addEventListener( 'input', function () {
				wp.data.dispatch( 'core/editor' ).editPost( { title: input.value } );
			} );
			label.appendChild( input );
			wp.data.subscribe( function () {
				var pane = document.querySelector( '.edit-post-meta-boxes-main__liner' );
				if ( pane && ! pane.contains( label ) ) {
					pane.prepend( label );
				}
				if ( document.activeElement !== input && input.value !== ( editor.getEditedPostAttribute( 'title' ) || '' ) ) {
					input.value = editor.getEditedPostAttribute( 'title' ) || '';
				}
			} );
		}
	} );
}( window.wp ) );
