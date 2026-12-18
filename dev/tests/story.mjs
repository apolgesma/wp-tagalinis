// Browser tests for the signature scroll story.
// Usage: node tests/story.mjs [url]
import { chromium } from 'playwright';

const url = process.argv[2] || 'http://tagalinis.test/';
const VIEWPORTS = [
	{ name: 'desktop 1440x900', w: 1440, h: 900 },
	{ name: 'laptop 1280x720', w: 1280, h: 720 },
	{ name: 'tablet 1024x768', w: 1024, h: 768 },
	{ name: 'mobile 390x844', w: 390, h: 844, mobile: true },
	{ name: 'mobile 375x667', w: 375, h: 667, mobile: true },
];

let failures = 0;
let passes = 0;
const ok = (cond, msg) => {
	if (cond) {
		passes++;
	} else {
		failures++;
		console.log('  FAIL', msg);
	}
};

// Everything the story shows, read back from the page.
const probe = () => {
	const st = window.ScrollTrigger && ScrollTrigger.getAll()[0];
	const n = document.querySelectorAll('.tl-step').length - 1;
	const p = st ? st.animation.progress() : null;
	const rail = [...document.querySelectorAll('.tl-rail__link')].findIndex((a) => a.getAttribute('aria-current') === 'step');
	const vis = [...document.querySelectorAll('.tl-step')]
		.map((s, i) => [i, getComputedStyle(s).visibility === 'visible' && +getComputedStyle(s).opacity > 0.5])
		.filter((v) => v[1])
		.map((v) => v[0]);
	const now = document.querySelector('.tl-rail__now-name')?.textContent;
	const railName = rail >= 0 ? document.querySelectorAll('.tl-rail__name')[rail].textContent : null;
	return {
		n, p, rail, vis, now, railName,
		step: document.querySelector('.tl-story').dataset.step,
		y: Math.round(scrollY),
		start: st && st.start, end: st && st.end,
		overflow: document.documentElement.scrollWidth - innerWidth,
	};
};

const settle = (page, ms = 1500) => page.waitForTimeout(ms);
// GSAP and the story load on the first interaction (tagalinis_print_interaction_loader).
const wake = async (page) => {
	await page.mouse.move(3, 3);
	await page.waitForFunction(() => !document.documentElement.classList.contains('tl-on') || document.querySelector('.tl-live'), null, { timeout: 10000 });
};
const atRest = (s) => Math.abs(s.p * s.n - Math.round(s.p * s.n)) < 0.004;
const inSync = (s) => {
	const idx = Math.round(s.p * s.n);
	return s.rail === idx && s.vis.length === 1 && s.vis[0] === idx && s.now === s.railName;
};

const browser = await chromium.launch();

