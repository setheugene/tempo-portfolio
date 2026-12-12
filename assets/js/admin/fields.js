/**
 * Live-themes every ACF WYSIWYG field in wp-admin: always applies real
 * .tempo-prose typography (assets/css/app.css, loaded into the TinyMCE
 * iframe via inc/editor.php's mce_css filter), and keeps a
 * .theme-{light|dark|accent} class on the iframe body in sync with the
 * sibling "Style" field (tempo_style_field(), inc/fields.php) in the
 * same flexible-content row — so editors see the same colors they'll
 * get on the front end while they're still typing.
 *
 * Runs in the parent wp-admin document (not inside the iframe, unlike
 * tinymce-formats.js's classic TinyMCE plugin), reaching into each
 * editor only via tinymce.get(). Loaded as a Vite ES module, ordered
 * after ACF's own scripts (see inc/fields.php's enqueue deps).
 */

const THEME_CLASSES = [ 'theme-light', 'theme-dark', 'theme-accent' ];

function setThemeClass( editor, value ) {
	const body = editor.getBody();
	body.classList.remove( ...THEME_CLASSES );
	body.classList.add( 'theme-' + value );
}

/**
 * Give each Style button's <label> its own scope class, so
 * admin-fields.css can preview it with that scope's real -fill tokens.
 */
function tagStyleButtons( field ) {
	field.$el.find( '.acf-button-group label' ).each( function () {
		const value = this.querySelector( 'input' )?.value;
		if ( value ) {
			this.classList.add( 'theme-' + value );
		}
	} );
}

/**
 * Sync every WYSIWYG editor inside $row to that row's Style field
 * value, for whichever of those editors have already finished
 * initializing (others are caught separately by wysiwyg_tinymce_init).
 */
function syncRow( $row ) {
	if ( ! $row || ! $row.length ) {
		return;
	}

	const styleFields = acf.getFields( { name: 'style', parent: $row } );
	if ( ! styleFields.length ) {
		return;
	}

	const value = styleFields[ 0 ].val() || 'light';

	acf.getFields( { type: 'wysiwyg', parent: $row } ).forEach( ( wysiwygField ) => {
		const editor = tinymce.get( wysiwygField.get( 'id' ) );
		if ( editor ) {
			setThemeClass( editor, value );
		}
	} );
}

// A WYSIWYG's own init — always add typography; sync color if this
// row happens to have a Style field (covers editors whose init runs
// after the Style field's ready/append/change handlers already fired,
// e.g. ACF's lazy/delayed editor init).
acf.addAction( 'wysiwyg_tinymce_init', ( editor, id, settings, field ) => {
	editor.getBody().classList.add( 'tempo-prose' );
	syncRow( field.$el.closest( '.layout' ) );
} );

// Initial color state for Style fields already on the page when it
// loads, and for ones inside a newly-added ("Add Component") row.
[ 'ready_field/type=button_group', 'append_field/type=button_group' ].forEach( ( action ) => {
	acf.addAction( action, ( field ) => {
		if ( field.get( 'name' ) !== 'style' ) {
			return;
		}
		tagStyleButtons( field );
		syncRow( field.$el.closest( '.layout' ) );
	} );
} );

// Live updates as an editor changes a Style field's value. `change` is
// not type-scoped by ACF, so filter manually.
acf.addAction( 'change_field', ( field ) => {
	if ( field.get( 'type' ) !== 'button_group' || field.get( 'name' ) !== 'style' ) {
		return;
	}
	syncRow( field.$el.closest( '.layout' ) );
} );
