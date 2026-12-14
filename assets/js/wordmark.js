/**
 * Folding nav wordmark (inc/navigation.php's tempo_render_nav_wordmark()).
 * Imported by assets/js/app.js.
 *
 * 1. Once fonts have loaded, measure each .tempo-wordmark-fold letter's
 *    natural width and store it as --w in em, so the CSS (navigation.css)
 *    can animate it to 0 and back. Using em keeps it right as the
 *    clamp()-based heading size changes across breakpoints.
 * 2. Shortly after the page has loaded, add .is-collapsed so the name
 *    folds down to its initials. Hover/focus re-expanding is pure CSS.
 *
 * Measuring happens on an off-screen clone, because the mobile panel's
 * copy of the wordmark is display: none at load and would measure 0.
 */

const COLLAPSE_DELAY = 900; // ms after window load, so the full name is seen first.

const wordmarks = document.querySelectorAll('[data-wordmark]');

function measure(wordmark) {
	const clone = wordmark.cloneNode(true);
	clone.removeAttribute('data-wordmark');
	Object.assign(clone.style, {
		position: 'absolute',
		top: '0',
		left: '-9999px',
		visibility: 'hidden',
	});
	document.body.appendChild(clone);

	const fontSize = parseFloat(getComputedStyle(clone).fontSize) || 16;
	const cloneFolds = clone.querySelectorAll('.tempo-wordmark-fold');
	const widths = Array.from(cloneFolds, (fold) => {
		// Measured as an inline-block with preserved whitespace, exactly
		// how the CSS lays it out once .is-ready is added.
		fold.style.display = 'inline-block';
		fold.style.whiteSpace = 'pre';
		return fold.getBoundingClientRect().width / fontSize;
	});
	clone.remove();

	wordmark.querySelectorAll('.tempo-wordmark-fold').forEach((fold, index) => {
		fold.style.setProperty('--w', `${widths[index].toFixed(4)}em`);
	});
	wordmark.classList.add('is-ready');
}

if (wordmarks.length) {
	const fontsReady = document.fonts ? document.fonts.ready : Promise.resolve();
	const pageLoaded = new Promise((resolve) => {
		if (document.readyState === 'complete') resolve();
		else window.addEventListener('load', resolve, { once: true });
	});

	fontsReady.then(() => {
		wordmarks.forEach(measure);

		pageLoaded.then(() => {
			window.setTimeout(() => {
				wordmarks.forEach((wordmark) => wordmark.classList.add('is-collapsed'));
			}, COLLAPSE_DELAY);
		});
	});
}
