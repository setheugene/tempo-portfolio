/**
 * Smooth-scroll for in-content anchor links inside a Text Block.
 * Only loads on pages that use this component.
 */

document.querySelectorAll('.tempo-text-block a[href^="#"]').forEach((link) => {
	link.addEventListener('click', (event) => {
		const target = document.querySelector(link.getAttribute('href'));
		if (!target) return;

		event.preventDefault();
		target.scrollIntoView({ behavior: 'smooth', block: 'start' });
	});
});
