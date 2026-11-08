/**
 * Renders a drag-to-pan / scroll-to-zoom crop preview for every
 * tempo_image_crop_field() group (inc/image-crop.php) once an image is
 * selected, and writes the resulting crop_zoom/crop_x/crop_y numbers
 * into their real ACF fields via field.val() — no custom AJAX or save
 * hook, ACF saves them exactly like any other field.
 *
 * Same action-hook idiom as assets/js/admin/fields.js: ready_field +
 * append_field (fields present at load, and rows added later via "Add
 * Component"), plus a manually-filtered change_field (not type-scoped
 * by ACF). Scoped per group instance via
 * field.$el.closest('.acf-field[data-type="group"]') instead of
 * .layout, so multiple crop fields on one page never cross-wire.
 */

const MIN_ZOOM = 1;
const MAX_ZOOM = 4;
const ZOOM_BUTTON_STEP = 0.2;

function getCropGroup( imageField ) {
	const $group = imageField.$el.closest( '.acf-field[data-type="group"]' );
	if ( ! $group.length ) {
		return null;
	}

	const mount = $group[ 0 ].querySelector( '[data-tempo-crop-mount]' );
	return mount ? { $group, mount } : null;
}

function getValueFields( $group ) {
	return {
		zoom: acf.getFields( { name: 'crop_zoom', parent: $group } )[ 0 ],
		x: acf.getFields( { name: 'crop_x', parent: $group } )[ 0 ],
		y: acf.getFields( { name: 'crop_y', parent: $group } )[ 0 ],
	};
}

function clamp( value, min, max ) {
	return Math.min( max, Math.max( min, value ) );
}

// The hidden number fields use step="0.01" — ACF's client-side
// validation runs the input through the browser's native constraint
// validation, which rejects a value that isn't an exact multiple of
// that step (e.g. drag math producing 39.5833...% fails as "not a
// valid value"). Round to 2 decimals before ever writing a value.
function round( value ) {
	return Math.round( value * 100 ) / 100;
}

