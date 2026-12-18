// Homepage sections: every interaction at desktop and mobile, reduced motion, no-JS,
// calculator maths, form validation (client and server), sticky CTA and quick-quote sheet.
// Usage: node tests/sections.mjs [url] [--static]
import { chromium } from 'playwright';
import { readFileSync, existsSync, statSync } from 'node:fs';

const args = process.argv.slice(2);
const STATIC = args.includes('--static');
const url = args.find((a) => !a.startsWith('--')) || 'http://tagalinis.test/';
const MAIL_LOG = 'C:/laragon/www/tagalinis/wp-content/tl-mail.log';

let pass = 0;
let fail = 0;
const failures = [];
function check(name, ok, detail) {
	if (ok) pass++;
	else {
		fail++;
		failures.push(name + (detail !== undefined ? ' — ' + JSON.stringify(detail) : ''));
	}
}

// Independent implementation of the pricing rules (from the README / PLAN), not copied from the theme.
const SIZES = { studio: [140, 2.5], one: [165, 3], two: [205, 4], three: [250, 5] };
const TYPES = { regular: [10, 1], deep: [16, 1.5], move: [18, 1.7] };
const FREQ = { once: 0, monthly: 5, biweekly: 10, weekly: 15 };
const ADD = { oven: 35, fridge: 35, windows: 40, cabinets: 45, laundry: 25 };
function expected(size, baths, type, freq, addons = []) {
	const base = SIZES[size][0] + (baths - 1) * 30;
	const sub = Math.round((base * TYPES[type][0]) / 10);
	const pct = type === 'move' ? 0 : FREQ[freq];
	return Math.round((sub * (100 - pct)) / 100) + addons.reduce((s, a) => s + ADD[a], 0);
}
const money = (n) => '$' + n.toLocaleString('en-US');

const browser = await chromium.launch();

async function open(opts) {
	const mobile = opts.w < 768;
	const ctx = await browser.newContext({
		viewport: { width: opts.w, height: opts.h }, deviceScaleFactor: 1, isMobile: mobile, hasTouch: mobile,
		reducedMotion: opts.reduce ? 'reduce' : 'no-preference', javaScriptEnabled: !opts.nojs,
	});
	const page = await ctx.newPage();
	page.setDefaultTimeout(8000);
	const errors = [];
	page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
	page.on('pageerror', (e) => errors.push(e.message));
	await page.goto(opts.url || url, { waitUntil: 'networkidle' });
	await page.waitForTimeout(800);
	return { ctx, page, errors, mobile };
}
const scrollTo = (page, sel, extra = 0) => page.evaluate(([s, e]) => {
	const el = document.querySelector(s);
	window.scrollTo(0, el.getBoundingClientRect().top + window.scrollY + e);
}, [sel, extra]);
const topOf = (page, sel) => page.evaluate((s) => Math.round(document.querySelector(s).getBoundingClientRect().top), sel);
const overflow = (page) => page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
// GSAP and the story load on the first interaction (tagalinis_print_interaction_loader);
// resolves once the story is live, or at once when it stays static.
const wake = async (page) => {
	await page.mouse.move(3, 3);
	await page.waitForFunction(() => !document.documentElement.classList.contains('tl-on') || document.querySelector('.tl-live'), null, { timeout: 10000 });
	await page.waitForTimeout(400);
};

