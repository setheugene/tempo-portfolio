/**
 * Site navigation: desktop click-to-open dropdown/mega panels
 * (bottom accent row) and the mobile slide-out panel with nested
 * accordions. Imported by assets/js/app.js — loaded on every page,
 * since the header renders everywhere.
 *
 * Data attribute contract:
 *  - [data-nav-trigger]           desktop top-level trigger <button>, aria-controls -> [data-nav-panel]
 *  - [data-nav-panel]             the dropdown/mega <div>, data-panel-type="simple" | "mega"
 *  - [data-mega-select]           level-2 <button> inside a mega panel; value = target level-2 item ID
 *  - [data-mega-group]            middle-column <div> inside a mega panel; value = its level-2 item ID
 *  - [data-mobile-nav-toggle]     compact mobile hamburger button
 *  - [data-mobile-nav-panel]      mobile slide-out panel, data-state="open" | "closed"
 *  - [data-mobile-nav-close]      explicit close (X) button inside the mobile panel
 *  - [data-mobile-nav-icon-open]  hamburger glyph, hidden while panel is open
 *  - [data-mobile-nav-icon-close] close (X) glyph, hidden while panel is closed
 *  - [data-nav-accordion-trigger] mobile accordion trigger, aria-controls -> [data-nav-accordion-panel]
 *  - [data-nav-accordion-panel]   mobile accordion's collapsible child <ul>
 */

// --- Desktop dropdown/mega panels ---------------------------------------

const triggers = document.querySelectorAll('[data-nav-trigger]');

function closeAllPanels(exceptTrigger = null) {
	triggers.forEach((trigger) => {
		if (trigger === exceptTrigger) return;
		const panel = document.getElementById(trigger.getAttribute('aria-controls'));
		if (!panel) return;
		panel.hidden = true;
		trigger.setAttribute('aria-expanded', 'false');
	});
}

triggers.forEach((trigger) => {
	const panel = document.getElementById(trigger.getAttribute('aria-controls'));
	if (!panel) return;

	trigger.addEventListener('click', () => {
		const isOpen = trigger.getAttribute('aria-expanded') === 'true';
		closeAllPanels(trigger);
		panel.hidden = isOpen;
		trigger.setAttribute('aria-expanded', String(!isOpen));
	});
});

document.addEventListener('click', (event) => {
	if (!event.target.closest('[data-nav-trigger], [data-nav-panel]')) {
		closeAllPanels();
	}
});

document.addEventListener('keydown', (event) => {
	if (event.key !== 'Escape') return;
	const openTrigger = document.querySelector('[data-nav-trigger][aria-expanded="true"]');
	if (!openTrigger) return;
	closeAllPanels();
	openTrigger.focus();
});

// Mega panel: selecting a level-2 item updates the middle column +
// aria-current without navigating. Real <button>s (not <a href="#">),
// so there's no default navigation action to prevent in the first place.
document.querySelectorAll('[data-mega-select]').forEach((button) => {
	button.addEventListener('click', () => {
		const panel = button.closest('[data-nav-panel]');
		if (!panel) return;

		const targetId = button.getAttribute('data-mega-select');

		panel.querySelectorAll('[data-mega-select]').forEach((btn) => {
			btn.setAttribute('aria-current', String(btn.getAttribute('data-mega-select') === targetId));
		});

		panel.querySelectorAll('[data-mega-group]').forEach((group) => {
			group.hidden = group.getAttribute('data-mega-group') !== targetId;
		});
	});
});

// --- Mobile slide-out panel ----------------------------------------------

const mobileToggle = document.querySelector('[data-mobile-nav-toggle]');
const mobilePanel = document.querySelector('[data-mobile-nav-panel]');
const mobileClose = document.querySelector('[data-mobile-nav-close]');
const mobileIconOpen = document.querySelector('[data-mobile-nav-icon-open]');
const mobileIconClose = document.querySelector('[data-mobile-nav-icon-close]');

function setMobileNavOpen(isOpen) {
	if (!mobileToggle || !mobilePanel) return;
	mobilePanel.setAttribute('data-state', isOpen ? 'open' : 'closed');
	mobileToggle.setAttribute('aria-expanded', String(isOpen));
	mobileIconOpen?.classList.toggle('hidden', isOpen);
	mobileIconClose?.classList.toggle('hidden', !isOpen);
	document.body.classList.toggle('overflow-hidden', isOpen);
}

mobileToggle?.addEventListener('click', () => {
	setMobileNavOpen(mobileToggle.getAttribute('aria-expanded') !== 'true');
});

mobileClose?.addEventListener('click', () => {
	setMobileNavOpen(false);
	mobileToggle?.focus();
});

document.addEventListener('keydown', (event) => {
	if (event.key === 'Escape' && mobilePanel?.getAttribute('data-state') === 'open') {
		setMobileNavOpen(false);
		mobileToggle?.focus();
	}
});

// --- Mobile accordions (nested to level 3) --------------------------------

document.querySelectorAll('[data-nav-accordion-trigger]').forEach((trigger) => {
	const panel = document.getElementById(trigger.getAttribute('aria-controls'));
	if (!panel) return;

	trigger.addEventListener('click', () => {
		const isOpen = trigger.getAttribute('aria-expanded') === 'true';
		panel.hidden = isOpen;
		trigger.setAttribute('aria-expanded', String(!isOpen));
	});
});
