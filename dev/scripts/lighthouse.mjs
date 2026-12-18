// Run Lighthouse (all categories, including Agentic Browsing) against a URL.
// Usage: node scripts/lighthouse.mjs [url] [--desktop] [--out=dir]
// Chrome is launched through Playwright: a chrome-launcher Chrome on Windows was seen
// reporting brotli/gzip responses as uncompressed, which skews the simulated metrics.
import fs from 'node:fs';
import path from 'node:path';
import lighthouse from 'lighthouse';
import { chromium } from 'playwright';
import desktopConfig from 'lighthouse/core/config/desktop-config.js';

const args = process.argv.slice(2);
const url = args.find((a) => !a.startsWith('--')) || 'http://tagalinis.test/';
const desktop = args.includes('--desktop');
const outArg = args.find((a) => a.startsWith('--out='));
const outDir = outArg ? outArg.slice(6) : path.resolve('lighthouse-reports');

const port = 9300 + Math.floor(Math.random() * 600);
const browser = await chromium.launch({
	args: [`--remote-debugging-port=${port}`, '--ignore-certificate-errors', ...(process.env.LH_FLAGS ? process.env.LH_FLAGS.split(' ') : [])],
});

try {
	const config = desktop ? desktopConfig : undefined;
	const { lhr, report } = await lighthouse(
		url,
		{ port, output: 'html', logLevel: 'error', blockedUrlPatterns: process.env.LH_BLOCK ? process.env.LH_BLOCK.split(',') : [] },
		config
	);

	fs.mkdirSync(outDir, { recursive: true });
	const name = desktop ? 'desktop' : 'mobile';
	fs.writeFileSync(path.join(outDir, `${name}.html`), report);
	fs.writeFileSync(path.join(outDir, `${name}.json`), JSON.stringify(lhr, null, 1));

	console.log(`\n${name.toUpperCase()} ${url}`);
	for (const cat of Object.values(lhr.categories)) {
		const refs = cat.auditRefs.filter((r) => r.weight > 0);
		const failing = refs.filter((r) => {
			const s = lhr.audits[r.id].score;
			return s !== null && s < 1;
		});
		const score =
			cat.id === 'agentic-browsing'
				? `${refs.length - failing.length}/${refs.filter((r) => lhr.audits[r.id].score !== null).length}`
				: Math.round(cat.score * 100);
		console.log(`  ${cat.title.padEnd(22)} ${score}`);
		for (const r of failing) {
			const a = lhr.audits[r.id];
			console.log(`    ✗ ${r.id} (${a.score}) ${a.displayValue || ''}`);
		}
	}
	// Non-weighted audits that still fail are worth seeing too.
	const notes = Object.values(lhr.audits).filter(
		(a) => a.score !== null && a.score < 0.9 && a.scoreDisplayMode !== 'informative' && a.scoreDisplayMode !== 'manual'
	);
	if (notes.length) {
		console.log('  other flagged audits:');
		for (const a of notes) console.log(`    · ${a.id} (${a.score}) ${a.displayValue || ''}`);
	}
} finally {
	await browser.close();
}
