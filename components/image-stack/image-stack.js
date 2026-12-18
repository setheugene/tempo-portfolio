/**
 * Image Stack: drag the photos around to see the ones underneath.
 *
 * Progressive enhancement only: without JS the pile just sits there.
 * The photo you pick up (or focus) comes to the top of the pile, and
 * it can be dragged partly past the section's edges (the section clips
 * it), but never so far that less than KEEP_VISIBLE of it is left to
 * grab, so a photo can't be lost. It always passes under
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
// Share of a photo's width/height that must stay inside the section.
const KEEP_VISIBLE = 0.3;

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

	// Apply an offset, then pull it back if less than KEEP_VISIBLE of
	// the photo's (rotated) box is still inside the section.
	const place = (photo, x, y) => {
		const apply = () => {
			photo.style.setProperty('--is-dx', `${x}px`);
			photo.style.setProperty('--is-dy', `${y}px`);
		};
		apply();

		const box = photo.getBoundingClientRect();
		const bounds = section.getBoundingClientRect();
		const keepX = box.width * KEEP_VISIBLE;
		const keepY = box.height * KEEP_VISIBLE;
		if (box.right < bounds.left + keepX) x += bounds.left + keepX - box.right;
		else if (box.left > bounds.right - keepX) x -= box.left - (bounds.right - keepX);
		if (box.bottom < bounds.top + keepY) y += bounds.top + keepY - box.bottom;
		else if (box.top > bounds.bottom - keepY) y -= box.top - (bounds.bottom - keepY);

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

	// Keep moved photos within reach when the section changes size.
	new ResizeObserver(() => {
		offsets.forEach(({ x, y }, photo) => {
			if (x || y) place(photo, x, y);
		});
	}).observe(section);

	section.setAttribute('data-is-enhanced', '');
	initDragLabel(section, stack);
}

// The "drag" cue: shown once the pile scrolls into view, dismissed for
// good (until the next page load) the first time the visitor points at
// the stack or tabs into it. pointerenter covers touch too, since a
// touch fires it on press. A one-time reveal, not scroll-linked motion.
function initDragLabel(section, stack) {
	const label = section.querySelector('[data-is-drag-label]');
	if (!label) return;

	let observer = null;

	const dismiss = () => {
		stack.removeEventListener('pointerenter', dismiss);
		stack.removeEventListener('focusin', dismiss);
		if (observer) observer.disconnect();
		if (label.getAttribute('data-is-drag-label') !== 'visible') {
			label.remove();
			return;
		}
		label.setAttribute('data-is-drag-label', 'gone');
		label.addEventListener('transitionend', () => label.remove(), { once: true });
		// Fallback in case the transition never runs (e.g. tab in background).
		setTimeout(() => label.remove(), 600);
	};

	stack.addEventListener('pointerenter', dismiss);
	stack.addEventListener('focusin', dismiss);

	observer = new IntersectionObserver(
		(entries) => {
			if (!entries.some((entry) => entry.isIntersecting)) return;
			observer.disconnect();
			label.setAttribute('data-is-drag-label', 'visible');
		},
		{ threshold: 0.5 }
	);
	observer.observe(stack);
}

document.querySelectorAll('[data-component="image-stack"]').forEach(initImageStack);
