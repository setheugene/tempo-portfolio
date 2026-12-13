/**
 * Vertical Marquee: steps the list up one line at a time, pausing on each.
 *
 * Progressive enhancement only. The CSS positions the list from its
 * --vm-index custom property and handles the slide; this script just
 * advances that index on a timer. To loop seamlessly it clones the rows
 * above and below the real ones (aria-hidden, so screen readers still
 * get the list once) and, after landing on the first clone past the
 * end, jumps back to the matching real row with transitions disabled.
 *
 * It's a discrete step on a timer, not scroll-linked motion. It pauses
 * while the section is off screen and doesn't run at all for visitors
 * who prefer reduced motion: they get the static list with the first
 * line in the outlined row.
 */

const HOLD_MS = 1800;

function durationMs(el) {
	const value = getComputedStyle(el).transitionDuration.split(',')[0].trim();
	return value.endsWith('ms') ? parseFloat(value) : parseFloat(value) * 1000;
}

function initMarquee(section) {
	const list = section.querySelector('[data-vm-list]');
	const check = section.querySelector('[data-vm-check]');
	const viewport = section.querySelector('.tempo-vertical-marquee-mask');
	if (!list || !viewport) return;

	const originals = Array.from(list.children);
	const count = originals.length;
	if (count < 2) return;

	// Rows needed on each side of the centre to keep the viewport full,
	// measured on the clipping box (which runs into the section padding at lg).
	const rowHeight = originals[0].offsetHeight || 1;
	const perSide = Math.max(4, Math.ceil(viewport.offsetHeight / 2 / rowHeight) + 1);
	const sets = Math.ceil((perSide + 1) / count);

	const makeClones = () =>
		originals.map((row) => {
			const clone = row.cloneNode(true);
			clone.setAttribute('aria-hidden', 'true');
			clone.removeAttribute('data-vm-active');
			return clone;
		});

	for (let i = 0; i < sets; i++) {
		list.prepend(...makeClones());
		list.append(...makeClones());
	}

	const rows = Array.from(list.children);
	const first = sets * count; // index of the first real row
	let position = first;

	const show = (index, instant = false) => {
		if (instant) list.classList.add('is-jumping');
		rows.forEach((row, i) => row.toggleAttribute('data-vm-active', i === index));
		list.style.setProperty('--vm-index', String(index));
		if (instant) {
			void list.offsetHeight; // apply the jump before re-enabling transitions
			list.classList.remove('is-jumping');
		}
	};

	show(position, true);

	let running = false;
	let timer = 0;

	const land = () => {
		if (position >= first + count) {
			position -= count;
			show(position, true);
		}
		check?.setAttribute('data-state', 'landed');
		timer = window.setTimeout(step, HOLD_MS);
	};

	function step() {
		timer = 0;
		if (!running) return;
		check?.setAttribute('data-state', 'moving');
		position += 1;
		show(position);
		timer = window.setTimeout(land, durationMs(list));
	}

	new IntersectionObserver(([entry]) => {
		running = entry.isIntersecting;
		if (running && !timer) timer = window.setTimeout(step, HOLD_MS);
	}).observe(section);
}

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
	document.querySelectorAll('[data-component="vertical-marquee"]').forEach(initMarquee);
}