async function interactive(label, opts) {
	const { ctx, page, errors, mobile } = await open(opts);
	const L = (n) => `[${label}] ${n}`;
	const headerH = await page.evaluate(() => document.querySelector('[data-tl-header]').offsetHeight);

	check(L('no horizontal overflow'), (await overflow(page)) <= 0);
	check(L('one h1'), (await page.locator('h1').count()) === 1);

	/* --- Navigation --- */
	// On desktop the nav click is the page's first interaction: it starts the story
	// loading, and the jump must still land after the story is pinned.
	if (!mobile) {
		await page.click('.tl-nav a[href$="#pricing"]');
		await page.waitForTimeout(2400);
		const t = await topOf(page, '#pricing');
		check(L('nav link lands section under header'), Math.abs(t - headerH) <= 3, t);
		check(L('nav active link'), (await page.getAttribute('.tl-nav a[href$="#pricing"]', 'aria-current')) === 'true');
		check(L('hash updated'), page.url().endsWith('#pricing'));
	} else {
		const btn = page.locator('[data-tl-menu-btn]');
		check(L('menu button is a button'), (await btn.getAttribute('role')) === 'button');
		await btn.click();
		check(L('menu opens'), await page.locator('#tl-menu').isVisible());
		check(L('menu aria-expanded'), (await btn.getAttribute('aria-expanded')) === 'true');
		check(L('menu focuses first link'), await page.evaluate(() => document.activeElement.classList.contains('tl-menu__link')));
		await page.keyboard.press('Escape');
		check(L('Esc closes menu'), !(await page.locator('#tl-menu').isVisible()));
		check(L('focus returns to menu button'), await page.evaluate(() => document.activeElement.hasAttribute('data-tl-menu-btn')));
		await btn.click();
		await page.click('.tl-menu__link[href$="#faq"]');
		await page.waitForTimeout(1600);
		check(L('menu link closes menu'), !(await page.locator('#tl-menu').isVisible()));
		const t = await topOf(page, '#faq');
		check(L('menu link lands section'), Math.abs(t - headerH) <= 3, t);
	}
	await wake(page);

	/* --- Calculator --- */
	await scrollTo(page, '#quote');
	await page.waitForTimeout(300);
	check(L('calc default total'), (await page.textContent('[data-tl-total]')).trim() === money(expected('one', 1, 'regular', 'once')));
	// Every combination through the exposed function.
	const all = await page.evaluate(() => {
		const out = {};
		for (const s of ['studio', 'one', 'two', 'three']) for (const b of [1, 2, 3]) for (const t of ['regular', 'deep', 'move']) for (const f of ['once', 'monthly', 'biweekly', 'weekly']) {
			out[[s, b, t, f].join('|')] = window.TagaLinis.price(s, b, t, f, []);
		}
		out.addons = window.TagaLinis.price('two', 2, 'deep', 'weekly', ['oven', 'windows', 'laundry']);
		return out;
	});
	let bad = [];
	for (const k of Object.keys(all)) {
		if (k === 'addons') continue;
		const [s, b, t, f] = k.split('|');
		if (all[k] !== expected(s, +b, t, f)) bad.push([k, all[k], expected(s, +b, t, f)]);
	}
	check(L('calculator maths, 144 combinations'), bad.length === 0, bad.slice(0, 3));
	check(L('calculator maths with add-ons'), all.addons === expected('two', 2, 'deep', 'weekly', ['oven', 'windows', 'laundry']), all.addons);
	// Through the UI.
	const pick = async (name, value) => page.locator(`[data-tl-calc] input[name="${name}"][value="${value}"]`).check({ force: true });
	await pick('size', 'two');
	await pick('baths', '2');
	await pick('type', 'deep');
	await pick('freq', 'biweekly');
	await page.locator('[data-tl-calc] input[name="addons"][value="oven"]').check({ force: true });
	await page.waitForTimeout(500);
	const ui = (await page.textContent('[data-tl-total]')).trim();
	check(L('calculator UI total'), ui === money(expected('two', 2, 'deep', 'biweekly', ['oven'])), ui);
	check(L('receipt lists discount and add-on'), (await page.locator('[data-tl-receipt] > div').count()) === 4);
	// (4 h + 0.5 h for the second bath) × 1.5 for deep = 6.75 → 7 h, rounded to the half hour.
	check(L('time line'), (await page.textContent('[data-tl-time]')).includes('About 7 h'), await page.textContent('[data-tl-time]'));
	check(L('plan shows chosen size'), (await page.evaluate(() => getComputedStyle(document.querySelector('.tl-sheet__size[data-size="two"]')).opacity)) === '1');
	await pick('type', 'move');
	await page.waitForTimeout(100);
	check(L('move-out locks frequency'), await page.evaluate(() => document.querySelector('[data-tl-calc] input[name="freq"][value="weekly"]').disabled && document.querySelector('[data-tl-calc] input[name="freq"][value="once"]').checked));
	check(L('move-out hint shown'), await page.locator('[data-tl-freq-hint]').isVisible());
	check(L('move-out total'), (await page.textContent('[data-tl-total]')).trim() === money(expected('two', 2, 'move', 'once', ['oven'])));
	await pick('type', 'deep');
	check(L('frequency restored after move-out'), await page.evaluate(() => document.querySelector('[data-tl-calc] input[name="freq"][value="biweekly"]').checked));

	/* --- Price list matches the model --- */
	const table = await page.$$eval('.tl-menu-table tbody tr:not(.tl-menu-table__extra)', (rows) => rows.map((r) => Array.from(r.querySelectorAll('td')).map((td) => td.textContent.trim())));
	const want = ['studio', 'one', 'two', 'three'].map((s) => ['regular', 'deep', 'move'].map((t) => money(expected(s, 1, t, 'once'))));
	check(L('price list = calculator'), JSON.stringify(table) === JSON.stringify(want), table);

	/* --- Book this clean prefills the form --- */
	await page.click('[data-tl-book]');
	await page.waitForTimeout(1600);
	const pre = await page.evaluate(() => {
		const f = document.querySelector('[data-tl-form]');
		return { type: (f.querySelector('input[name="tl_type"]:checked') || {}).value, size: f.elements.tl_size.value, baths: f.elements.tl_baths.value, freq: f.elements.tl_freq.value, oven: f.querySelector('input[name="tl_addons[]"][value="oven"]').checked, quote: f.elements.tl_quote.value };
	});
	check(L('prefill from calculator'), pre.type === 'deep' && pre.size === 'two' && pre.baths === '2' && pre.freq === 'biweekly' && pre.oven && pre.quote.includes(money(expected('two', 2, 'deep', 'biweekly', ['oven']))), pre);
	check(L('quote shown in form'), await page.locator('[data-tl-quotefield]').isVisible());
	check(L('book link lands on form'), Math.abs((await topOf(page, '#book')) - headerH) <= 3);

	/* --- Services accordion + pick type --- */
	await scrollTo(page, '#services');
	const svc = page.locator('.tl-svc').nth(1);
	await svc.locator('summary').click();
	await page.waitForTimeout(500);
	check(L('service row opens'), (await svc.evaluate((d) => d.open)) && (await svc.locator('.tl-svc__body').isVisible()));
	const bodyH = await svc.locator('.tl-svc__body').evaluate((b) => b.offsetHeight);
	check(L('service body full height after animation'), bodyH > 100, bodyH);
	await svc.locator('summary').click();
	await page.waitForTimeout(500);
	check(L('service row closes'), !(await svc.evaluate((d) => d.open)));
	await svc.locator('summary').click();
	await page.waitForTimeout(500);
	await svc.locator('[data-tl-pick-type]').click();
	await page.waitForTimeout(1600);
	check(L('service link sets calculator type'), await page.evaluate(() => document.querySelector('[data-tl-calc] input[name="type"][value="deep"]').checked));
	check(L('service link lands on quote'), Math.abs((await topOf(page, '#quote')) - headerH) <= 3);

	/* --- Results tabs + compare --- */
	await scrollTo(page, '#results', 200);
	check(L('result tabs visible'), await page.locator('[data-tl-tabs="results"]').isVisible());
	check(L('only first case visible'), (await page.locator('.tl-case:visible').count()) === 1);
	await page.click('#tl-tab-hood');
	check(L('tab click shows hood'), (await page.locator('#tl-case-hood').isVisible()) && !(await page.locator('#tl-case-grout').isVisible()));
	await page.focus('#tl-tab-hood');
	await page.keyboard.press('ArrowRight');
	check(L('arrow key moves to oven'), (await page.locator('#tl-case-oven').isVisible()) && (await page.evaluate(() => document.activeElement.id)) === 'tl-tab-oven');
	await page.keyboard.press('Home');
	check(L('Home key goes to first'), await page.locator('#tl-case-grout').isVisible());
	const range = page.locator('#tl-case-grout .tl-compare__range');
	await range.focus();
	await page.keyboard.press('End');
	const r1 = await page.evaluate(() => ({ pos: getComputedStyle(document.querySelector('#tl-case-grout .tl-compare')).getPropertyValue('--tl-pos').trim(), text: document.querySelector('#tl-case-grout [data-tl-reading]').textContent }));
	check(L('compare to full before'), r1.pos === '100%' && r1.text.includes('4.0'), r1);
	await page.keyboard.press('Home');
	const r2 = await page.evaluate(() => document.querySelector('#tl-case-grout [data-tl-reading]').textContent);
	check(L('compare to full after'), r2.includes('1.0'), r2);
	// Drag across the drawing.
	const box = await page.locator('#tl-case-grout .tl-compare__stage').boundingBox();
	await page.mouse.move(box.x + box.width * 0.5, box.y + box.height * 0.5);
	await page.mouse.down();
	await page.mouse.move(box.x + box.width * 0.25, box.y + box.height * 0.5, { steps: 5 });
	await page.mouse.up();
	const v = +(await range.inputValue());
	check(L('drag moves compare'), v > 15 && v < 35, v);
	if (mobile) {
		const sp = await page.evaluate(() => getComputedStyle(document.querySelector('[data-tl-tabs="results"]')).scrollPaddingLeft);
		check(L('tab row scroll-padding'), parseFloat(sp) > 0, sp);
	}

	/* --- Reviews --- */
	await scrollTo(page, '#reviews');
	check(L('one review visible'), (await page.locator('.tl-review:visible').count()) === 1);
	await page.click('#tl-rtab-2');
	check(L('review tab switches'), await page.locator('#tl-review-2').isVisible());

	/* --- FAQ --- */
	await scrollTo(page, '#faq');
	const qa = page.locator('.tl-qa').first();
	await qa.locator('summary').click();
	await page.waitForTimeout(500);
	check(L('faq opens'), await qa.locator('.tl-qa__a').isVisible());
	await qa.locator('summary').press('Enter');
	await page.waitForTimeout(500);
	check(L('faq closes by keyboard'), !(await qa.evaluate((d) => d.open)));

	/* --- Sticky CTA --- */
	await page.evaluate(() => window.scrollTo(0, 0));
	await page.waitForTimeout(600);
	check(L('sticky hidden in story'), !(await page.locator('[data-tl-sticky]').evaluate((e) => e.classList.contains('is-shown'))));
	await scrollTo(page, '#why');
	await page.waitForTimeout(700);
	check(L('sticky shown after story'), await page.locator('[data-tl-sticky]').evaluate((e) => e.classList.contains('is-shown')));
	await scrollTo(page, '#book', 100);
	await page.waitForTimeout(700);
	check(L('sticky hidden at form'), !(await page.locator('[data-tl-sticky]').evaluate((e) => e.classList.contains('is-shown'))));

	/* --- Quick-quote sheet (mobile) --- */
	const quick = page.locator('[data-tl-quick]');
	check(L('closed sheet ignores pointer'), (await quick.evaluate((e) => getComputedStyle(e).pointerEvents)) === 'none');
	if (mobile) {
		await scrollTo(page, '#why');
		await page.waitForTimeout(700);
		await page.click('[data-tl-quick-open]');
		await page.waitForTimeout(500);
		check(L('sheet opens'), (await quick.evaluate((e) => e.classList.contains('is-open'))) && (await page.locator('.tl-quick__panel').isVisible()));
		check(L('sheet focus inside'), await page.evaluate(() => !!document.activeElement.closest('[data-tl-quick]')));
		await page.keyboard.press('Escape');
		await page.waitForTimeout(500);
		check(L('Esc closes sheet'), !(await quick.evaluate((e) => e.classList.contains('is-open'))));
		check(L('focus back on opener'), await page.evaluate(() => document.activeElement.hasAttribute('data-tl-quick-open')));
		await page.click('[data-tl-quick-open]');
		await page.waitForTimeout(500);
		await page.mouse.click(195, 40);
		await page.waitForTimeout(500);
		check(L('backdrop closes sheet'), !(await quick.evaluate((e) => e.classList.contains('is-open'))));
		await page.click('[data-tl-quick-open]');
		await page.waitForTimeout(500);
		await page.locator('input[name="qsize"][value="three"]').check({ force: true });
		await page.locator('input[name="qtype"][value="move"]').check({ force: true });
		const qt = (await page.textContent('[data-tl-quick-total]')).trim();
		check(L('sheet total'), qt === money(expected('three', 1, 'move', 'once')), qt);
		await page.click('[data-tl-quick-book]');
		await page.waitForTimeout(1600);
		const p2 = await page.evaluate(() => ({ t: (document.querySelector('input[name="tl_type"]:checked') || {}).value, s: document.querySelector('#tl-f-size').value, open: document.querySelector('[data-tl-quick]').classList.contains('is-open') }));
		check(L('Book this prefills and closes'), p2.t === 'move' && p2.s === 'three' && !p2.open, p2);
		check(L('Book this lands on form'), Math.abs((await topOf(page, '#book')) - headerH) <= 3);
		const sp = await page.evaluate(() => {
			const row = document.querySelector('.tl-pills--days').closest('.tl-scrollrow');
			const fs = row.closest('fieldset');
			return { row: getComputedStyle(row).overflowX, fs: getComputedStyle(fs).overflowX };
		});
		check(L('days row scrolls, fieldset does not'), sp.row === 'auto' && sp.fs === 'visible', sp);
		check(L('square map on mobile'), await page.locator('.tl-map__svg--square').isVisible());
	} else {
		check(L('wide map on desktop'), await page.locator('.tl-map__svg--wide').isVisible());
	}

	/* --- Form validation --- */
	await page.reload({ waitUntil: 'networkidle' });
	await wake(page);
	await scrollTo(page, '#book');
	await page.click('.tl-form button[type="submit"]');
	await page.waitForTimeout(1200);
	const st = await page.evaluate(() => ({
		summary: !document.querySelector('[data-tl-summary]').hidden,
		focused: document.activeElement.hasAttribute('data-tl-summary'),
		links: Array.from(document.querySelectorAll('[data-tl-summary] a')).map((a) => a.getAttribute('href')),
		invalid: Array.from(document.querySelectorAll('[aria-invalid="true"]')).map((e) => e.id),
		describe: document.getElementById('tl-f-name').getAttribute('aria-describedby'),
	}));
	check(L('empty submit shows summary'), st.summary && st.focused, st);
	check(L('required fields flagged'), ['tl-f-name', 'tl-f-email', 'tl-f-zip', 'tl-f-type'].every((i) => st.invalid.includes(i)) && !st.invalid.includes('tl-f-phone'), st.invalid);
	check(L('errors linked by aria-describedby'), st.describe.includes('tl-e-name'));
	await page.click('[data-tl-summary] a[href="#tl-f-email"]');
	await page.waitForTimeout(900);
	check(L('summary link focuses field'), await page.evaluate(() => document.activeElement.id === 'tl-f-email'));
	await page.fill('#tl-f-name', 'Sam Rivera');
	await page.fill('#tl-f-email', 'sam@');
	await page.fill('#tl-f-phone', '555-01');
	await page.locator('#tl-f-zip').focus();
	check(L('bad phone flagged on blur'), (await page.getAttribute('#tl-f-phone', 'aria-invalid')) === 'true');
	check(L('name error clears when fixed'), (await page.getAttribute('#tl-f-name', 'aria-invalid')) === null);
	await page.fill('#tl-f-email', 'sam@example.com');
	await page.fill('#tl-f-phone', '(718) 555-0199');
	await page.fill('#tl-f-zip', '1137');
	await page.locator('.tl-form input[name="tl_type"][value="regular"]').check({ force: true });
	await page.click('.tl-form button[type="submit"]');
	await page.waitForTimeout(800);
	check(L('short ZIP blocks submit'), (await page.getAttribute('#tl-f-zip', 'aria-invalid')) === 'true');
	await page.fill('#tl-f-zip', '11377');
	await page.fill('#tl-f-date', '2020-01-01');
	await page.click('.tl-form button[type="submit"]');
	await page.waitForTimeout(800);
	check(L('past date blocks submit'), (await page.getAttribute('#tl-f-date', 'aria-invalid')) === 'true');
	await page.fill('#tl-f-date', '');
	if (STATIC) {
		await page.click('.tl-form button[type="submit"]');
		await page.waitForTimeout(800);
		check(L('demo message shown'), await page.locator('[data-tl-demo-done]').isVisible());
		check(L('demo message says nothing sent'), /nothing was sent or stored/i.test(await page.textContent('[data-tl-demo-done]')));
		check(L('static stays on page'), page.url().startsWith(url));
	} else {
		const before = existsSync(MAIL_LOG) ? statSync(MAIL_LOG).size : 0;
		await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), page.click('.tl-form button[type="submit"]')]);
		await page.waitForTimeout(800);
		check(L('WP submit redirects back to #book'), /tl_r=\w+.*#book$/.test(page.url()), page.url());
		check(L('WP success message'), await page.locator('[data-tl-done]').isVisible());
		const log = existsSync(MAIL_LOG) ? readFileSync(MAIL_LOG, 'utf8').slice(before) : '';
		check(L('wp_mail called with request'), log.includes('Sam Rivera') && log.includes('11377') && log.includes('Reply-To'), log.slice(0, 200));
	}

	check(L('no console errors'), errors.length === 0, errors);
	check(L('no overflow at end'), (await overflow(page)) <= 0);
	await ctx.close();
}

