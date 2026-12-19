/**
 * Related Posts: prev/next arrows for the horizontally scrolling row of
 * post cards.
 *
 * Progressive enhancement only. The row is a native scroll container
 * with CSS scroll-snap, so it already scrolls by touch, trackpad and
 * keyboard. This script shows the arrows once the row actually
 * overflows, scrolls it one card per click, and disables an arrow at
 * either end. It only reacts to the visitor's own scrolling of the row;
 * nothing moves on its own, and nothing tracks page scroll.
 */

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function initRelatedPosts(section) {
	const track = section.querySelector('[data-rp-track]');
	const controls = section.querySelector('[data-rp-controls]');
	const prev = section.querySelector('[data-rp-prev]');
	const next = section.querySelector('[data-rp-next]');
	if (!track || !controls || !prev || !next) return;

	const update = () => {
		const max = track.scrollWidth - track.clientWidth;
		const overflows = max > 1;
		controls.hidden = !overflows;
		track.toggleAttribute('data-rp-enhanced', overflows);
		// aria-disabled rather than disabled, so a focused arrow keeps focus
		// when it reaches the end.
		prev.setAttribute('aria-disabled', String(track.scrollLeft <= 1));
		next.setAttribute('aria-disabled', String(track.scrollLeft >= max - 1));
	};

	// One card plus the gap after it: the distance between two cards' left edges.
	const stepSize = () => {
		const [first, second] = track.querySelectorAll('[data-rp-card]');
		if (first && second) return second.offsetLeft - first.offsetLeft;
		return track.clientWidth;
	};

	const go = (direction, button) => {
		if (button.getAttribute('aria-disabled') === 'true') return;
		track.scrollBy({ left: stepSize() * direction, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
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

document.querySelectorAll('[data-component="related-posts"]').forEach(initRelatedPosts);
