#!/usr/bin/env node
/**
 * Component scaffolder.
 *
 * Usage: npm run make:component -- <slug>
 *
 * Stamps out components/<slug>/{fields.php,<slug>.php,<slug>.css,<slug>.js}
 * from templates/scaffold/*.tpl. This is the standard way to add a
 * new component — see CLAUDE.md for the full checklist.
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.dirname(path.dirname(fileURLToPath(import.meta.url)));

const rawInput = process.argv[2];

if (!rawInput) {
	console.error('Usage: npm run make:component -- <slug>');
	console.error('Example: npm run make:component -- testimonial-slider');
	process.exit(1);
}

const slug = rawInput
	.trim()
	.toLowerCase()
	.replace(/[^a-z0-9]+/g, '-')
	.replace(/^-+|-+$/g, '');

if (!slug) {
	console.error(`"${rawInput}" doesn't produce a usable slug.`);
	process.exit(1);
}

const componentDir = path.join(root, 'components', slug);

if (fs.existsSync(componentDir)) {
	console.error(`components/${slug}/ already exists — aborting.`);
	process.exit(1);
}

const label = slug
	.split('-')
	.map((word) => word.charAt(0).toUpperCase() + word.slice(1))
	.join(' ');

const slugUnderscore = slug.replace(/-/g, '_');

const tokens = {
	__SLUG__: slug,
	__SLUG_UNDERSCORE__: slugUnderscore,
	__LABEL__: label,
};

function applyTokens(contents) {
	return Object.entries(tokens).reduce(
		(text, [token, value]) => text.split(token).join(value),
		contents
	);
}

const scaffoldDir = path.join(root, 'templates/scaffold');
const files = [
	{ template: 'fields.php.tpl', output: 'fields.php' },
	{ template: 'component.php.tpl', output: `${slug}.php` },
	{ template: 'component.css.tpl', output: `${slug}.css` },
	{ template: 'component.js.tpl', output: `${slug}.js` },
];

fs.mkdirSync(componentDir, { recursive: true });

for (const { template, output } of files) {
	const source = fs.readFileSync(path.join(scaffoldDir, template), 'utf8');
	fs.writeFileSync(path.join(componentDir, output), applyTokens(source));
}

console.log(`Created components/${slug}/`);
console.log('');
console.log('Next steps:');
console.log(`  1. Edit components/${slug}/fields.php — define the real ACF fields.`);
console.log(`  2. Build the markup in components/${slug}/${slug}.php.`);
console.log('  3. Run `npm run dev` and reload wp-admin once so ACF registers the layout.');
console.log(`  4. Remove '_draft' => true from fields.php when it's ready for the "Add Component" picker.`);
console.log('  5. Run `npm run build` before shipping.');
