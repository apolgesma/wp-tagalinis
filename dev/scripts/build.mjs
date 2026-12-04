// Build the static preview into ../dist and verify it.
// Renders the real theme templates through static/render.php, copies the theme's
// assets, writes robots.txt (disallow all: demo site), then checks every local link,
// asset, anchor, CSS url(), duplicate ids and the single h1. Exits 1 on any problem.
import { execFileSync } from 'node:child_process';
import { rmSync, mkdirSync, writeFileSync, readFileSync, existsSync, cpSync, readdirSync, statSync } from 'node:fs';
import { join, dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const root = resolve(here, '../..');
const theme = join(root, 'wp-content/themes/tagalinis');
const dist = join(root, 'dist');
const renderer = join(here, '../static/render.php');
const BASE = process.env.TL_BASE || '/';

rmSync(dist, { recursive: true, force: true });
mkdirSync(dist, { recursive: true });

const pages = { 'index.html': 'front', '404.html': '404' };
for (const [file, arg] of Object.entries(pages)) {
	const html = execFileSync('php', [renderer, arg], { encoding: 'utf8', maxBuffer: 64 * 1024 * 1024 });
	if (/(Warning|Notice|Deprecated|Fatal error)[: ]/.test(html)) {
		console.error(`PHP problem while rendering ${file}`);
		console.error(html.match(/.*(Warning|Notice|Deprecated|Fatal error).*/)[0]);
		process.exit(1);
	}
	writeFileSync(join(dist, file), html);
}
cpSync(join(theme, 'assets'), join(dist, 'assets'), { recursive: true });
writeFileSync(join(dist, 'robots.txt'), '# Demo website with fictional content.\nUser-agent: *\nDisallow: /\n');

/* ---------- Verify ---------- */
const problems = [];
const idsOf = (html) => [...html.matchAll(/\sid="([^"]+)"/g)].map((m) => m[1]);
const indexIds = new Set(idsOf(readFileSync(join(dist, 'index.html'), 'utf8')));

for (const file of Object.keys(pages)) {
	const html = readFileSync(join(dist, file), 'utf8');
	const ids = idsOf(html);
	const seen = new Set();
	ids.forEach((id) => {
		if (seen.has(id)) problems.push(`${file}: duplicate id "${id}"`);
		seen.add(id);
	});
	const h1 = (html.match(/<h1[\s>]/g) || []).length;
	if (h1 !== 1) problems.push(`${file}: ${h1} h1 elements`);
	const refs = [...html.matchAll(/\s(?:href|src)="([^"]*)"/g)].map((m) => m[1].replace(/&amp;/g, '&'));
	for (const ref of refs) {
		if (/^(https?:|mailto:|tel:|data:)/.test(ref)) continue;
		if (ref === '#') {
			problems.push(`${file}: empty # link`);
			continue;
		}
		const [path, hash] = ref.split('#');
		let local = path.startsWith(BASE) ? path.slice(BASE.length) : path.replace(/^\.\//, '');
		const target = path === '' ? file : local === '' ? 'index.html' : local;
		if (!existsSync(join(dist, target))) problems.push(`${file}: missing file ${ref}`);
		if (hash !== undefined) {
			const pool = target === file ? seen : target === 'index.html' ? indexIds : null;
			if (pool && !pool.has(hash)) problems.push(`${file}: missing anchor ${ref}`);
		}
	}
	// SVG <use href="#..."> and url(#...) references.
	for (const m of html.matchAll(/url\(#([^)]+)\)/g)) if (!seen.has(m[1])) problems.push(`${file}: missing url(#${m[1]})`);
	if (!/<meta name="robots" content="noindex/.test(html)) problems.push(`${file}: no noindex`);
	if (!/fictional/i.test(html)) problems.push(`${file}: no fictional-content disclaimer`);
}

// CSS url() references.
const walk = (d) => readdirSync(d).flatMap((f) => (statSync(join(d, f)).isDirectory() ? walk(join(d, f)) : [join(d, f)]));
for (const css of walk(join(dist, 'assets')).filter((f) => f.endsWith('.css'))) {
	// Drop inline data: URIs first (they can contain url(#id) of their own).
	const src = readFileSync(css, 'utf8').replace(/url\((["'])data:.*?\1\)/g, '');
	for (const m of src.matchAll(/url\(["']?([^"')]+)["']?\)/g)) {
		const u = m[1];
		if (u.startsWith('data:') || u.startsWith('#')) continue;
		if (!existsSync(resolve(dirname(css), u))) problems.push(`${css}: missing ${u}`);
	}
}
// Every manifest file exists.
const manifest = JSON.parse(readFileSync(join(theme, 'assets/manifest.json'), 'utf8'));
for (const e of [...manifest.styles, ...manifest.scripts]) if (!existsSync(join(dist, 'assets', e.src))) problems.push(`manifest: missing ${e.src}`);
for (const f of manifest.preload) if (!existsSync(join(dist, 'assets', f))) problems.push(`manifest: missing preload ${f}`);

const files = walk(dist);
console.log(`dist: ${files.length} files, ${(files.reduce((s, f) => s + statSync(f).size, 0) / 1024).toFixed(0)} KB`);
if (problems.length) {
	console.error(problems.length + ' problem(s):');
	problems.forEach((p) => console.error('  ✗ ' + p));
	process.exit(1);
}
console.log('verified: links, assets, anchors, url() refs, duplicate ids, one h1, noindex, disclaimer');
