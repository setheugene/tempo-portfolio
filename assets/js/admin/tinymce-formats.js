/**
 * Custom "Formats" TinyMCE dropdown for ACF WYSIWYG fields — houses the
 * Typography, Color, Buttons and List Style submenus (and any future WYSIWYG format
 * additions).
 *
 * Typography vs. the core Paragraph/Heading dropdown: Typography only
 * adds a .tempo-type-* class to the current block (styles in app.css's
 * .tempo-prose rules), never changes its tag, so an h1 can look like
 * Heading Two. Picking a tag from the core dropdown means "this tag,
 * with its own style", so doing that clears any Typography class on
 * the affected blocks.
 *
 * Plain TinyMCE 4 plugin (tinymce.PluginManager.add), matching the
 * legacy editor API WordPress core still bundles (WP 6.4-6.7 ships
 * TinyMCE 4.9.x) — not the newer TinyMCE 5/6 ui.registry API. Loaded
 * as a classic script via the mce_external_plugins filter
 * (inc/editor.php), never through the Vite pipeline: TinyMCE plugins
 * must run as synchronous global scripts, not ES modules.
 */
( function () {
	// Fixed palette swatches for text, same color in every
	// light/dark/accent section. Inline <span> format, so it works on a
	// few words or whole paragraphs. `name` is the class suffix and
	// matches the primitives.css slot (stored in saved content, so
	// never rename it); `label` is what editors see, and is the only
	// thing to change if a client fork's palette changes hue.
	var COLORS = [
		{ name: 'white', label: 'White' },
		{ name: 'charcoal', label: 'Charcoal' },
		{ name: 'dark-1', label: 'Blue' },
		{ name: 'mid-1', label: 'Light Blue' },
	];

	// Earlier Colors-menu options, no longer offered. Still registered
	// (and still styled in app.css) so content that already uses them
	// renders, and so picking a new color or Default replaces them.
	var LEGACY_COLORS = [ 'primary', 'secondary', 'accent', 'success', 'warning', 'danger' ];

	var BUTTON_STYLES = [
		{ label: 'Primary button', classes: [ 'tempo-btn', 'tempo-btn-primary' ] },
		{ label: 'Ghost button', classes: [ 'tempo-btn', 'tempo-btn-ghost' ] },
		{ label: 'Arrow link', classes: [ 'tempo-link-arrow' ] },
	];

	var ALL_BUTTON_CLASSES = [ 'tempo-btn', 'tempo-btn-primary', 'tempo-btn-ghost', 'tempo-link-arrow' ];

	// List Style: a tempo-list-<name> class on the ul/ol (styles in
	// app.css). Stored in saved content, so never rename `name`.
	var LIST_STYLES = [ { name: 'check', label: 'Checkmark List' } ];

	function listClass( name ) {
		return 'tempo-list-' + name;
	}

	// Figma text styles — mirrors tokens.css's --text-* type scale.
	var TYPE_STYLES = [
		{ name: 'heading-1', label: 'Heading One' },
		{ name: 'heading-2', label: 'Heading Two' },
		{ name: 'heading-3', label: 'Heading Three' },
		{ name: 'heading-4', label: 'Heading Four' },
		{ name: 'heading-5', label: 'Heading Five' },
		{ name: 'heading-6', label: 'Heading Six' },
		{ name: 'paragraph', label: 'Paragraph Default' },
		{ name: 'paragraph-lg', label: 'Paragraph Large' },
		{ name: 'paragraph-lg-bold', label: 'Paragraph Large Bold' },
		{ name: 'paragraph-sm', label: 'Paragraph Small' },
	];

	// Block elements a Typography style can be applied to.
	var TYPE_SELECTOR = 'p,h1,h2,h3,h4,h5,h6,li,blockquote';

	// Core block-format values (WP's Paragraph/Heading dropdown and its
	// Shift+Alt+1-9 shortcuts) that should reset Typography styling.
	var CORE_BLOCK_FORMATS = /^(p|h[1-6]|pre|address|div|blockquote)$/;

	function typeFormat( name ) {
		return 'tempo_type_' + name;
	}

	function typeClass( name ) {
		return 'tempo-type-' + name;
	}

	tinymce.PluginManager.add( 'tempo_formats', function ( editor ) {
		// editor.formatter isn't attached yet while plugins are being
		// loaded (confirmed via a real "Cannot read properties of
		// undefined (reading 'register')" error at this exact call) —
		// defer anything that needs the fully-initialized editor to
		// the 'init' event, same as any editor.dom/selection-dependent
		// setup would need to.
		editor.on( 'init', function () {
			TYPE_STYLES.forEach( function ( style ) {
				editor.formatter.register( typeFormat( style.name ), {
					selector: TYPE_SELECTOR,
					classes: typeClass( style.name ),
				} );
			} );

			COLORS.map( function ( color ) {
				return color.name;
			} ).concat( LEGACY_COLORS ).forEach( function ( name ) {
				editor.formatter.register( 'tempo_text_' + name, {
					inline: 'span',
					classes: 'tempo-text-' + name,
				} );
			} );
		} );

		function applyColor( name ) {
			editor.undoManager.transact( function () {
				COLORS.map( function ( color ) {
					return color.name;
				} ).concat( LEGACY_COLORS ).forEach( function ( other ) {
					if ( other !== name ) {
						editor.formatter.remove( 'tempo_text_' + other );
					}
				} );

				if ( name ) {
					editor.formatter.toggle( 'tempo_text_' + name );
				}
			} );
		}

		function applyTypeStyle( name ) {
			editor.undoManager.transact( function () {
				TYPE_STYLES.forEach( function ( style ) {
					if ( style.name !== name ) {
						editor.formatter.remove( typeFormat( style.name ) );
					}
				} );

				if ( name ) {
					editor.formatter.apply( typeFormat( name ) );
				}
			} );

			editor.nodeChanged();
		}

		// Core dropdown picks run through execCommand (mceToggleFormat
		// from the dropdown, FormatBlock from shortcuts); our own
		// formats go through editor.formatter directly, so they never
		// trigger this.
		editor.on( 'ExecCommand', function ( e ) {
			var command = ( e.command || '' ).toLowerCase();
			var value = String( e.value || '' ).toLowerCase();

			if ( ( 'mcetoggleformat' !== command && 'formatblock' !== command ) || ! CORE_BLOCK_FORMATS.test( value ) ) {
				return;
			}

			editor.selection.getSelectedBlocks().forEach( function ( block ) {
				TYPE_STYLES.forEach( function ( style ) {
					editor.dom.removeClass( block, typeClass( style.name ) );
				} );
			} );
		} );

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

		// Button group: a .tempo-btn-group class on the <p> holding the
		// buttons (styles in app.css). Buttons on separate lines are
		// separate <p>s, so grouping a selection that spans several
		// merges their contents into the first one.
		var GROUP_CLASS = 'tempo-btn-group';

		function getButtonBlocks() {
			return editor.selection.getSelectedBlocks().filter( function ( block ) {
				return 'P' === block.nodeName && block.querySelector( '.tempo-btn' );
			} );
		}

		function toggleButtonGroup() {
			var blocks = getButtonBlocks();

			if ( ! blocks.length ) {
				editor.notificationManager.open( {
					text: 'Place the cursor in (or select) a line with buttons first.',
					type: 'warning',
					timeout: 4000,
				} );
				return;
			}

			var first = blocks[ 0 ];

			editor.undoManager.transact( function () {
				if ( 1 === blocks.length && editor.dom.hasClass( first, GROUP_CLASS ) ) {
					editor.dom.removeClass( first, GROUP_CLASS );
					return;
				}

				blocks.slice( 1 ).forEach( function ( block ) {
					first.appendChild( editor.getDoc().createTextNode( ' ' ) );
					while ( block.firstChild ) {
						first.appendChild( block.firstChild );
					}
					editor.dom.remove( block );
				} );

				editor.dom.addClass( first, GROUP_CLASS );
			} );

			editor.selection.select( first, true );
			editor.selection.collapse( false );
			editor.nodeChanged();
		}

		function watchLinkContext( item ) {
			item.onPostRender = function () {
				var menuItem = this;
				editor.on( 'NodeChange', function () {
					menuItem.disabled( ! getLink() );
				} );
			};
		}

		var typeMenu = TYPE_STYLES.map( function ( style ) {
			return {
				text: style.label,
				onclick: function () {
					applyTypeStyle( style.name );
				},
				onPostRender: function () {
					var menuItem = this;
					menuItem.active( editor.formatter.match( typeFormat( style.name ) ) );
					editor.formatter.formatChanged( typeFormat( style.name ), function ( state ) {
						menuItem.active( state );
					} );
				},
			};
		} );

		typeMenu.push( {
			text: 'Default (match tag)',
			onclick: function () {
				applyTypeStyle( null );
			},
		} );

		var colorMenu = COLORS.map( function ( color ) {
			return {
				text: color.label,
				onclick: function () {
					applyColor( color.name );
				},
				onPostRender: function () {
					var menuItem = this;
					menuItem.active( editor.formatter.match( 'tempo_text_' + color.name ) );
					editor.formatter.formatChanged( 'tempo_text_' + color.name, function ( state ) {
						menuItem.active( state );
					} );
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

		buttonMenu.push( {
			text: 'Button group',
			onclick: toggleButtonGroup,
			onPostRender: function () {
				var menuItem = this;
				var update = function () {
					var blocks = getButtonBlocks();
					menuItem.disabled( ! blocks.length );
					menuItem.active( 1 === blocks.length && editor.dom.hasClass( blocks[ 0 ], GROUP_CLASS ) );
				};
				update();
				editor.on( 'NodeChange', update );
			},
		} );

		// Every list the selection touches (the innermost one, for a
		// nested list), or the list holding the cursor.
		function getLists() {
			var lists = [];
			var add = function ( list ) {
				if ( list && -1 === lists.indexOf( list ) ) {
					lists.push( list );
				}
			};

			editor.selection.getSelectedBlocks().forEach( function ( block ) {
				add( editor.dom.getParent( block, 'ul,ol' ) );
			} );

			if ( ! lists.length ) {
				add( editor.dom.getParent( editor.selection.getNode(), 'ul,ol' ) );
			}

			return lists;
		}

		function applyListStyle( name ) {
			var lists = getLists();

			if ( ! lists.length ) {
				editor.notificationManager.open( {
					text: 'Place the cursor inside a bulleted or numbered list first.',
					type: 'warning',
					timeout: 4000,
				} );
				return;
			}

			editor.undoManager.transact( function () {
				lists.forEach( function ( list ) {
					LIST_STYLES.forEach( function ( style ) {
						editor.dom.removeClass( list, listClass( style.name ) );
					} );

					if ( name ) {
						editor.dom.addClass( list, listClass( name ) );
					}
				} );
			} );

			editor.nodeChanged();
		}

		var listMenu = LIST_STYLES.map( function ( style ) {
			return {
				text: style.label,
				onclick: function () {
					applyListStyle( style.name );
				},
				onPostRender: function () {
					var menuItem = this;
					var update = function () {
						var lists = getLists();
						menuItem.disabled( ! lists.length );
						menuItem.active(
							!! lists.length &&
								lists.every( function ( list ) {
									return editor.dom.hasClass( list, listClass( style.name ) );
								} )
						);
					};
					update();
					editor.on( 'NodeChange', update );
				},
			};
		} );

		listMenu.push( {
			text: 'Default',
			onclick: function () {
				applyListStyle( null );
			},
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
				{ text: 'Typography', menu: typeMenu },
				{ text: 'Color', menu: colorMenu },
				{ text: 'Buttons', menu: buttonMenu },
				{ text: 'List Style', menu: listMenu },
			],
		} );
	} );
} )();
