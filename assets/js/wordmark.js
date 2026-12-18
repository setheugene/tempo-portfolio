/**
 * Folding nav wordmark (inc/navigation.php's tempo_render_nav_wordmark()).
 * Imported by assets/js/app.js.
 *
 * 1. Once fonts have loaded, measure each .tempo-wordmark-fold letter's
 *    natural width and store it as --w in em, so the CSS (navigation.css)
 *    can animate it to 0 and back. Using em keeps it right as the
 *    clamp()-based heading size changes across breakpoints.
 * 2. At the top of the page the full name shows. Once the visitor has
 *    scrolled past COLLAPSE_OFFSET, .is-collapsed folds it down to its
 *    initials; scrolling back to the top opens it again. Hover/focus
 *    re-expanding is pure CSS.
 *
 * This is a two-state threshold toggle, not scroll-linked motion: the
 * scroll position only decides which of two states applies, and the
 * fold itself is a normal CSS transition between them.
 *
 * Measuring happens on an off-screen clone, because the mobile panel's
 * copy of the wordmark is display: none at load and would measure 0.
 */

const COLLAPSE_OFFSET = 40; // px scrolled before the name folds to initials.

const wordmarks = document.querySelectorAll('[data-wordmark]');

function measure(wordmark) {
	const clone = wordmark.cloneNode(true);
	clone.removeAttribute('data-wordmark');
	clone.classList.remove('is-collapsed');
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
}

const isScrolled = () => window.scrollY > COLLAPSE_OFFSET;

function sync() {
	const collapsed = isScrolled();
	wordmarks.forEach((wordmark) => wordmark.classList.toggle('is-collapsed', collapsed));
}

if (wordmarks.length) {
	const fontsReady = document.fonts ? document.fonts.ready : Promise.resolve();

	fontsReady.then(() => {
		wordmarks.forEach(measure);

		// A reload partway down the page starts already collapsed, with no
		// fold animation: set the state before .is-ready turns the
		// transition on, and flush styles in between so the two class
		// changes can't land in the same style recalc.
		sync();
		wordmarks.forEach((wordmark) => {
			const fold = wordmark.querySelector('.tempo-wordmark-fold');
			if (fold) getComputedStyle(fold).getPropertyValue('--tempo-wordmark-fold');
			wordmark.classList.add('is-ready');
		});

		let ticking = false;
		window.addEventListener(
			'scroll',
			() => {
				if (ticking) return;
				ticking = true;
				window.requestAnimationFrame(() => {
					sync();
					ticking = false;
				});
			},
			{ passive: true }
		);
	});
}