for (const vp of VIEWPORTS) {
	console.log(`\n[${vp.name}]`);
	const ctx = await browser.newContext({
		viewport: { width: vp.w, height: vp.h },
		isMobile: !!vp.mobile,
		hasTouch: !!vp.mobile,
		deviceScaleFactor: vp.mobile ? 2 : 1,
	});
	const page = await ctx.newPage();
	const errors = [];
	page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
	page.on('pageerror', (e) => errors.push(e.message));
	await page.goto(url, { waitUntil: 'networkidle' });
	await settle(page, 600);

	// Before any interaction: no GSAP, the first step over the flat plan.
	const pre = await page.evaluate(() => {
		const svg = document.querySelector('.tl-svg').getBoundingClientRect();
		const h1 = document.querySelector('h1').getBoundingClientRect();
		return {
			gsap: !!window.gsap,
			on: document.documentElement.classList.contains('tl-on'),
			live: !!document.querySelector('.tl-live'),
			plan: +getComputedStyle(document.querySelector('.tl-visual')).opacity === 1 && svg.width > 200 && svg.height > 100,
			h1: h1.width > 100 && h1.bottom <= innerHeight,
			others: [...document.querySelectorAll('.tl-step')].slice(1).every((el) => getComputedStyle(el).visibility === 'hidden' || getComputedStyle(el).display === 'none'),
		};
	});
	ok(!pre.gsap && pre.on && !pre.live, `story waits for an interaction ${JSON.stringify(pre)}`);
	ok(pre.plan && pre.h1 && pre.others, `first step and flat plan shown before it ${JSON.stringify(pre)}`);
	await wake(page);
	await settle(page, 1800);

	let s = await page.evaluate(probe);
	ok(atRest(s) && Math.round(s.p * s.n) === 0 && inSync(s), `loads at state 0 in sync ${JSON.stringify(s)}`);
	ok((await page.locator('h1').count()) === 1, 'exactly one h1');
	ok(await page.evaluate(() => document.documentElement.classList.contains('tl-on') && !!document.querySelector('.tl-live')), 'live mode on');

	const posOf = (i) => s.start + ((s.end - s.start) * i) / s.n;

	// Every state, forwards.
	for (let i = 0; i <= s.n; i++) {
		await page.evaluate((y) => scrollTo(0, y), posOf(i));
		await settle(page, 2400);
		const r = await page.evaluate(probe);
		ok(atRest(r) && Math.round(r.p * r.n) === i && inSync(r), `state ${i} at rest and in sync ${JSON.stringify(r)}`);
		ok(r.overflow <= 0, `state ${i}: no horizontal overflow (${r.overflow})`);
	}

	// Snap to nearest (no inertia): 30% past a state goes back, 70% goes on.
	for (const [frac, want] of [[1.3, 1], [1.7, 2], [3.45, 3], [3.55, 4]]) {
		await page.evaluate((y) => scrollTo(0, y), posOf(frac));
		await settle(page, 2600);
		const r = await page.evaluate(probe);
		ok(atRest(r) && Math.round(r.p * r.n) === want && Math.abs(r.y - posOf(want)) < 4 && inSync(r), `snap from ${frac} to ${want} ${JSON.stringify(r)}`);
	}

	// Fast flicks: big wheel bursts or quick touch-like jumps, then everything agrees.
	await page.evaluate((y) => scrollTo(0, y), posOf(0));
	await settle(page, 1200);
	if (!vp.mobile) {
		await page.mouse.move(vp.w / 2, vp.h / 2);
		for (let k = 0; k < 4; k++) {
			await page.mouse.wheel(0, 900);
			await page.waitForTimeout(30);
		}
	} else {
		for (let k = 1; k <= 6; k++) {
			await page.evaluate((y) => scrollTo(0, y), posOf(k * 0.45));
			await page.waitForTimeout(25);
		}
	}
	await settle(page, 2000);
	s = await page.evaluate(probe);
	ok(atRest(s) && inSync(s), `fast flick lands on a state in sync ${JSON.stringify(s)}`);

	// Reverse, state by state.
	await page.evaluate((y) => scrollTo(0, y), posOf(5));
	await settle(page, 2400);
	for (let i = 4; i >= 0; i--) {
		await page.evaluate((y) => scrollTo(0, y), posOf(i + 0.2));
		await settle(page, 2600);
		const r = await page.evaluate(probe);
		ok(atRest(r) && Math.round(r.p * r.n) === i && inSync(r), `reverse to ${i} ${JSON.stringify(r)}`);
	}

	// Fast reverse flick from the end.
	await page.evaluate((y) => scrollTo(0, y), posOf(5));
	await settle(page, 1200);
	if (!vp.mobile) {
		for (let k = 0; k < 3; k++) {
			await page.mouse.wheel(0, -1200);
			await page.waitForTimeout(30);
		}
	} else {
		await page.evaluate((y) => scrollTo(0, y), posOf(1.2));
	}
	await settle(page, 2000);
	s = await page.evaluate(probe);
	ok(atRest(s) && inSync(s), `fast reverse flick lands in sync ${JSON.stringify(s)}`);

	// Past the end: pin releases, story holds its last state.
	await page.evaluate((y) => scrollTo(0, y), posOf(5) + 1500);
	await settle(page, 1200);
	s = await page.evaluate(probe);
	ok(s.p === 1 && s.rail === s.n, `past the end holds state ${s.n} ${JSON.stringify(s)}`);
	ok(await page.evaluate(() => document.querySelector('#quote').getBoundingClientRect().top < innerHeight), 'next section scrolls in after the story');
	ok(s.overflow <= 0, 'past the end: no horizontal overflow');

	// Rail: click and keyboard.
	await page.evaluate((y) => scrollTo(0, y), posOf(0));
	await settle(page, 1200);
	await page.locator('.tl-rail__link').nth(3).click();
	await settle(page, 2200);
	s = await page.evaluate(probe);
	ok(Math.round(s.p * s.n) === 3 && atRest(s) && inSync(s), `rail click to 3 ${JSON.stringify(s)}`);
	await page.keyboard.press('ArrowRight');
	await settle(page, 1800);
	s = await page.evaluate(probe);
	ok(Math.round(s.p * s.n) === 4 && inSync(s), `rail ArrowRight to 4 ${JSON.stringify(s)}`);
	ok(await page.evaluate(() => document.activeElement.dataset.tlGoto === '4'), 'focus follows to rail item 4');
	await page.keyboard.press('Home');
	await settle(page, 2400);
	s = await page.evaluate(probe);
	ok(Math.round(s.p * s.n) === 0 && inSync(s), `rail Home to 0 ${JSON.stringify(s)}`);
	await page.keyboard.press('End');
	await settle(page, 2400);
	s = await page.evaluate(probe);
	ok(Math.round(s.p * s.n) === 5 && inSync(s), `rail End to 5 ${JSON.stringify(s)}`);

	// "Walk through a visit" jumps to the kitchen (desktop only; hidden on mobile).
	if (!vp.mobile) {
		await page.evaluate((y) => scrollTo(0, y), posOf(0));
		await settle(page, 1200);
		await page.locator('.tl-step--arrival .tl-link').click();
		await settle(page, 1800);
		s = await page.evaluate(probe);
		ok(Math.round(s.p * s.n) === 1 && inSync(s), `"Walk through a visit" goes to 1 ${JSON.stringify(s)}`);
	}

	// Grain lives outside the camera: no transform, fixed tile size.
	const grain = await page.evaluate(() => {
		const cs = getComputedStyle(document.querySelector('.tl-stage'), '::after');
		return { t: cs.transform, size: cs.backgroundSize, inWorld: !!document.querySelector('#tl-world .tl-stage') };
	});
	ok(grain.t === 'none' && grain.size === '160px 160px' && !grain.inWorld, `grain not scaled ${JSON.stringify(grain)}`);

	ok(errors.length === 0, `no console errors ${JSON.stringify(errors)}`);
	await ctx.close();
}