async function reduced(label, opts) {
	const { ctx, page, errors } = await open({ ...opts, reduce: true });
	const L = (n) => `[${label}] ${n}`;
	check(L('no reveal classes'), (await page.locator('.tl-rv').count()) === 0);
	await scrollTo(page, '#services');
	const svc = page.locator('.tl-svc').first();
	await svc.locator('summary').click();
	check(L('accordion opens instantly'), await svc.evaluate((d) => d.open && d.querySelector('.tl-svc__body').getAnimations().length === 0));
	await scrollTo(page, '#pricing');
	await page.click('.tl-pricing__foot a[href="#quote"]');
	await page.waitForTimeout(150);
	const headerH = await page.evaluate(() => document.querySelector('[data-tl-header]').offsetHeight);
	check(L('anchor jumps without smooth scroll'), Math.abs((await topOf(page, '#quote')) - headerH) <= 3, await topOf(page, '#quote'));
	check(L('sticky has no transition'), (await page.locator('[data-tl-sticky]').evaluate((e) => getComputedStyle(e).transitionDuration)) === '0s');
	check(L('tabs work'), await page.click('#tl-tab-oven').then(() => page.locator('#tl-case-oven').isVisible()));
	check(L('no console errors'), errors.length === 0, errors);
	await ctx.close();
}

