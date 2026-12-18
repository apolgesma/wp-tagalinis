// Screenshot each homepage section (element screenshots) at desktop and mobile.
// Usage: node tests/sections-shots.mjs [url] [tag] [--reduce] [--nojs]
import { chromium } from 'playwright';
import { mkdirSync } from 'node:fs';

const args = process.argv.slice(2);
const flags = new Set(args.filter((a) => a.startsWith('--')));
const pos = args.filter((a) => !a.startsWith('--'));
const url = pos[0] || 'http://tagalinis.test/';
const tag = pos[1] || 'wp';
const out = new URL('../shots/sections/', import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, '$1');
mkdirSync(out, { recursive: true });
const ids = ['quote', 'services', 'results', 'why', 'about', 'reviews', 'pricing', 'faq', 'book', 'footer'];

const browser = await chromium.launch();
for (const s of [{ name: 'desktop', w: 1440, h: 900 }, { name: 'mobile', w: 390, h: 844 }]) {
	const mobile = s.w < 768;
	const ctx = await browser.newContext({
		viewport: { width: s.w, height: s.h }, deviceScaleFactor: mobile ? 2 : 1, isMobile: mobile, hasTouch: mobile,
		reducedMotion: flags.has('--reduce') ? 'reduce' : 'no-preference', javaScriptEnabled: !flags.has('--nojs'),
	});
	const page = await ctx.newPage();
	const errors = [];
	page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
	page.on('pageerror', (e) => errors.push(e.message));
	await page.goto(url, { waitUntil: 'networkidle' });
	await page.mouse.move(3, 3); await page.waitForFunction(() => !document.documentElement.classList.contains('tl-on') || document.querySelector('.tl-live'), null, { timeout: 10000 }); // the story loads on the first interaction
	await page.waitForTimeout(1200);
	// Reveal everything so element shots are not caught mid-reveal.
	await page.evaluate(() => document.querySelectorAll('.tl-rv').forEach((el) => el.classList.add('is-in')));
	// Hide fixed chrome so it does not land on top of element shots.
	await page.addStyleTag({ content: '.tl-header,.tl-sticky{visibility:hidden!important}' });
	for (const id of ids) {
		const el = page.locator('#' + id);
		await el.scrollIntoViewIfNeeded();
		await page.waitForTimeout(500);
		await el.screenshot({ path: `${out}${tag}-${s.name}-${id}.png`, animations: 'disabled' });
	}
	const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
	console.log(s.name, 'overflow', overflow, 'errors', errors);
	await ctx.close();
}
await browser.close();
