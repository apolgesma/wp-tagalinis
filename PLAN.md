# TagaLinis — Homepage Build Plan

Act as an award-winning creative director, senior WordPress developer, UI/UX designer,
conversion-focused web designer and frontend engineer.

## Project
- INDUSTRY: Home Cleaners
- BUSINESS NAME: TagaLinis
- LOCATION / TARGET MARKET: New York, United States
- PRIMARY CONVERSION: Book a service
- CALCULATOR IDEA (if relevant):

Goal: a realistic, polished homepage that shows what I can build for businesses in this
industry. It must look like a real business's website, never a generic AI-generated
WordPress theme or a portfolio template.

## Phase 1: Art direction (no code)
Analyse the industry and propose three radically different art directions. For each:
visual identity, typography, colour palette, hero composition, a signature scroll-driven
experience, interactive elements and conversion strategy. Use TimBrik-style scroll
storytelling as inspiration for the narrative, not as a visual template.
Recommend one and explain why. **Stop and wait for my choice.**

## Phase 2: Signature scroll experience (build this first)
Implement the chosen direction's signature experience before any other section.
It is the most important part of the site.
- GSAP ScrollTrigger (plus SplitText if useful); pin the scene; text and visuals change in
  sync through several distinct states, with animated transitions between them.
- Visuals: designed SVG illustrations, layered images or Three.js. Never stock-looking
  vectors, and never ordinary fade-ins standing in for a real experience.
- It must be the hero: exactly one h1, with the opening composition designed for desktop
  and mobile separately.
- Snapping goes to the nearest state (no velocity inertia, so fast flicks don't skip
  states). Derive the current state from the timeline's own progress so text, rail and
  visual never fall out of sync. Include a rail to jump between states, and keyboard access.
- Responsive. With reduced motion, show a static, readable sequence of the states. Without
  JavaScript, everything is still readable.
- Texture/grain overlays must not scale with zoom transforms (counter-scale them).
- Test the whole scroll in a real browser (desktop, laptop, mobile): every state, fast
  flicks, reverse scrolling, scrolling past the end, no overflow, no console errors.
  Show me screenshots. **Stop for my review.**

## Phase 3: Brutally honest review
Act as a brutally honest creative director reviewing the real implementation. Look for:
generic layouts, repetitive sections, weak typography, poor hierarchy, unnecessary
gradients, unconvincing imagery, weak animation timing, unnecessary scroll effects,
inconsistent spacing and poor mobile behaviour. Prioritise the five biggest problems, then
fix them in code. Don't just describe them.

## Phase 4: Remaining homepage sections, in the same style
Adapt these to the industry: navigation, services, about/founder, why choose us,
projects/gallery (or before/after), testimonials, pricing/packages, FAQ,
contact + location, footer, and a sticky contact CTA.
- Every section gets its own layout: index lists, letters, ruled lists, compare sliders,
  single large quotes, price lists with dotted leaders, sticky-heading FAQs. No repeated
  card grids, and not the same "small label + giant heading" opener on every section.
  Optionally continue the story's numbering (02, 03, …).
- One accent colour, reserved for the main conversion action.
- Interactions: animated nav, smooth anchors, expandable service rows, counters, hover
  states, a calculator if relevant, a validated request form, mobile menu, sticky CTA.
  Motion is subtle and plays once; nothing when reduced motion is on.
- Form: client-side validation with accessible errors; in WordPress it sends with
  wp_mail() (nonce, honeypot, server-side validation, whitelisted checkbox values).
  Contact fields first; fold optional preferences behind a disclosure.
- Rhythm: give sections loud / medium / quiet volumes (one dark showpiece with extra air,
  one quiet single centred column), visibly different backgrounds next to each other, and
  varied vertical padding. Headlines: avoid the "statement, *italic tail*" formula
  everywhere; keep italics for one moment.
- Imagery without photography: extend the story's illustration system (founder portrait,
  a room-by-room band, line drawings plus a reference strip such as a shade guide), and
  label it as illustration. Keep the same people/names in every drawing and caption.
- Figures: render the real numbers in the markup and never count up from 0. A half-run
  count is a false claim on screen.
- Mobile is designed, not squeezed: a compact story header with the step named on the
  rail, tab rows that swipe instead of wrapping (use `scroll-padding` with scroll snap), a
  square map crop with bigger labels, and the hero helper as a bottom sheet. A closed fixed
  sheet must be `pointer-events: none`, or it blocks taps underneath. Never put
  `overflow` on a `<fieldset>` (it clips the legend): scroll an inner row instead.

## Technical requirements
- Custom WordPress theme: PHP, HTML5, CSS3, JavaScript (GSAP allowed; vendor it, no CDN).
  Follow WordPress coding standards and the template hierarchy; reusable template parts;
  theme supports for logo, menus, featured images; Customizer for business details and
  hero copy; CPTs where useful (e.g. services, testimonials) with demo fallbacks.
- Self-host fonts (include their licences). One asset manifest used by both the theme's
  enqueue and the static renderer; load front-page-only CSS/JS only on the front page.
- Prefix or scope component classes. WordPress adds classes like `page`, `home`, `single`
  and `search` to <body>, so never style a bare `.page` etc.

## Honesty
- The business, people, reviews, prices, statistics and case images are fictional. Label
  them on the page ("sample", "illustration") and in a footer disclaimer.
- Never claim the static preview's forms or booking are connected to real services: the
  demo form must say nothing is sent or stored. robots.txt: disallow (demo).

## Quality assurance (show results, don't just claim them)
- `php -l` on every PHP file; production build that verifies links, assets, anchors and
  duplicate IDs.
- Playwright browser tests at desktop and mobile: every interaction, calculator maths,
  form validation and demo message, reduced motion, no-JS, no horizontal overflow, no
  console errors.
- Render the theme through a real local WordPress (front page, search, 404) and check for
  PHP warnings.
- Take screenshots and actually look at them: fix what looks wrong, not just what fails.

## Deliverables
Theme source, static preview, README (features, structure, install, GitHub, what needs a
plugin/backend, QA results, what was not verified, screenshots, licences), screenshots,
and the theme's screenshot.png.