async function nojs(label, opts) {
	const { ctx, page } = await open({ ...opts, nojs: true });
	const L = (n) => `[${label}] ${n}`;
	check(L('no overflow'), (await overflow(page)) <= 0);
	check(L('quote no-JS note visible'), await page.locator('.tl-quote__nojs').isVisible());
	check(L('tabs hidden'), (await page.locator('[data-tl-tabs]:visible').count()) === 0);
	check(L('all three cases visible'), (await page.locator('.tl-case:visible').count()) === 3);
	check(L('before and after side by side'), (await page.locator('.tl-compare__pane:visible').count()) === 6);
	check(L('range hidden'), (await page.locator('.tl-compare__range:visible').count()) === 0);
	check(L('all reviews visible'), (await page.locator('.tl-review:visible').count()) === 4);
	check(L('sticky hidden'), !(await page.locator('[data-tl-sticky]').isVisible()));
	check(L('quick sheet hidden'), !(await page.locator('[data-tl-quick]').isVisible()));
	const svc = page.locator('.tl-svc').first();
	await svc.locator('summary').click();
	check(L('native details open'), await svc.locator('.tl-svc__body').isVisible());
	check(L('menu button links to footer nav'), (await page.getAttribute('[data-tl-menu-btn]', 'href')) === '#footer-nav');
	check(L('form uses native validation'), (await page.getAttribute('#tl-f-name', 'required')) !== null && (await page.getAttribute('.tl-form', 'novalidate')) === null);
	if (!STATIC) {
		check(L('form posts to admin-post'), (await page.getAttribute('.tl-form', 'action')).includes('admin-post.php'));
		check(L('nonce + honeypot present'), (await page.locator('input[name="_tl_nonce"]').count()) === 1 && (await page.locator('input[name="tl_company"]').count()) === 1);
	} else {
		check(L('static form says nothing is sent'), /nothing is sent or stored/i.test(await page.textContent('.tl-form__demo')));
	}
	await ctx.close();
}