function renderCropTool( imageField, mount, values, ratio ) {
	const src = imageField.$el.find( 'img[data-name="image"]' ).attr( 'src' );

	mount.innerHTML = '';

	if ( ! src ) {
		return;
	}

	const instructions = document.createElement( 'p' );
	instructions.className = 'tempo-crop-instructions';
	instructions.textContent = 'Click and drag to position image crop';
	mount.appendChild( instructions );

	const frame = document.createElement( 'div' );
	frame.className = 'tempo-crop-tool';
	frame.style.aspectRatio = String( ratio );

	const img = document.createElement( 'img' );
	img.className = 'tempo-crop-tool-image';
	img.src = src;
	img.draggable = false;
	frame.appendChild( img );
	mount.appendChild( frame );

	const zoomControls = document.createElement( 'div' );
	zoomControls.className = 'tempo-crop-zoom-controls';

	const zoomOutBtn = document.createElement( 'button' );
	zoomOutBtn.type = 'button';
	zoomOutBtn.className = 'tempo-crop-zoom-btn tempo-crop-zoom-out';
	zoomOutBtn.textContent = '−';
	zoomOutBtn.setAttribute( 'aria-label', 'Zoom out' );

	const zoomInBtn = document.createElement( 'button' );
	zoomInBtn.type = 'button';
	zoomInBtn.className = 'tempo-crop-zoom-btn tempo-crop-zoom-in';
	zoomInBtn.textContent = '+';
	zoomInBtn.setAttribute( 'aria-label', 'Zoom in' );

	zoomControls.appendChild( zoomOutBtn );
	zoomControls.appendChild( zoomInBtn );
	mount.appendChild( zoomControls );

	const state = {
		zoom: parseFloat( values.zoom.val() ) || MIN_ZOOM,
		x: parseFloat( values.x.val() ) || 50,
		y: parseFloat( values.y.val() ) || 50,
	};

	function applyTransform() {
		img.style.objectPosition = `${ state.x }% ${ state.y }%`;
		img.style.transformOrigin = `${ state.x }% ${ state.y }%`;
		img.style.transform = `scale(${ state.zoom })`;
		zoomOutBtn.disabled = state.zoom <= MIN_ZOOM;
		zoomInBtn.disabled = state.zoom >= MAX_ZOOM;
	}

	function commit() {
		values.zoom.val( round( state.zoom ) );
		values.x.val( round( state.x ) );
		values.y.val( round( state.y ) );
	}

	function stepZoom( delta ) {
		state.zoom = clamp( state.zoom + delta, MIN_ZOOM, MAX_ZOOM );
		applyTransform();
		commit();
	}

	zoomOutBtn.addEventListener( 'click', () => stepZoom( -ZOOM_BUTTON_STEP ) );
	zoomInBtn.addEventListener( 'click', () => stepZoom( ZOOM_BUTTON_STEP ) );

	applyTransform();

	// Pointer drag-to-pan.
	let dragging = null;
	frame.addEventListener( 'pointerdown', ( e ) => {
		dragging = { startX: e.clientX, startY: e.clientY, origX: state.x, origY: state.y };
		frame.setPointerCapture( e.pointerId );
	} );
	frame.addEventListener( 'pointermove', ( e ) => {
		if ( ! dragging ) {
			return;
		}

		const rect = frame.getBoundingClientRect();
		const dxPct = ( ( e.clientX - dragging.startX ) / rect.width ) * 100;
		const dyPct = ( ( e.clientY - dragging.startY ) / rect.height ) * 100;
		state.x = clamp( dragging.origX - dxPct, 0, 100 );
		state.y = clamp( dragging.origY - dyPct, 0, 100 );
		applyTransform();
	} );
	[ 'pointerup', 'pointercancel' ].forEach( ( evt ) => {
		frame.addEventListener( evt, () => {
			if ( ! dragging ) {
				return;
			}

			dragging = null;
			commit();
		} );
	} );

	// Scroll-to-zoom.
	frame.addEventListener(
		'wheel',
		( e ) => {
			e.preventDefault();
			state.zoom = clamp( state.zoom - e.deltaY * 0.01, MIN_ZOOM, MAX_ZOOM );
			applyTransform();
			commit();
		},
		{ passive: false }
	);

	// Touch pinch-to-zoom (two active pointers).
	const activePointers = new Map();
	let pinchStartDist = null;
	let pinchStartZoom = null;
	frame.addEventListener( 'pointerdown', ( e ) => {
		activePointers.set( e.pointerId, { x: e.clientX, y: e.clientY } );
	} );
	frame.addEventListener( 'pointermove', ( e ) => {
		if ( ! activePointers.has( e.pointerId ) ) {
			return;
		}

		activePointers.set( e.pointerId, { x: e.clientX, y: e.clientY } );
		if ( activePointers.size !== 2 ) {
			return;
		}

		const [ p1, p2 ] = [ ...activePointers.values() ];
		const dist = Math.hypot( p1.x - p2.x, p1.y - p2.y );
		if ( pinchStartDist === null ) {
			pinchStartDist = dist;
			pinchStartZoom = state.zoom;
			return;
		}

		state.zoom = clamp( pinchStartZoom * ( dist / pinchStartDist ), MIN_ZOOM, MAX_ZOOM );
		applyTransform();
	} );
	[ 'pointerup', 'pointercancel' ].forEach( ( evt ) => {
		frame.addEventListener( evt, ( e ) => {
			activePointers.delete( e.pointerId );
			if ( activePointers.size < 2 ) {
				pinchStartDist = null;
				commit();
			}
		} );
	} );
}

function initCropField( imageField ) {
	const found = getCropGroup( imageField );
	if ( ! found ) {
		return; // an ordinary, non-crop image field — leave it alone.
	}

	const { $group, mount } = found;
	const ratio = parseFloat( mount.dataset.ratio ) || 1;
	const values = getValueFields( $group );
	if ( ! values.zoom || ! values.x || ! values.y ) {
		return;
	}

	// ACF fires change_field for an image field *before* it finishes
	// updating that field's own preview <img src> — reading it
	// synchronously here would race and see the still-empty/stale src.
	// Deferring one tick lets ACF's own DOM update land first.
	setTimeout( () => renderCropTool( imageField, mount, values, ratio ), 0 );
}

[ 'ready_field/type=image', 'append_field/type=image' ].forEach( ( action ) => {
	acf.addAction( action, ( field ) => {
		if ( field.get( 'name' ) !== 'image' ) {
			return;
		}

		initCropField( field );
	} );
} );

// change_field isn't type-scoped by ACF, so filter manually.
acf.addAction( 'change_field', ( field ) => {
	if ( field.get( 'type' ) !== 'image' || field.get( 'name' ) !== 'image' ) {
		return;
	}

	initCropField( field );
} );
