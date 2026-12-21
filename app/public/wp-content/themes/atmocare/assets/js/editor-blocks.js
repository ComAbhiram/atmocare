/* Block editor helpers for the page-section blocks (inc/page-blocks.php). */
( function ( wp ) {
	// SCF writes "hasAcfError: false" to every block when a page opens. Nothing changed, but the editor then treats the
	// page as edited (unsaved-changes warning, autosave notices), so that update is dropped when the value is the same.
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
					props.setAttributes( update );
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

	// The "Meta Boxes" drawer (Yoast SEO) starts closed: open, it covers the page sections. Yoast is also in the sidebar.
	wp.domReady( function () {
		wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'metaBoxesMainIsOpen', false );
	} );
}( window.wp ) );