// Reduced motion: a static, readable sequence.
for (const vp of [VIEWPORTS[0], VIEWPORTS[3]]) {
	console.log(`\n[reduced motion, ${vp.name}]`);
	const ctx = await browser.newContext({ viewport: { width: vp.w, height: vp.h }, reducedMotion: 'reduce', isMobile: !!vp.mobile });
	const page = await ctx.newPage();
	const errors = [];
	page.on('pageerror', (e) => errors.push(e.message));
	page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
	await page.goto(url, { waitUntil: 'networkidle' });
	await page.mouse.move(3, 3); // An interaction must not load the story either.
	await settle(page, 800);
	const r = await page.evaluate(() => ({
		on: document.documentElement.classList.contains('tl-on'),
		gsap: !!window.gsap,
		triggers: window.ScrollTrigger ? ScrollTrigger.getAll().length : 0,
		visible: [...document.querySelectorAll('.tl-step')].every((s) => getComputedStyle(s).visibility === 'visible' && +getComputedStyle(s).opacity === 1),
		crops: [...document.querySelectorAll('.tl-crop')].filter((c) => c.getBoundingClientRect().height > 100).length,
		ticks: [...document.querySelectorAll('.tl-task__tick path')].every((p) => getComputedStyle(p).strokeDashoffset === '0px'),
		overflow: document.documentElement.scrollWidth - innerWidth,
		viewBox: document.querySelector('.tl-svg').getAttribute('viewBox'),
	}));
	ok(!r.on && !r.gsap && r.triggers === 0, `no pin, no GSAP, no scroll triggers ${JSON.stringify(r)}`);
	ok(r.visible && r.crops === 5 && r.ticks && r.viewBox, `all steps, crops and ticks shown ${JSON.stringify(r)}`);
	ok(r.overflow <= 0, 'no horizontal overflow');
	ok(errors.length === 0, `no console errors ${JSON.stringify(errors)}`);
	await page.screenshot({ path: `shots/reduced-${vp.mobile ? 'mobile' : 'desktop'}.png`, fullPage: true });
	await ctx.close();
}

// No JavaScript: everything is still readable.
for (const vp of [VIEWPORTS[0], VIEWPORTS[3]]) {
	console.log(`\n[no JS, ${vp.name}]`);
	const ctx = await browser.newContext({ viewport: { width: vp.w, height: vp.h }, javaScriptEnabled: false });
	const page = await ctx.newPage();
	await page.goto(url, { waitUntil: 'networkidle' });
	const r = await page.evaluate(() => 0); // evaluate still runs in the page with JS disabled for page scripts
	const visible = await page.locator('.tl-step').evaluateAll((els) => els.every((s) => getComputedStyle(s).visibility === 'visible'));
	const crops = await page.locator('.tl-crop svg').evaluateAll((els) => els.filter((e) => e.getBoundingClientRect().height > 100).length);
	const overflow = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
	const tasks = await page.locator('.tl-task').count();
	ok(r === 0 && visible && crops === 5 && tasks === 17, `all steps, crops and 17 tasks readable (visible=${visible}, crops=${crops}, tasks=${tasks})`);
	ok(overflow <= 0, `no horizontal overflow (${overflow})`);
	ok(await page.evaluate(() => document.documentElement.classList.contains('no-js')), 'html keeps no-js');
	await page.screenshot({ path: `shots/nojs-${vp.mobile ? 'mobile' : 'desktop'}.png`, fullPage: true });
	await ctx.close();
}

await browser.close();
console.log(`\n${passes} passed, ${failures} failed`);
process.exit(failures ? 1 : 0);
