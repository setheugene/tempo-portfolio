/**
 * Fade-up reveal for content — opt in per-element with the .fade-in
 * class (headings, paragraphs, a card's text — never a component's
 * own background/root element or an <img>, see CLAUDE.md's "Motion"
 * section for the placement convention). Imported by assets/js/app.js
 * — loaded on every page.
 *
 * This script only ever REVEALS .fade-in content, never hides it —
 * hiding is handled entirely by CSS (assets/css/motion.css), gated on
 * the "js-fade-ready" class a synchronous inline script (inc/enqueue.php's
 * wp_head hook) adds to <html> before <body> ever paints. That split is
 * what avoids a flash: if this deferred, Vite-bundled script were
 * responsible for hiding content too, there'd be a gap between first
 * paint (visible, the CSS default) and this script running (hidden) —
 * a visible fade-out flash for exactly the content that's supposed to
 * fade in. By the time this runs, already-hidden is a given; the only
 * job left is deciding when each element should become visible.
 *
 * If "js-fade-ready" isn't present (prefers-reduced-motion, or the
 * inline script didn't run for some other reason), .fade-in was never
 * hidden in the first place, so there's nothing to do here.
 *
 * This is a one-time reveal per element (observed, then unobserved on
 * first intersection), not a continuously scroll-linked effect — see
 * CLAUDE.md's "Motion" section.
 *
 * Reload-mid-page handling: content already scrolled fully past (its
 * bottom edge above the current viewport) is revealed instantly, with
 * its transition suppressed for that one change — so a reload halfway
 * down the page doesn't show a pointless fade for content the visitor
 * has already scrolled past, and scrolling back up to it later won't
 * replay a fade either. Everything else (on screen now, or still
 * below) reveals through the normal transition, whether that ends up
 * happening a moment after load or later as the visitor scrolls to it.
 *
 * Data attribute contract:
 *  - [data-animate="visible"]  set once an element should be shown —
 *                               instantly (already scrolled past) or
 *                               via the CSS transition (revealed on
 *                               intersection)
 */

const REVEAL_ROOT_MARGIN = '0px 0px -10% 0px';
const REVEAL_THRESHOLD = 0.1;

function hasScrolledPast(el) {
	return el.getBoundingClientRect().bottom < 0;
}

// Reveal with no visible transition — used only for content already
// scrolled past on load, which should never animate.
function revealInstantly(el) {
	el.style.transitionDuration = '0s';
	el.dataset.animate = 'visible';
	void el.offsetHeight; // force layout so the 0s duration is committed before...
	el.style.transitionDuration = ''; // ...it's released back to the normal CSS transition for any future change.
}

if (document.documentElement.classList.contains('js-fade-ready')) {
	const observer = new IntersectionObserver(
		(entries, obs) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) return;
				entry.target.dataset.animate = 'visible';
				obs.unobserve(entry.target);
			});
		},
		{ rootMargin: REVEAL_ROOT_MARGIN, threshold: REVEAL_THRESHOLD }
	);

	document.querySelectorAll('.fade-in').forEach((el) => {
		if (hasScrolledPast(el)) {
			revealInstantly(el);
			return;
		}
		observer.observe(el);
	});
}
