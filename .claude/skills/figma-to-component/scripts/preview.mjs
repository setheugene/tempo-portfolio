#!/usr/bin/env node
/**
 * Screenshot a component outside WordPress, against the built CSS.
 *
 *   node .claude/skills/figma-to-component/scripts/preview.mjs <slug> <fixture.json> \
 *     [--out <dir>] [--widths 1280,390] [--height 900] [--scroll 0,900] [--probe <selector>]
 *
 * Renders components/<slug>/<slug>.php via render.php (fixture format
 * documented there), serves it plus the theme's files from a local
 * HTTP server (CSS masks/backgrounds don't load over file://), then
 * for each width saves:
 *   <out>/<slug>-<width>-full.png      full page
 *   <out>/<slug>-<width>-y<scroll>.png viewport at each --scroll offset
 * and, with --probe, logs that element's rect + computed position at
 * each scroll offset (e.g. to check a sticky element's top).
 *
 * Needs `npm run build` first (render.php reads dist/.vite/manifest.json)
 * and Node 18+ (see .nvmrc).
 */

import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import http from 'node:http';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright';

const here = path.dirname(fileURLToPath(import.meta.url));
const themeRoot = path.resolve(here, '../../../..');

const [slug, fixture, ...rest] = process.argv.slice(2);
if (!slug || !fixture) {
	console.error('Usage: preview.mjs <slug> <fixture.json> [--out dir] [--widths 1280,390] [--height 900] [--scroll 0,900] [--probe selector]');
	process.exit(1);
}

const opts = { out: path.join(os.tmpdir(), 'tempo-preview'), widths: '1280,390', height: '900', scroll: '', probe: '' };
for (let i = 0; i < rest.length; i += 2) {
	const key = rest[i].replace(/^--/, '');
	if (!(key in opts)) {
		console.error(`Unknown option --${key}`);
		process.exit(1);
	}
	opts[key] = rest[i + 1] ?? '';
}
const widths = opts.widths.split(',').filter(Boolean).map(Number);
const scrolls = opts.scroll.split(',').filter(Boolean).map(Number);
fs.mkdirSync(opts.out, { recursive: true });

const html = execFileSync('php', [path.join(here, 'render.php'), slug, path.resolve(fixture)], { encoding: 'utf8' });

const types = { '.css': 'text/css', '.js': 'text/javascript', '.svg': 'image/svg+xml', '.png': 'image/png', '.jpg': 'image/jpeg', '.webp': 'image/webp', '.woff2': 'font/woff2' };
const server = http.createServer((req, res) => {
	const urlPath = decodeURIComponent(new URL(req.url, 'http://x').pathname);
	if (urlPath === '/') {
		res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
		return res.end(html);
	}
	const file = path.join(themeRoot, path.normalize(urlPath));
	if (!file.startsWith(themeRoot) || !fs.existsSync(file) || !fs.statSync(file).isFile()) {
		res.writeHead(404);
		return res.end();
	}
	res.writeHead(200, { 'Content-Type': types[path.extname(file)] ?? 'application/octet-stream' });
	fs.createReadStream(file).pipe(res);
});
await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
const url = `http://127.0.0.1:${server.address().port}/`;

const browser = await chromium.launch();
try {
	for (const width of widths) {
		const page = await browser.newPage({ viewport: { width, height: Number(opts.height) } });
		page.on('pageerror', (err) => console.error(`[page error] ${err.message}`));
		await page.goto(url, { waitUntil: 'networkidle' });

		const full = path.join(opts.out, `${slug}-${width}-full.png`);
		await page.screenshot({ path: full, fullPage: true });
		console.log(full);

		for (const y of scrolls) {
			await page.evaluate((top) => window.scrollTo(0, top), y);
			await page.waitForTimeout(200);
			const shot = path.join(opts.out, `${slug}-${width}-y${y}.png`);
			await page.screenshot({ path: shot });
			let probe = '';
			if (opts.probe) {
				probe = await page.evaluate((selector) => {
					const el = document.querySelector(selector);
					if (!el) return `  probe: no element matches ${selector}`;
					const r = el.getBoundingClientRect();
					return `  probe ${selector}: top=${Math.round(r.top)} bottom=${Math.round(r.bottom)} position=${getComputedStyle(el).position}`;
				}, opts.probe);
			}
			console.log(shot + (probe ? `\n${probe}` : ''));
		}
		await page.close();
	}
} finally {
	await browser.close();
	server.close();
}
