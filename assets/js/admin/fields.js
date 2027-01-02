/**
 * Live-themes every ACF WYSIWYG field in wp-admin: always applies real
 * .tempo-prose typography (assets/css/app.css, loaded into the TinyMCE
 * iframe via inc/editor.php's mce_css filter), and keeps a
 * .theme-{light|dark|accent} class on the iframe body in sync with a
 * sibling scope picker (tempo_style_field(), inc/fields.php) in the
 * same flexible-content row: "Style" by default, or the picker named by
 * a tempo-scope-from-<name> wrapper class on the WYSIWYG — so editors see the same colors they'll
 * get on the front end while they're still typing. A WYSIWYG whose
 * text always lands on one scope (a component with no picker, e.g.
 * Timeline) gets a fixed tempo-scope-fixed-<light|dark|accent> class
 * instead, applied once and never synced. A WYSIWYG on a surface that
 * always contrasts with its picker (Membership Cards' cards) adds
 * tempo-scope-contrast: it follows the picker, inverted the same way
 * as PHP's tempo_contrast_scope() (inc/fields.php).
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
 * Which scope picker a WYSIWYG follows. By default it's the row's
 * 'style' field. A WYSIWYG that sits on a surface with its own picker
 * (e.g. Vertical Marquee's card) names that picker with a
 * tempo-scope-from-<field_name> wrapper class in its fields.php.
 */
const SCOPE_FROM_PREFIX = 'tempo-scope-from-';

const FIXED_PREFIX = 'tempo-scope-fixed-';

const CONTRAST_CLASS = 'tempo-scope-contrast';

// Mirrors tempo_contrast_scope() in inc/fields.php; keep the two in step.
function contrastScope( value ) {
	return 'dark' === value ? 'light' : 'dark';
}

function fixedScope( wysiwygField ) {
	const match = Array.from( wysiwygField.$el[ 0 ].classList ).find( ( name ) =>
		name.startsWith( FIXED_PREFIX )
	);
	const value = match ? match.slice( FIXED_PREFIX.length ) : '';
	return THEME_CLASSES.includes( 'theme-' + value ) ? value : '';
}

function scopeFieldName( wysiwygField ) {
	const match = Array.from( wysiwygField.$el[ 0 ].classList ).find( ( name ) =>
		name.startsWith( SCOPE_FROM_PREFIX )
	);
	return match ? match.slice( SCOPE_FROM_PREFIX.length ) : 'style';
}

/**
 * Sync every WYSIWYG editor inside $row to the value of the scope
 * picker it follows, for whichever of those editors have already
 * finished initializing (others are caught separately by
 * wysiwyg_tinymce_init). A WYSIWYG whose picker isn't in the row is
 * left alone.
 */
/**
 * The "row" a field's scope picker and WYSIWYG share: its flexible-
 * content layout, or a group field marked `tempo-field-scope` (e.g. the
 * Posts page's Blog Hero, inc/blog.php).
 */
function rowOf( field ) {
	return field.$el.closest( '.layout, .tempo-field-scope' );
}

function syncRow( $row ) {
	if ( ! $row || ! $row.length ) {
		return;
	}

	acf.getFields( { type: 'wysiwyg', parent: $row } ).forEach( ( wysiwygField ) => {
		const editor = tinymce.get( wysiwygField.get( 'id' ) );
		if ( ! editor || fixedScope( wysiwygField ) ) {
			return;
		}

		const picker = acf.getFields( { name: scopeFieldName( wysiwygField ), parent: $row } )[ 0 ];
		if ( picker ) {
			const value = picker.val() || 'light';
			setThemeClass(
				editor,
				wysiwygField.$el.hasClass( CONTRAST_CLASS ) ? contrastScope( value ) : value
			);
		}
	} );
}

// A WYSIWYG's own init — always add typography; sync color if this
// row happens to have a Style field (covers editors whose init runs
// after the Style field's ready/append/change handlers already fired,
// e.g. ACF's lazy/delayed editor init).
acf.addAction( 'wysiwyg_tinymce_init', ( editor, id, settings, field ) => {
	editor.getBody().classList.add( 'tempo-prose' );
	const fixed = fixedScope( field );
	if ( fixed ) {
		setThemeClass( editor, fixed );
		return;
	}
	syncRow( rowOf( field ) );
} );

// Initial color state for Style fields already on the page when it
// loads, and for ones inside a newly-added ("Add Component") row.
[ 'ready_field/type=button_group', 'append_field/type=button_group' ].forEach( ( action ) => {
	acf.addAction( action, ( field ) => {
		// Every scope picker (tempo_style_field(), any name) gets the
		// colored button preview, and may be the one a WYSIWYG follows.
		if ( field.$el.hasClass( 'tempo-style-field' ) ) {
			tagStyleButtons( field );
			syncRow( rowOf( field ) );
		}
	} );
} );

// Live updates as an editor changes any scope picker's value. `change`
// is not type-scoped by ACF, so filter manually.
acf.addAction( 'change_field', ( field ) => {
	if ( field.get( 'type' ) !== 'button_group' || ! field.$el.hasClass( 'tempo-style-field' ) ) {
		return;
	}
	syncRow( rowOf( field ) );
} );