// Server-side handling: nonce, honeypot, validation, whitelists (WordPress only).
async function server() {
	const L = (n) => `[server] ${n}`;
	const home = await (await fetch(url)).text();
	const nonce = (home.match(/name="_tl_nonce" value="([^"]+)"/) || [])[1];
	const action = (home.match(/<form class="tl-form"[^>]*action="([^"]+)"/) || [])[1];
	check(L('nonce in page'), !!nonce);
	const post = async (fields) => {
		const body = new URLSearchParams();
		Object.entries(fields).forEach(([k, v]) => (Array.isArray(v) ? v.forEach((x) => body.append(k, x)) : body.append(k, v)));
		const res = await fetch(action, { method: 'POST', body, redirect: 'manual', headers: { Referer: url } });
		const loc = res.headers.get('location') || '';
		const page = loc ? await (await fetch(loc)).text() : '';
		return { status: res.status, loc, page };
	};
	const good = { action: 'tagalinis_request', _tl_nonce: nonce, tl_name: 'Lee Park', tl_email: 'lee@example.com', tl_zip: '10025', tl_type: 'deep', 'tl_addons[]': ['oven', 'evil'], 'tl_days[]': ['mon', 'sun'] };
	const size = () => (existsSync(MAIL_LOG) ? statSync(MAIL_LOG).size : 0);

	let s0 = size();
	let r = await post({ ...good, _tl_nonce: 'bad' });
	check(L('bad nonce rejected'), r.status === 302 && r.page.includes('This form expired') && size() === s0, r.loc);
	s0 = size();
	r = await post({ ...good, tl_company: 'Spam Inc' });
	check(L('honeypot fakes success, sends nothing'), r.page.includes('Request received') && size() === s0);
	r = await post({ ...good, tl_email: 'nope', tl_zip: '1', tl_type: 'luxury', tl_phone: '123' });
	check(L('server validation errors'), ['Enter an email address', 'Enter a 5-digit ZIP', 'Choose a type of clean', '10-digit US phone'].every((m) => r.page.includes(m)), r.loc);
	check(L('server keeps entered values'), r.page.includes('value="Lee Park"'));
	check(L('server marks fields invalid'), /id="tl-f-email"[^>]*aria-invalid="true"/.test(r.page));
	s0 = size();
	r = await post(good);
	const mail = readFileSync(MAIL_LOG, 'utf8').slice(s0);
	check(L('valid request sends mail'), r.page.includes('Request received') && mail.includes('Lee Park'), r.loc);
	check(L('whitelist drops unknown values'), mail.includes('Inside the oven') && !mail.includes('evil') && !/Sun\b/.test(mail) && mail.includes('Mon'));
	r = await post({ ...good, tl_name: '<script>alert(1)</script>Al', tl_email: 'x' });
	check(L('output escaped'), !r.page.includes('<script>alert(1)'));
}

const V = { desktop: { w: 1440, h: 900 }, mobile: { w: 390, h: 844 } };
const guard = async (name, fn) => {
	try {
		await fn();
	} catch (e) {
		check(`[${name}] crashed`, false, e.message.split(String.fromCharCode(10))[0]);
	}
};
for (const [name, v] of Object.entries(V)) {
	await guard(name, () => interactive(name, v));
	await guard(name + ' reduced', () => reduced(name + ' reduced', v));
	await guard(name + ' no-JS', () => nojs(name + ' no-JS', v));
}
if (!STATIC) await guard('server', server);
await browser.close();

console.log(`${pass} passed, ${fail} failed`);
failures.forEach((f) => console.log('  ✗ ' + f));
process.exit(fail ? 1 : 0);
