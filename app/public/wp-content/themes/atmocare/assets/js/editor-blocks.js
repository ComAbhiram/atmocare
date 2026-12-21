/* Block editor helpers for the page-section blocks (inc/page-blocks.php). */
( function ( wp ) {
	// SCF writes "hasAcfError: false" to every block when a page opens. Nothing changed, but the editor then treats the
	// page as edited (unsaved-changes warning, autosave notices), so that update is dropped when the value is the same.
	var touched = {}; // Sections whose fields the editor has used, by block id.
	[ 'pointerdown', 'keydown', 'input' ].forEach( function ( type ) {
		document.addEventListener( type, function ( event ) {
			if ( event.target.closest && event.target.closest( '.acf-fields, .media-modal' ) ) {
				touched[ wp.data.select( 'core/block-editor' ).getSelectedBlockClientId() ] = true;
			}
		}, true );
	} );
	wp.hooks.addFilter( 'editor.BlockEdit', 'atmocare/scf-no-false-edit', function ( BlockEdit ) {
		return function ( props ) {
			if ( 0 !== props.name.indexOf( 'acf/' ) ) {
				return wp.element.createElement( BlockEdit, props );
			}
			return wp.element.createElement( BlockEdit, Object.assign( {}, props, {
				setAttributes: function ( update ) {
					var keys = Object.keys( update );
					if ( 1 === keys.length && 'hasAcfError' === keys[ 0 ] && !! update.hasAcfError === !! props.attributes.hasAcfError ) {
						return;
					}
					// Opening a section's fields copies the stored values into the block. That is not an edit either, but SCF
					// waits for the copy before it allows saving, so it goes through and only the "edited" mark is cleared,
					// unless someone already used the fields (the copy can then contain their change).
					var editor = wp.data.select( 'core/editor' );
					var copy   = update.data && ! touched[ props.clientId ] && ! props.attributes.data && ! editor.isEditedPostDirty();
					if ( copy ) {
						wp.data.dispatch( 'core/block-editor' ).__unstableMarkNextChangeAsNotPersistent();
					}
					props.setAttributes( update );
					if ( copy ) {
						wp.data.dispatch( 'core' ).editEntityRecord( 'postType', editor.getCurrentPostType(), editor.getCurrentPostId(), { content: editor.getCurrentPost().content }, { undoIgnore: true } );
					}
				},
			} ) );
		};
	} );

	// Hero slides open folded to their heading, so all of them are visible at once; the arrow on a row opens it.
	if ( window.acf ) {
		window.acf.addAction( 'new_field/name=hero_slides', function ( field ) {
			var rows = field.$rows();
			if ( rows.length > 1 ) {
				rows.each( function () {
					field.collapse( window.jQuery( this ) );
				} );
			}
		} );
	}

	// Where to edit what this page shows but does not store (products, categories, shop settings).
	wp.domReady( function () {
		var note = window.atmocareEditorNote;
		if ( note ) {
			wp.data.dispatch( 'core/notices' ).createInfoNotice( note.text, { id: 'atmocare-note', actions: note.links } );
		}
	} );

	// The "Meta Boxes" drawer (Yoast SEO) starts closed: open, it covers the page sections. Yoast is also in the sidebar.
	wp.domReady( function () {
		wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'metaBoxesMainIsOpen', false );
	} );
}( window.wp ) );
