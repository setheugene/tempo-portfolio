/**
 * Subtle scroll-linked parallax on the Hero background image. Only
 * loads on pages that use a Hero component (see inc/components.php).
 * Skipped entirely for prefers-reduced-motion.
 */

const heroes = document.querySelectorAll('[data-component="hero"]');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (heroes.length && !prefersReducedMotion) {
	heroes.forEach((hero) => {
		const bg = hero.querySelector('[data-hero-bg]');
		if (!bg) return;

		const onScroll = () => {
			const offset = hero.getBoundingClientRect().top * 0.15;
			bg.style.transform = `translateY(${offset}px)`;
		};

		window.addEventListener('scroll', onScroll, { passive: true });
	});
}
