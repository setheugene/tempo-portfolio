import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.dirname(fileURLToPath(import.meta.url));

/**
 * Discover components/<slug>/<slug>.{css,js} by folder convention.
 * This is the same convention inc/components.php uses on the PHP
 * side, so the build and the WordPress loader can never drift apart —
 * a new component folder is picked up here automatically.
 */
function getComponentEntries() {
	const componentsDir = path.join(root, 'components');
	if (!fs.existsSync(componentsDir)) return [];

	const entries = [];
	for (const slug of fs.readdirSync(componentsDir)) {
		const dir = path.join(componentsDir, slug);
		if (!fs.statSync(dir).isDirectory()) continue;

		for (const ext of ['css', 'js']) {
			const file = path.join(dir, `${slug}.${ext}`);
			if (fs.existsSync(file)) entries.push(file);
		}
	}
	return entries;
}

/**
 * Writes dist/hot with the dev server URL while `vite` is running, and
 * removes it on exit. inc/vite.php checks for this file's existence to
 * decide whether to point enqueued assets at the dev server (with HMR)
 * or at the built, hashed files in dist/ via the manifest.
 */
function hotFilePlugin() {
	const hotFile = path.join(root, 'dist/hot');

	return {
		name: 'tempo-hot-file',
		configureServer(server) {
			const url = 'http://localhost:5173';
			fs.mkdirSync(path.dirname(hotFile), { recursive: true });
			fs.writeFileSync(hotFile, url);

			const cleanup = () => {
				try {
					fs.rmSync(hotFile);
				} catch {
					// already gone — nothing to do.
				}
				process.exit();
			};

			process.on('SIGINT', cleanup);
			process.on('SIGTERM', cleanup);
			server.httpServer?.once('close', cleanup);
		},
	};
}

export default defineConfig({
	plugins: [tailwindcss(), hotFilePlugin()],
	// Relative base: url()s inside built CSS (e.g. the self-hosted
	// Fontsource woff2 files) resolve relative to the CSS file in
	// dist/assets/, not to the site root. With the default '/', they'd
	// point at https://site.test/assets/... and 404, since the theme is
	// served from wp-content/themes/<theme>/dist/. PHP never relies on
	// base: inc/vite.php builds asset URLs from the manifest itself.
	base: './',
	build: {
		manifest: true,
		outDir: 'dist',
		emptyOutDir: true,
		rollupOptions: {
			input: [
				path.join(root, 'assets/js/app.js'),
				path.join(root, 'assets/css/app.css'),
				path.join(root, 'assets/css/admin-fields.css'),
				path.join(root, 'assets/js/admin/fields.js'),
				path.join(root, 'assets/css/admin-image-crop.css'),
				path.join(root, 'assets/js/admin/image-crop.js'),
				...getComponentEntries(),
			],
		},
	},
	server: {
		host: 'localhost',
		port: 5173,
		strictPort: true,
		cors: true,
		// Dev-mode asset url()s (fonts) must point at the Vite server,
		// not the WordPress origin the page is served from.
		origin: 'http://localhost:5173',
	},
});
