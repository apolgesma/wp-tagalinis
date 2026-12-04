// Inner pages (search, 404) and a width sweep of the homepage: overflow, console errors,
// header layout, and the menu linking back to homepage sections.
import { chromium } from 'playwright';
import { mkdirSync } from 'node:fs';

const base = process.argv[2] || 'http://tagalinis.test/';
const out = new URL('../shots/pages/', import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, '$1');
mkdirSync(out, { recursive: true });
let pass = 0, fail = 0;
const check = (n, ok, d) => (ok ? pass++ : (fail++, console.log('  ✗ ' + n + (d !== undefined ? ' — ' + JSON.stringify(d) : ''))));
const browser = await chromium.launch();

async function visit(path, w, h, shot) {
	const mobile = w < 768;
	const ctx = await browser.newContext({ viewport: { width: w, height: h }, isMobile: mobile, hasTouch: mobile });
	const page = await ctx.newPage();
	const errors = [];
	page.on('console', (m) => m.type() === 'error' && !/404 \(Not Found\)/.test(m.text()) && errors.push(m.text()));
	page.on('pageerror', (e) => errors.push(e.message));
	const res = await page.goto(base + path, { waitUntil: 'networkidle' });
	await page.waitForTimeout(600);
	const L = (n) => `[${path || '/'} @${w}] ${n}`;
	check(L('no overflow'), (await page.evaluate(() => document.documentElement.scrollWidth - innerWidth)) <= 0);
	check(L('no console errors'), errors.length === 0, errors);
	check(L('one h1'), (await page.locator('h1').count()) === 1);
	// Header items do not overlap each other.
	const boxes = await page.$$eval('.tl-header__inner > *', (els) => els.filter((e) => e.offsetParent).map((e) => { const r = e.getBoundingClientRect(); return [e.className, r.left, r.right]; }));
	let overlap = boxes.some((b, i) => i && b[1] < boxes[i - 1][2] - 1 && !/sample/.test(b[0] + boxes[i - 1][0]));
	check(L('header items do not overlap'), !overlap, boxes);
	if (shot) await page.screenshot({ path: `${out}${shot}.png`, fullPage: true });
	await ctx.close();
	return res.status();
}

for (const w of [320, 768, 1024, 1280]) await visit('', w, 900);
const s404 = await visit('no-such-page/', 1440, 900, '404-desktop');
await visit('no-such-page/', 390, 844, '404-mobile');
check('404 status', s404 === 404, s404);
if (!base.includes('127.0.0.1')) {
	await visit('?s=oven', 1440, 900, 'search-desktop');
	await visit('?s=zzzz', 390, 844, 'search-mobile');
}
// Menu on an inner page links to homepage sections.
const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
const page = await ctx.newPage();
await page.goto(base + 'no-such-page/', { waitUntil: 'networkidle' });
await page.click('[data-tl-menu-btn]');
await Promise.all([page.waitForNavigation(), page.click('.tl-menu__link[href*="#pricing"]')]);
check('inner-page menu goes to homepage section', /#pricing$/.test(page.url()) && (await page.locator('#pricing').count()) === 1, page.url());
await browser.close();
console.log(`${pass} passed, ${fail} failed`);
process.exit(fail ? 1 : 0);
