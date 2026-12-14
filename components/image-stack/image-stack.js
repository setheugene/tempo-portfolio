/**
 * Image Stack: drag the photos around to see the ones underneath.
 *
 * Progressive enhancement only: without JS the pile just sits there.
 * The photo you pick up (or focus) comes to the top of the pile, and
 * it can't be dragged past the section's edges. It always passes under
 * the content card; that's the markup's stacking order (see
 * image-stack.php), not something this script does.
 *
 * Keyboard: each photo becomes focusable; the arrow keys move it
 * (Shift for bigger steps). That's also the non-drag alternative.
 *
 * This script only writes each photo's --is-dx/--is-dy (the drag
 * offset, on top of its preset place in the pile) and z-index.
 */

const KEY_STEP = 16;
const KEY_STEP_LARGE = 64;

function initImageStack(section) {
	const stack = section.querySelector('[data-is-stack]');
	if (!stack) return;
	const photos = Array.from(stack.querySelectorAll('[data-is-photo]'));
	if (!photos.length) return;

	const offsets = new Map(photos.map((photo) => [photo, { x: 0, y: 0 }]));
	let top = photos.length;

	const bringToFront = (photo) => {
		if (Number(photo.style.zIndex) === top) return;
		top += 1;
		photo.style.zIndex = String(top);
	};

	// Apply an offset, then pull it back by however far the photo's
	// (rotated) box now pokes outside the section.
	const place = (photo, x, y) => {
		const apply = () => {
			photo.style.setProperty('--is-dx', `${x}px`);
			photo.style.setProperty('--is-dy', `${y}px`);
		};
		apply();

		const box = photo.getBoundingClientRect();
		const bounds = section.getBoundingClientRect();
		if (box.left < bounds.left) x += bounds.left - box.left;
		else if (box.right > bounds.right) x -= box.right - bounds.right;
		if (box.top < bounds.top) y += bounds.top - box.top;
		else if (box.bottom > bounds.bottom) y -= box.bottom - bounds.bottom;

		apply();
		offsets.set(photo, { x, y });
	};

	const hintId = stack.getAttribute('data-is-hint');

	photos.forEach((photo) => {
		photo.tabIndex = 0;
		if (hintId) photo.setAttribute('aria-describedby', hintId);

		let drag = null;

		photo.addEventListener('pointerdown', (event) => {
			if (event.pointerType === 'mouse' && event.button !== 0) return;
			event.preventDefault();
			bringToFront(photo);
			photo.setPointerCapture(event.pointerId);
			photo.setAttribute('data-is-dragging', '');
			const start = offsets.get(photo);
			drag = { id: event.pointerId, startX: event.clientX, startY: event.clientY, x: start.x, y: start.y };
		});

		photo.addEventListener('pointermove', (event) => {
			if (!drag || event.pointerId !== drag.id) return;
			place(photo, drag.x + event.clientX - drag.startX, drag.y + event.clientY - drag.startY);
		});

		const end = (event) => {
			if (!drag || event.pointerId !== drag.id) return;
			drag = null;
			photo.removeAttribute('data-is-dragging');
		};
		photo.addEventListener('pointerup', end);
		photo.addEventListener('pointercancel', end);

		photo.addEventListener('focus', () => bringToFront(photo));

		photo.addEventListener('keydown', (event) => {
			const step = event.shiftKey ? KEY_STEP_LARGE : KEY_STEP;
			const moves = { ArrowLeft: [-step, 0], ArrowRight: [step, 0], ArrowUp: [0, -step], ArrowDown: [0, step] };
			const move = moves[event.key];
			if (!move) return;
			event.preventDefault();
			const { x, y } = offsets.get(photo);
			place(photo, x + move[0], y + move[1]);
		});
	});

	// Keep moved photos inside the section when it changes size.
	new ResizeObserver(() => {
		offsets.forEach(({ x, y }, photo) => {
			if (x || y) place(photo, x, y);
		});
	}).observe(section);

	section.setAttribute('data-is-enhanced', '');
}

document.querySelectorAll('[data-component="image-stack"]').forEach(initImageStack);
