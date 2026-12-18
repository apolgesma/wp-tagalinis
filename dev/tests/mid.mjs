// Frames mid-transition, to judge the motion itself.
import { chromium } from 'playwright';
const [w, h, tag] = [+process.argv[2] || 1440, +process.argv[3] || 900, process.argv[4] || 'mid'];
const at = (process.argv[5] || '0.35,0.6,1.5,2.6,4.4,4.7').split(',').map(Number);
const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: w, height: h }, deviceScaleFactor: 1 });
await p.goto('http://tagalinis.test/', { waitUntil: 'networkidle' }); await p.mouse.move(3, 3); await p.waitForFunction(() => !document.documentElement.classList.contains('tl-on') || document.querySelector('.tl-live'), null, { timeout: 10000 }); // the story loads on the first interaction await p.waitForTimeout(1800);
for (const v of at) {
  // Drive the timeline directly (no snap) to freeze a mid-transition frame.
  await p.evaluate((v) => { const st = ScrollTrigger.getAll()[0]; st.disable(false); st.animation.progress(v / 5); }, v);
  await p.waitForTimeout(250);
  await p.screenshot({ path: `shots/${tag}-${v}.png` });
}
await b.close();
