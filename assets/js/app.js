/**
 * Global site JS. Loaded on every page. Keep this focused on
 * site-wide chrome (nav toggle, etc.) — component-specific behavior
 * belongs in that component's own <slug>.js file so it only loads on
 * pages that use it.
 */

const navToggle = document.querySelector('[data-nav-toggle]');
const nav = document.querySelector('[data-nav]');

if (navToggle && nav) {
	navToggle.addEventListener('click', () => {
		const isOpen = nav.getAttribute('data-state') === 'open';
		nav.setAttribute('data-state', isOpen ? 'closed' : 'open');
		navToggle.setAttribute('aria-expanded', String(!isOpen));
	});
}
