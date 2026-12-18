// Build the static preview into ../dist and verify it.
// Minifies the theme's CSS/JS, renders the real theme templates through
// static/render.php, copies the theme's assets, writes robots.txt, then checks every
// local link, asset, anchor, CSS url(), duplicate ids and the single h1. Exits 1 on
// any problem. TL_NOINDEX=1 builds a preview search engines are asked to skip
// (noindex on every page, disallow-all robots.txt); by default it is indexable.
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

const NOINDEX = !!process.env.TL_NOINDEX;
execFileSync(process.execPath, [join(here, 'minify.mjs')], { stdio: 'inherit' });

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
writeFileSync(join(dist, 'robots.txt'), '# Demo website with fictional content.\nUser-agent: *\n' + (NOINDEX ? 'Disallow: /\n' : 'Allow: /\n'));
// Cache and security headers for Netlify / Cloudflare Pages style hosts. Asset URLs
// are not fingerprinted, so they get a day, not a year.
writeFileSync(
	join(dist, '_headers'),
	['/*', '  X-Content-Type-Options: nosniff', '  Referrer-Policy: strict-origin-when-cross-origin', '/assets/*', '  Cache-Control: public, max-age=86400, stale-while-revalidate=604800', '/assets/fonts/*', '  Cache-Control: public, max-age=31536000, immutable', ''].join('\n')
);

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
	// url() references in the inlined CSS: data: URIs stay untouched (their %23 ids
	// must not be rewritten), every file path must exist.
	for (const [, style] of html.matchAll(/<style id="tagalinis-css">([\s\S]*?)<\/style>/g)) {
		const plain = style.replace(/url\((["'])data:.*?\1\)/g, '');
		for (const m of plain.matchAll(/url\(["']?([^"')]+)["']?\)/g)) {
			const u = m[1];
			if (u.startsWith('data:') || u.startsWith('#')) continue;
			const local = u.startsWith(BASE) ? u.slice(BASE.length) : u.replace(/^\.\//, '');
			if (!existsSync(join(dist, local))) problems.push(`${file}: inline CSS url(${u}) is missing`);
		}
		if (/url\(\S*\/%23/.test(style)) problems.push(`${file}: a data: URI's url(%23...) was rewritten`);
	}
	// SVG <use href="#..."> and url(#...) references.
	for (const m of html.matchAll(/url\(#([^)]+)\)/g)) if (!seen.has(m[1])) problems.push(`${file}: missing url(#${m[1]})`);
	if (NOINDEX !== /<meta name="robots" content="noindex/.test(html)) problems.push(`${file}: noindex should be ${NOINDEX ? 'on' : 'off'}`);
	if (!/<meta name="description" content="[^"]{50,}/.test(html)) problems.push(`${file}: no meta description`);
	if (/<link rel="stylesheet"/.test(html)) problems.push(`${file}: render-blocking stylesheet (CSS should be inlined)`);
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
for (const e of [...manifest.styles, ...manifest.scripts]) {
	if (!existsSync(join(dist, 'assets', e.src))) problems.push(`manifest: missing ${e.src}`);
	const min = e.src.replace(/\.(css|js)$/, '.min.$1');
	if (!e.src.startsWith('vendor/') && !existsSync(join(dist, 'assets', min))) problems.push(`manifest: missing ${min}`);
}
for (const f of manifest.preload) if (!existsSync(join(dist, 'assets', f))) problems.push(`manifest: missing preload ${f}`);

const files = walk(dist);
console.log(`dist: ${files.length} files, ${(files.reduce((s, f) => s + statSync(f).size, 0) / 1024).toFixed(0)} KB`);
if (problems.length) {
	console.error(problems.length + ' problem(s):');
	problems.forEach((p) => console.error('  ✗ ' + p));
	process.exit(1);
}
console.log(`verified: links, assets, anchors, url() refs, duplicate ids, one h1, ${NOINDEX ? 'noindex' : 'indexable'}, meta description, inlined CSS, disclaimer`);
