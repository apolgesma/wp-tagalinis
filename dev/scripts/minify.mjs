// Minify the theme's own CSS and JS next to their sources (x.css → x.min.css,
// x.js → x.min.js). The theme serves the .min files unless SCRIPT_DEBUG is on.
// Vendor files are already minified and are skipped.
// Usage: node scripts/minify.mjs [--check]  (--check exits 1 if a .min file is stale)
import { readFileSync, writeFileSync, existsSync } from 'node:fs';
import { join, dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { transform } from 'esbuild';

const here = dirname(fileURLToPath(import.meta.url));
const assets = resolve(here, '../../wp-content/themes/tagalinis/assets');
const manifest = JSON.parse(readFileSync(join(assets, 'manifest.json'), 'utf8'));
const check = process.argv.includes('--check');

const entries = [...manifest.styles, ...manifest.scripts].filter((e) => !e.src.startsWith('vendor/'));
let stale = 0;
for (const { src } of entries) {
	const loader = src.endsWith('.css') ? 'css' : 'js';
	const out = src.replace(/\.(css|js)$/, '.min.$1');
	const code = readFileSync(join(assets, src), 'utf8');
	const result = await transform(code, { loader, minify: true, legalComments: 'none', charset: 'utf8' });
	const target = join(assets, out);
	const current = existsSync(target) ? readFileSync(target, 'utf8') : null;
	if (current === result.code) continue;
	if (check) {
		console.error(`stale: ${out}`);
		stale++;
		continue;
	}
	writeFileSync(target, result.code);
	console.log(`${out}  ${(code.length / 1024).toFixed(1)} → ${(result.code.length / 1024).toFixed(1)} KB`);
}
if (stale) process.exit(1);
