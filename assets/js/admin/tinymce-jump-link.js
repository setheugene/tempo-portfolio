/**
 * "Jump link" button for the blog post content editor (Classic
 * Editor). single.php lists a post's H2s as "On this page" links; this
 * lets the writer give a long heading a short link label, or leave a
 * heading out of the list, without leaving the heading.
 *
 * Click in an H2 and the button enables; it opens a small dialog with
 * "Link text" and "Show in jump links". The settings are saved on the
 * <h2> itself, so they move, and get deleted, with the heading:
 *   data-jump-label="Sign up"  short link text
 *   data-jump-hide="1"         leave this heading out of the list
 * Stored in post content: never rename them on a site with posts
 * (CLAUDE.md "Data-schema warning"). inc/blog.php reads them and
 * strips them from the front-end HTML.
 *
 * Inside the editor, a small note above each heading shows its
 * setting (CSS ::before, so it's never part of the content).
 *
 * Plain TinyMCE 4 plugin, loaded as a classic script via
 * mce_external_plugins (inc/blog.php), like tinymce-formats.js.
 * Registered only on the post edit screen, for the 'content' editor.
 */
( function () {
	var LABEL_ATTR = 'data-jump-label';
	var HIDE_ATTR = 'data-jump-hide';

	var EDITOR_CSS =
		'h2[' + LABEL_ATTR + ']::before, h2[' + HIDE_ATTR + ']::before {' +
		'display: block; width: fit-content; margin-bottom: 6px; padding: 2px 8px;' +
		'border-radius: 4px; background: #f0f6fc; color: #2271b1;' +
		'font: 500 12px/1.5 -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; letter-spacing: 0; }' +
		'h2[' + LABEL_ATTR + ']::before { content: "Jump link: " attr(' + LABEL_ATTR + '); }' +
		'h2[' + HIDE_ATTR + ']::before { content: "Not in jump links"; background: #f6f7f7; color: #50575e; }';

	tinymce.PluginManager.add( 'tempo_jump_link', function ( editor ) {
		if ( editor.id !== 'content' ) {
			return;
		}

		function currentHeading() {
			// The toolbar renders before the editor's document exists.
			if ( ! editor.dom || ! editor.selection ) {
				return null;
			}

			return editor.dom.getParent( editor.selection.getNode(), 'h2', editor.getBody() );
		}

		function openDialog() {
			var heading = currentHeading();
			if ( ! heading ) {
				return;
			}

			var headingText = ( heading.textContent || '' ).trim();

			editor.windowManager.open( {
				title: 'Jump link',
				width: 420,
				height: 150,
				body: [
					{
						type: 'checkbox',
						name: 'show',
						text: 'Show in jump links',
						checked: ! heading.hasAttribute( HIDE_ATTR ),
					},
					{
						type: 'textbox',
						name: 'label',
						label: 'Link text',
						value: heading.getAttribute( LABEL_ATTR ) || '',
						placeholder: headingText,
						tooltip: 'Leave empty to use the heading.',
					},
					{
						type: 'container',
						html:
							'<p style="margin: 4px 0 0; color: #646970; white-space: normal;">' +
							'A shorter label for this heading in the post\'s "On this page" links. ' +
							'Leave empty to use the heading itself.</p>',
					},
				],
				onsubmit: function ( e ) {
					var label = ( e.data.label || '' ).trim();

					editor.undoManager.transact( function () {
						editor.dom.setAttrib( heading, HIDE_ATTR, e.data.show ? null : '1' );
						editor.dom.setAttrib( heading, LABEL_ATTR, label && label !== headingText ? label : null );
					} );

					editor.nodeChanged();
					editor.fire( 'change' );
				},
			} );
		}

		editor.addButton( 'tempo_jump_link', {
			text: 'Jump link',
			icon: false,
			tooltip: 'Jump link: short label for this heading in "On this page"',
			onclick: openDialog,
			onPostRender: function () {
				var button = this;

				function update() {
					button.disabled( ! currentHeading() );
				}

				editor.on( 'NodeChange', update );
				update();
			},
		} );

		editor.on( 'init', function () {
			editor.dom.addStyle( EDITOR_CSS );
		} );

		// Enter in the middle of a heading splits it in two, and TinyMCE
		// copies the heading's attributes onto the new half. Keep a
		// label only on the first heading that carries it.
		editor.on( 'NewBlock', function ( e ) {
			if ( e.newBlock && e.newBlock.nodeName === 'H2' ) {
				editor.dom.setAttrib( e.newBlock, LABEL_ATTR, null );
				editor.dom.setAttrib( e.newBlock, HIDE_ATTR, null );
			}
		} );
	} );
} )();
