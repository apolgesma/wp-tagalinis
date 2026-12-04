// Copies third-party runtime assets (GSAP, fonts) and their licences into the theme.
// Run: npm run vendor
import { cpSync, mkdirSync, writeFileSync, readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const nm = join(here, '..', 'node_modules');
const theme = join(here, '..', '..', 'wp-content', 'themes', 'tagalinis', 'assets');

const copy = (from, to) => {
	mkdirSync(dirname(to), { recursive: true });
	cpSync(from, to);
	console.log('copied', to.replace(theme, 'assets'));
};

// GSAP (standard "no charge" licence).
const gsapVersion = JSON.parse(readFileSync(join(nm, 'gsap', 'package.json'), 'utf8')).version;
for (const f of ['gsap.min.js', 'ScrollTrigger.min.js', 'ScrollToPlugin.min.js']) {
	copy(join(nm, 'gsap', 'dist', f), join(theme, 'vendor', 'gsap', f));
}
writeFileSync(
	join(theme, 'vendor', 'gsap', 'LICENSE.md'),
	`# GSAP ${gsapVersion}\n\nGSAP by GreenSock (Webflow) is used under GreenSock's standard "no charge" licence:\nhttps://gsap.com/standard-license\n\nFiles: gsap.min.js, ScrollTrigger.min.js, ScrollToPlugin.min.js (unmodified, from the gsap npm package).\n`
);

// Fonts (SIL Open Font License 1.1).
copy(
	join(nm, '@fontsource-variable', 'schibsted-grotesk', 'files', 'schibsted-grotesk-latin-wght-normal.woff2'),
	join(theme, 'fonts', 'schibsted-grotesk', 'schibsted-grotesk-latin-wght-normal.woff2')
);
copy(join(nm, '@fontsource-variable', 'schibsted-grotesk', 'LICENSE'), join(theme, 'fonts', 'schibsted-grotesk', 'OFL.txt'));
for (const w of ['400', '500']) {
	copy(
		join(nm, '@fontsource', 'ibm-plex-mono', 'files', `ibm-plex-mono-latin-${w}-normal.woff2`),
		join(theme, 'fonts', 'ibm-plex-mono', `ibm-plex-mono-latin-${w}-normal.woff2`)
	);
}
copy(join(nm, '@fontsource', 'ibm-plex-mono', 'LICENSE'), join(theme, 'fonts', 'ibm-plex-mono', 'OFL.txt'));
