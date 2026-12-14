/**
 * Process Steps: prev/next arrows for the horizontally scrolling strip.
 *
 * Progressive enhancement only. The strip is a native scroll container
 * with CSS scroll-snap, so it already scrolls by touch, trackpad and
 * keyboard. This script shows the arrows once the strip actually
 * overflows, scrolls it one card per click, and disables an arrow at
 * either end. It only reacts to the visitor's own scrolling to update
 * that disabled state; nothing moves on its own, and nothing tracks
 * page scroll.
 */

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function initProcessSteps(section) {
	const track = section.querySelector('[data-ps-track]');
	const controls = section.querySelector('[data-ps-controls]');
	const prev = section.querySelector('[data-ps-prev]');
	const next = section.querySelector('[data-ps-next]');
	if (!track || !controls || !prev || !next) return;

	const update = () => {
		const max = track.scrollWidth - track.clientWidth;
		const overflows = max > 1;
		controls.hidden = !overflows;
		track.toggleAttribute('data-ps-enhanced', overflows);
		// aria-disabled rather than disabled, so a focused arrow keeps focus
		// when it reaches the end.
		prev.setAttribute('aria-disabled', String(track.scrollLeft <= 1));
		next.setAttribute('aria-disabled', String(track.scrollLeft >= max - 1));
	};

	const go = (direction, button) => {
		if (button.getAttribute('aria-disabled') === 'true') return;
		const card = track.querySelector('[data-ps-card]');
		const step = card ? card.getBoundingClientRect().width : track.clientWidth;
		track.scrollBy({ left: step * direction, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
	};

	prev.addEventListener('click', () => go(-1, prev));
	next.addEventListener('click', () => go(1, next));

	let frame = 0;
	track.addEventListener(
		'scroll',
		() => {
			if (frame) return;
			frame = requestAnimationFrame(() => {
				frame = 0;
				update();
			});
		},
		{ passive: true }
	);

	new ResizeObserver(update).observe(track);
	update();
}

document.querySelectorAll('[data-component="process-steps"]').forEach(initProcessSteps);
