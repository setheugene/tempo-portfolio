/**
 * Custom "Formats" TinyMCE dropdown for ACF WYSIWYG fields — houses the
 * Colors and Buttons submenus (and any future WYSIWYG format additions).
 *
 * Plain TinyMCE 4 plugin (tinymce.PluginManager.add), matching the
 * legacy editor API WordPress core still bundles (WP 6.4-6.7 ships
 * TinyMCE 4.9.x) — not the newer TinyMCE 5/6 ui.registry API. Loaded
 * as a classic script via the mce_external_plugins filter
 * (inc/editor.php), never through the Vite pipeline: TinyMCE plugins
 * must run as synchronous global scripts, not ES modules.
 */
( function () {
	var COLORS = [
		{ name: 'primary', label: 'Primary' },
		{ name: 'secondary', label: 'Secondary' },
		{ name: 'accent', label: 'Accent' },
		{ name: 'success', label: 'Success' },
		{ name: 'warning', label: 'Warning' },
		{ name: 'danger', label: 'Danger' },
	];

	var BUTTON_STYLES = [
		{ label: 'Primary button', classes: [ 'tempo-btn', 'tempo-btn-primary' ] },
		{ label: 'Ghost button', classes: [ 'tempo-btn', 'tempo-btn-ghost' ] },
		{ label: 'Arrow link', classes: [ 'tempo-link-arrow' ] },
	];

	var ALL_BUTTON_CLASSES = [ 'tempo-btn', 'tempo-btn-primary', 'tempo-btn-ghost', 'tempo-link-arrow' ];

	tinymce.PluginManager.add( 'tempo_formats', function ( editor ) {
		// editor.formatter isn't attached yet while plugins are being
		// loaded (confirmed via a real "Cannot read properties of
		// undefined (reading 'register')" error at this exact call) —
		// defer anything that needs the fully-initialized editor to
		// the 'init' event, same as any editor.dom/selection-dependent
		// setup would need to.
		editor.on( 'init', function () {
			COLORS.forEach( function ( color ) {
				editor.formatter.register( 'tempo_text_' + color.name, {
					inline: 'span',
					classes: 'tempo-text-' + color.name,
				} );
			} );
		} );

		function applyColor( name ) {
			COLORS.forEach( function ( color ) {
				if ( color.name !== name ) {
					editor.formatter.remove( 'tempo_text_' + color.name );
				}
			} );

			if ( name ) {
				editor.formatter.toggle( 'tempo_text_' + name );
			}
		}

		function getLink() {
			return editor.dom.getParent( editor.selection.getNode(), 'a' );
		}

		function applyButtonStyle( classes ) {
			var link = getLink();

			if ( ! link ) {
				editor.notificationManager.open( {
					text: 'Place the cursor inside a link first.',
					type: 'warning',
					timeout: 4000,
				} );
				return;
			}

			editor.dom.removeClass( link, ALL_BUTTON_CLASSES.join( ' ' ) );

			if ( classes ) {
				editor.dom.addClass( link, classes.join( ' ' ) );
			}
		}

		function watchLinkContext( item ) {
			item.onPostRender = function () {
				var menuItem = this;
				editor.on( 'NodeChange', function () {
					menuItem.disabled( ! getLink() );
				} );
			};
		}

		var colorMenu = COLORS.map( function ( color ) {
			return {
				text: color.label,
				onclick: function () {
					applyColor( color.name );
				},
			};
		} );

		colorMenu.push( {
			text: 'Default',
			onclick: function () {
				applyColor( null );
			},
		} );

		var buttonMenu = BUTTON_STYLES.map( function ( style ) {
			var item = {
				text: style.label,
				onclick: function () {
					applyButtonStyle( style.classes );
				},
			};
			watchLinkContext( item );
			return item;
		} );

		var removeButtonItem = {
			text: 'Remove button style',
			onclick: function () {
				applyButtonStyle( null );
			},
		};
		watchLinkContext( removeButtonItem );
		buttonMenu.push( removeButtonItem );

		editor.addButton( 'tempo_formats', {
			type: 'menubutton',
			text: 'Formats',
			icon: false,
			menu: [
				{ text: 'Colors', menu: colorMenu },
				{ text: 'Buttons', menu: buttonMenu },
			],
		} );
	} );
} )();
