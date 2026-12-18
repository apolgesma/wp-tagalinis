// Deliverable screenshots (../screenshots) and the theme's screenshot.png (1200×900).
import { chromium } from 'playwright';
import { mkdirSync } from 'node:fs';
import { resolve, dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '../..');
const out = join(root, 'screenshots');
mkdirSync(out, { recursive: true });
const url = process.argv[2] || 'http://tagalinis.test/';
const browser = await chromium.launch();

async function ctxFor(w, h, extra = {}) {
	const mobile = w < 768;
	const ctx = await browser.newContext({ viewport: { width: w, height: h }, deviceScaleFactor: mobile ? 2 : 1, isMobile: mobile, hasTouch: mobile, ...extra });
	const page = await ctx.newPage();
	await page.goto(url, { waitUntil: 'networkidle' });
	await page.mouse.move(3, 3); await page.waitForFunction(() => !document.documentElement.classList.contains('tl-on') || document.querySelector('.tl-live'), null, { timeout: 10000 }); // the story loads on the first interaction
	await page.waitForTimeout(1500);
	return { ctx, page };
}
const at = async (page, sel) => {
	await page.evaluate((s) => {
		const el = document.querySelector(s);
		window.scrollTo(0, el.getBoundingClientRect().top + window.scrollY - document.querySelector('[data-tl-header]').offsetHeight);
	}, sel);
	await page.waitForTimeout(1400);
	await page.evaluate(() => document.querySelectorAll('.tl-rv').forEach((e) => e.classList.add('is-in')));
	await page.waitForTimeout(400);
};

// Desktop viewport shots.
{
	const { ctx, page } = await ctxFor(1440, 900);
	await page.screenshot({ path: join(out, 'desktop-01-hero.png') });
	const st = await page.evaluate(() => { const t = ScrollTrigger.getAll()[0]; return { s: t.start, e: t.end }; });
	for (const [i, name] of [[2, 'bath'], [5, 'home-615pm']]) {
		await page.evaluate(([y]) => window.scrollTo(0, y), [st.s + ((st.e - st.s) * i) / 5]);
		await page.waitForTimeout(2600);
		await page.screenshot({ path: join(out, `desktop-02-story-${name}.png`) });
	}
	for (const [sel, name] of [['#quote', '03-quote'], ['#services', '04-services'], ['#results', '05-before-after'], ['#why', '06-why'], ['#about', '07-founder'], ['#reviews', '08-reviews'], ['#pricing', '09-prices'], ['#faq', '10-faq'], ['#book', '11-book'], ['#footer', '12-footer']]) {
		await at(page, sel);
		await page.screenshot({ path: join(out, `desktop-${name}.png`) });
	}
	await ctx.close();
}
// Mobile viewport shots.
{
	const { ctx, page } = await ctxFor(390, 844);
	await page.screenshot({ path: join(out, 'mobile-01-hero.png') });
	await page.click('[data-tl-menu-btn]');
	await page.waitForTimeout(600);
	await page.screenshot({ path: join(out, 'mobile-02-menu.png') });
	await page.keyboard.press('Escape');
	for (const [sel, name] of [['#quote', '03-quote'], ['#results', '04-before-after'], ['#pricing', '05-prices'], ['#book', '06-book']]) {
		await at(page, sel);
		await page.screenshot({ path: join(out, `mobile-${name}.png`) });
	}
	await at(page, '#why');
	await page.click('[data-tl-quick-open]');
	await page.waitForTimeout(700);
	await page.screenshot({ path: join(out, 'mobile-07-quick-quote.png') });
	await ctx.close();
}
// Theme screenshot.png: 1200×900 hero.
{
	const { ctx, page } = await ctxFor(1200, 900);
	await page.screenshot({ path: join(root, 'wp-content/themes/tagalinis/screenshot.png') });
	await ctx.close();
}
await browser.close();
console.log('done');
