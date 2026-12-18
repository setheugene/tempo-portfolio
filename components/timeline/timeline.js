/**
 * Timeline: pin the whole section full-screen and step through the
 * entries as the page scrolls.
 *
 * Progressive enhancement only. Without JS (and below md, or when the
 * longest entry doesn't fit the card) every entry stays stacked in the
 * card. When pinned, the section gets .is-pinned: its stage (topo
 * lines, intro, card) sticks below the nav at full screen height
 * (timeline.css), and a spacer after the stage adds scroll distance
 * (STEP of the viewport per entry). Scroll progress across that
 * distance fills the line (--tl-progress, 0–1); each dot turns blue
 * once the fill reaches it, and the entry shown is the last dot
 * reached. Entries before it are marked data-before, so CSS can park
 * them off the card's left edge and those after it off the right; the
 * change between them is a CSS transition (timeline.css).
 *
 * The dots are buttons: clicking one scrolls to the point where its
 * entry is shown. Hidden entries are inert, so keyboard and screen
 * reader users only reach the one on screen.
 */

// Scroll distance per entry, as a share of the viewport height.
const STEP = 0.6;
// Extra pinned scroll after the last entry, in steps, so it doesn't
// unpin the moment it appears.
const END_HOLD = 0.5;

// From tablet (Tailwind's md, 768px) up.
const mdUp = window.matchMedia('(min-width: 48rem)');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function initTimeline(section) {
	const stage = section.querySelector('[data-tl-stage]');
	const card = section.querySelector('[data-tl-card]');
	const slidesBox = section.querySelector('[data-tl-slides]');
	const slides = Array.from(section.querySelectorAll('[data-tl-slide]'));
	const dots = Array.from(section.querySelectorAll('[data-tl-dot]'));
	const count = slides.length;
	if (!stage || !card || !slidesBox || count < 2 || dots.length !== count) return;

	// A spacer after the stage, not padding: a sticky element can't move
	// into its container's padding, so padding would add no pinned
	// distance.
	const spacer = document.createElement('div');
	spacer.setAttribute('aria-hidden', 'true');

	let pinned = false;
	let range = 0;
	let active = -1;
	let reached = -1;
	let frame = 0;

	const stickyTop = () => parseFloat(getComputedStyle(stage).top) || 0;

	const show = (index) => {
		if (index === active) return;
		active = index;
		slides.forEach((slide, i) => {
			const on = i === index;
			slide.toggleAttribute('data-active', on);
			slide.toggleAttribute('data-before', i < index);
			slide.inert = !on;
		});
		dots.forEach((dot, i) => {
			if (i === index) dot.setAttribute('aria-current', 'step');
			else dot.removeAttribute('aria-current');
		});
	};

	const markReached = (index) => {
		if (index === reached) return;
		reached = index;
		dots.forEach((dot, i) => dot.toggleAttribute('data-reached', i <= index));
	};

	const update = () => {
		frame = 0;
		if (!pinned) return;
		const scrolled = stickyTop() - section.getBoundingClientRect().top;
		const progress = Math.min(1, Math.max(0, scrolled / range));
		card.style.setProperty('--tl-progress', progress.toFixed(4));
		// Small epsilon so a dot counts as reached when the fill lands on it.
		const index = Math.min(count - 1, Math.floor(progress * (count - 1) + 0.001));
		markReached(index);
		show(index);
	};

	const requestUpdate = () => {
		if (!frame) frame = requestAnimationFrame(update);
	};

	const unpin = () => {
		pinned = false;
		section.classList.remove('is-pinned');
		section.removeAttribute('data-tl-animate');
		spacer.remove();
		card.style.removeProperty('--tl-progress');
		slides.forEach((slide) => {
			slide.removeAttribute('data-active');
			slide.removeAttribute('data-before');
			slide.inert = false;
		});
		dots.forEach((dot) => {
			dot.removeAttribute('aria-current');
			dot.removeAttribute('data-reached');
		});
		active = -1;
		reached = -1;
	};

	// Pin only from md, and only if the longest entry (they all share
	// one grid cell once pinned) fits the space the card is given.
	const layout = () => {
		if (!mdUp.matches) {
			if (pinned) unpin();
			return;
		}
		section.classList.add('is-pinned');
		if (slidesBox.scrollHeight > slidesBox.clientHeight + 1) {
			unpin();
			return;
		}
		pinned = true;
		const step = window.innerHeight * STEP;
		range = step * (count - 1);
		spacer.style.height = `${Math.round(step * (count - 1 + END_HOLD))}px`;
		if (!spacer.isConnected) section.append(spacer);
		update();
		// Turn the swoosh on only after the pinned layout has painted
		// once, so entries don't all slide into their parked spots.
		if (!section.hasAttribute('data-tl-animate')) {
			requestAnimationFrame(() =>
				requestAnimationFrame(() => {
					if (pinned) section.setAttribute('data-tl-animate', '');
				})
			);
		}
	};

	dots.forEach((dot, i) => {
		dot.addEventListener('click', () => {
			if (!pinned) return;
			const start = window.scrollY + section.getBoundingClientRect().top - stickyTop();
			// +1px so rounding never lands just short of the dot.
			window.scrollTo({
				top: start + (range * i) / (count - 1) + 1,
				behavior: reduceMotion.matches ? 'auto' : 'smooth',
			});
		});
	});

	let layoutFrame = 0;
	const requestLayout = () => {
		if (!layoutFrame) {
			layoutFrame = requestAnimationFrame(() => {
				layoutFrame = 0;
				layout();
			});
		}
	};

	window.addEventListener('scroll', requestUpdate, { passive: true });
	window.addEventListener('resize', requestLayout);
	mdUp.addEventListener('change', requestLayout);
	// Logos and fonts loading can change how tall the entries are.
	window.addEventListener('load', requestLayout);
	layout();
}

document.querySelectorAll('[data-component="timeline"]').forEach(initTimeline);
