// Screenshot every story state at a given viewport.
// Usage: node tests/shots.mjs [url] [name=WxH ...]
import { chromium } from 'playwright';
import { mkdirSync } from 'node:fs';

const url = process.argv[2] || 'http://tagalinis.test/';
const sizes = (process.argv.slice(3).length ? process.argv.slice(3) : ['desktop=1440x900', 'mobile=390x844']).map((s) => {
	const [name, wh] = s.split('=');
	const [w, h] = wh.split('x').map(Number);
	return { name, w, h };
});
const out = new URL('../shots/', import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, '$1');
mkdirSync(out, { recursive: true });

const browser = await chromium.launch();
for (const s of sizes) {
	const mobile = s.w < 768;
	const ctx = await browser.newContext({ viewport: { width: s.w, height: s.h }, deviceScaleFactor: mobile ? 2 : 1, isMobile: mobile, hasTouch: mobile });
	const page = await ctx.newPage();
	const errors = [];
	page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
	page.on('pageerror', (e) => errors.push(e.message));
	await page.goto(url, { waitUntil: 'networkidle' });
	await page.mouse.move(3, 3); await page.waitForFunction(() => !document.documentElement.classList.contains('tl-on') || document.querySelector('.tl-live'), null, { timeout: 10000 }); // the story loads on the first interaction
	await page.waitForTimeout(1800);
	const st = await page.evaluate(() => {
		const t = window.ScrollTrigger && ScrollTrigger.getAll()[0];
		return t ? { start: t.start, end: t.end } : null;
	});
	const n = await page.evaluate(() => document.querySelectorAll('.tl-step').length - 1);
	for (let i = 0; i <= n; i++) {
		if (st) {
			await page.evaluate((y) => window.scrollTo(0, y), st.start + ((st.end - st.start) * i) / n);
		}
		await page.waitForTimeout(1400);
		await page.screenshot({ path: `${out}${s.name}-${i}.png` });
	}
	console.log(s.name, 'errors:', errors.length ? errors : 'none');
	await ctx.close();
}
await browser.close();
