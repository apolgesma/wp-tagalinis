# TagaLinis: a homepage for a fictional NYC home-cleaning business

A demo WordPress theme and a static preview of the same pages. **TagaLinis is fictional.** The business, founder, crew, reviews, prices, figures, addresses and drawings are all samples. Every piece of sample content is labelled on the page, and the footer carries a disclaimer. The phone number is in the 555 fiction range, and the email uses the reserved `.example` domain. `robots.txt` disallows everything, and every page sends `noindex, nofollow`.

The main conversion is **booking a clean**. The cobalt accent (`#2446D6`) is used only for booking and quote actions.

### Palette

| Token | Hex | Use |
|---|---|---|
| `--tl-paper` | `#EEF2EE` | cool sage page ground |
| `--tl-paper-2` | `#DDE6E0` | eucalyptus section ground |
| `--tl-floor` | `#F8FAF7` | quiet sections, cards, plan floors |
| `--tl-ink` | `#10211C` | text and walls |
| `--tl-ink-2` | `#44574F` | secondary text |
| `--tl-plan` | `#2B5E47` | plan lines, labels, crew uniforms |
| `--tl-rule` | `#C2CFC7` | rules |
| `--tl-night` | `#0D1F19` | bottle-green showpiece and footer |
| `--tl-accent` | `#2446D6` | booking and quote actions only (hover `#1A32A3`) |
| reviews ground | `#F1ECC4` | butter yellow |
| grime shade card | `#EFEBE2` to `#7F6E50` | kept warm, so dirt reads as dirt against the cool grounds |

![Hero](screenshots/desktop-01-hero.png)

## What is on the homepage

| # | Section | Layout | Ground |
|---|---|---|---|
| 00–05 | **The visit**: a pinned, scroll-driven floor-plan story (keys → kitchen → bath → living → bedroom → 6:15 pm, you come home) | Text left, drawing right; bottom sheet on mobile | sage → dusk |
| 06 | **Price your apartment**: a calculator with a live plan, receipt and total | Form left, sticky quote sheet right | eucalyptus |
| 07 | **What we clean**: an index of expandable service rows | Giant outlined number and a full-width ruled index | sage |
| 08 | **Before / after**: drag-to-compare line drawings and a shade-card reading | Dark showpiece with extra air, tabs and a slider | bottle green |
| 09 | **Why us**: a band of room sheets, then a spec sheet of figures | Horizontal sheet band, then large figure rows | eucalyptus |
| 10 | **About**: the founder's letter | The one quiet, single centred column | floor |
| 11 | **Reviews**: one large quote, chosen by name | Side title, name tabs, big quote | butter yellow |
| 12 | **Price list**: a printed menu with dotted leaders | A centred, double-ruled card | sage |
| 13 | **FAQ** | Sticky title left, questions right | eucalyptus |
| 14 | **Book a clean**: a validated request form, contact details and a coverage map | Form left, contact and map right | floor |
| — | **Footer**: large wordmark, contact, hours, areas, navigation, disclaimer and credits | Three columns | bottle green |
| — | **Sticky CTA**: a floating "Book a clean" on desktop; on mobile a bottom bar with a quick-quote sheet | — | — |

### Interactions

- **Header:**
  - The primary navigation has an animated active bar driven by scroll spy.
  - Anchor links scroll smoothly and land the section just under the fixed header, then move focus to it.
  - The mobile menu traps focus, closes on Esc, and returns focus to the button.
- **Story:** pinned and scrubbed with GSAP ScrollTrigger.
  - It snaps to the nearest state, and the rail is clickable and keyboard-operable.
  - Without JavaScript, or with reduced motion, it becomes a static illustrated sequence.
- **Calculator:**
  - It works from one pricing model (`tagalinis_pricing()`), which is printed as JSON for the script and also drives the price list and the form whitelists.
  - Move-outs lock the frequency to one-time and restore your choice afterwards.
  - "Book this clean" prefills the booking form.
- **Services:** native `<details>` elements with a height animation (instant with reduced motion). "Price this for my apartment" sets the calculator's clean type.
- **Before / after:**
  - Accessible tabs: arrow keys, Home and End, with a swipeable row on mobile using scroll-snap and scroll-padding.
  - A compare slider built on an invisible range input, so keyboard, mouse and touch all work. The shade-card marker follows the slider.
  - Without JS, before and after are shown side by side.
- **Reviews:** name tabs. Without JS, every quote is listed.
- **Booking form:**
  - Contact fields come first. Optional preferences sit behind a "More about your home" disclosure.
  - Client-side validation shows inline errors (`aria-invalid` plus `aria-describedby`) and an error summary that takes focus, with links to each field.
  - The days row scrolls inside an inner row; the fieldset never scrolls.
- **Sticky CTA:**
  - It appears after the story and hides while the calculator, the form or the footer is on screen.
  - On mobile, "Quick quote" opens a bottom-sheet dialog. Focus is trapped, and Esc or a backdrop tap closes it. The closed sheet is `pointer-events: none` and `visibility: hidden`.
- **Reveals:** rows rise once as they enter the viewport. There are none with reduced motion, and none for content already on screen at load.
- **Figures:** every figure is real text in the markup. Nothing counts up from 0.

## Structure

```
wp-content/themes/tagalinis/
├── style.css                theme header
├── functions.php            loads inc/*
├── front-page.php           story + sections, in order
├── header.php, footer.php   header, nav, mobile menu / footer, sticky CTA (front page only)
├── index.php, page.php, search.php, 404.php
├── screenshot.png           1200×900
├── inc/
│   ├── setup.php            theme supports, menus, robots.txt + noindex, title
│   ├── assets.php           enqueues from assets/manifest.json; front-only files on the front page only
│   ├── template-tags.php    small helpers (anchor links, money, sample tag)
│   ├── content-data.php     business details, the pricing model, demo services/reviews/FAQ, form whitelists
│   ├── cpt.php              Service and Review post types, with demo fallbacks
│   ├── customizer.php       phone, email, base, hours, form recipient, hero copy
│   ├── form.php             booking request handler (wp_mail, nonce, honeypot, validation)
│   ├── drawings.php         before/after line drawings and the shade card
│   └── story-data.php       story states, walls, people paths
├── template-parts/story/    plan.php (the floor-plan SVG), story.php
├── template-parts/sections/ quote, services, results, why, founder, reviews, pricing, faq, book, map, sticky
└── assets/
    ├── manifest.json        the single asset list, shared with the static renderer
    ├── css/                 base.css (all pages), story.css + sections.css (front page)
    ├── js/                  main.js (all pages), story.js + sections.js (front page)
    ├── fonts/               self-hosted woff2 + OFL licences
    └── vendor/gsap/         GSAP 3.15.1 + licence

dev/                         tooling (not part of the theme)
├── scripts/vendor.mjs       copies GSAP and the fonts (with licences) into the theme
├── scripts/build.mjs        renders and verifies the static preview into dist/
├── scripts/serve.mjs        tiny local server for dist/
├── scripts/deliverable-shots.mjs
├── static/render.php        runs the real theme templates with minimal WP stubs
├── mu-plugins/              dev-only mail logger (see below)
└── tests/                   story, sections, pages and the full runner (run.mjs)

dist/                        static preview output (index.html, 404.html, assets/, robots.txt)
screenshots/                 deliverable screenshots
```

All classes carry the `tl-` prefix. No styles target bare element classes such as `.page`.

## Install

### WordPress theme

1. Copy `wp-content/themes/tagalinis` into your site's `wp-content/themes/` folder. WordPress 6.4 or later and PHP 8.0 or later are needed; this was tested on WordPress 7.1.5 with PHP 8.3.
2. Activate **TagaLinis** under Appearance → Themes.
3. Settings → Reading: either "Your latest posts" or a static front page. `front-page.php` renders the homepage in both cases.
4. Appearance → Customize → **TagaLinis business**: set the phone, email, base, hours, the address that receives booking requests (defaults to the admin email) and, optionally, the hero copy.
5. Optional: add **Services** and **Reviews** under their admin menus. When at least one is published, it replaces the demo set, and the "Sample" labels disappear for that section.
6. Optional: assign menus to **Primary navigation** and **Footer navigation**. Without menus, the theme uses its own section links.

### Static preview

```
cd dev
npm install
npm run vendor          # only if assets/vendor or assets/fonts are missing
node scripts/build.mjs  # writes ../dist and verifies it
node scripts/serve.mjs  # http://127.0.0.1:4173/
```

`dist/` can be hosted on any static host. `404.html` uses root-based links, because static hosts serve it at any URL. If the site lives under a sub-path, build with `TL_BASE=/your-path/ node scripts/build.mjs`.

### GitHub

The repository should hold `wp-content/themes/tagalinis`, `dev/` (without `node_modules`), `screenshots/`, `PLAN.md` and this README. Leave out WordPress core, `wp-config.php`, `dist/` (a build output) and `wp-content/tl-mail.log`. A minimal `.gitignore`:

```
/*
!/wp-content/
/wp-content/*
!/wp-content/themes/
/wp-content/themes/*
!/wp-content/themes/tagalinis/
!/dev/
/dev/node_modules/
/dev/shots/
!/screenshots/
!/PLAN.md
!/README.md
!/.gitignore
```

To publish the static preview on GitHub Pages, build with the right `TL_BASE` and push `dist/` to a `gh-pages` branch, or upload it as a Pages artifact.

## What needs a plugin or a backend

- **Sending email.** The form uses `wp_mail()`. On most hosts this needs an SMTP plugin, such as WP Mail SMTP or a transactional email service, or mail may not arrive. Nothing is stored in the database.
- **Real booking.** The form sends a *request*. Scheduling, payments, reminders and a customer database need a booking system (an appointments plugin or an external service).
- **Spam protection beyond the honeypot.** For a live site, add a CAPTCHA or a service like Akismet or Turnstile, plus rate limiting.
- **Real reviews.** The review post type is for testimonials the business has permission to publish. Ratings from Google or Yelp need their APIs or an embed plugin.
- **The static preview has no backend.** Its form validates but says plainly that nothing is sent or stored, and search is disabled.
- **The dev mail logger** (`dev/mu-plugins/tagalinis-dev-mail-log.php`) short-circuits `wp_mail()` and writes each message to `wp-content/tl-mail.log`. It exists only so the form can be tested on a machine without a mail server. **Never install it on a live site.**

## Booking form (WordPress)

The form posts to `admin-post.php` (`action=tagalinis_request`), so it works without JavaScript.

- **Nonce** (`_tl_nonce`). If the check fails, the visitor sees "This form expired…" and nothing is sent.
- **Honeypot** (`tl_company`, positioned off-screen). If it is filled in, the server pretends success and sends nothing.
- **Server-side validation mirrors the client rules:**
  - Name: 2–80 characters.
  - Email: a valid address.
  - Phone: optional, but if given it must be a 10-digit US number.
  - ZIP: 5 digits.
  - Type of clean: required and whitelisted.
  - Date: optional, but not in the past.
  - Notes: up to 600 characters.
- **Checkbox and select values** are whitelisted against `tagalinis_form_options()`, so unknown values are dropped.
- **After posting,** the result (errors and sanitized values, or the send status) is kept in a 10-minute transient and shown after a redirect back to `#book`. Errors are rendered by the server with `aria-invalid`, linked messages and a summary.

## QA

Run everything with `cd dev && npm test`. It needs Laragon serving `http://tagalinis.test/`, plus the dev mail logger for the end-to-end form test.

Last full run (5 December 2026, Windows, Chromium 1.65 through Playwright, WordPress 7.1.5, PHP 8.3), with no failures:

| Check | Result |
|---|---|
| `php -l` on every PHP file (theme, renderer, mu-plugin) | 32 files OK |
| Static build: links, assets, anchors, CSS `url()` references, duplicate IDs, one `h1`, `noindex`, disclaimer | verified |
| Scroll story, WordPress: 5 viewports, every state, snapping, fast flicks, reverse scrolling, rail click and keys, grain, reduced motion, no-JS | 197 / 197 |
| Sections, WordPress: desktop 1440×900 and mobile 390×844 | 174 / 174 |
| Inner pages, WordPress: search, 404, widths 320/768/1024/1280, menu back to homepage sections | 34 / 34 |
| Scroll story, static preview | 197 / 197 |
| Sections, static preview (demo form) | 163 / 163 |
| Inner pages, static preview | 26 / 26 |

The sections suite covers these areas:
- **Navigation:** nav and anchors land under the header; the active bar; the mobile menu (focus, Esc, links).
- **Calculator:** all 144 size × bathroom × type × frequency combinations, plus add-ons, checked against an independent implementation of the pricing rules; the UI totals, receipt, time and plan; the move-out frequency lock; the price list matches the calculator.
- **Prefill:** from the calculator and from the quick quote.
- **Section widgets:** service accordions and the "price this" link; the case tabs, including arrow, Home and End keys; the compare slider by keyboard and by drag, with the shade reading; the review tabs; the FAQ by mouse and keyboard.
- **Sticky CTA:** shown and hidden at the right places. On mobile, the quick-quote sheet: open, focus, Esc, backdrop, totals, "Book this", and the closed sheet's `pointer-events: none`.
- **Mobile layout:** the days row scrolls while its fieldset does not; square map on mobile, wide map on desktop.
- **Form:** validation for empty fields, bad phone, short ZIP and past date; the summary and its links; `aria-invalid` and `aria-describedby`.
- **End-to-end submission:**
  - WordPress: redirect, success message, and the mail captured with Reply-To.
  - Static: "Demo only: nothing was sent or stored."
- **Every viewport:** no console errors and no horizontal overflow.
- **Reduced motion:** no reveals, instant accordions and anchors, no sticky transition.
- **No JS:** all cases and reviews visible, before and after side by side, native `<details>`, native form validation, nonce and honeypot present, and the menu button links to the footer navigation.

Server tests (`fetch` against `admin-post.php`):
- A bad nonce is rejected and sends nothing.
- The honeypot fakes success and sends nothing.
- Server validation errors render with the entered values kept and `aria-invalid` set.
- A valid request sends mail.
- Unknown checkbox values are dropped.
- Script in the name field is escaped.

In WordPress with `WP_DEBUG` and `WP_DEBUG_LOG` on, the front page and search returned 200, an unknown URL returned 404, and no `debug.log` was written (no PHP warnings or notices).

### Not verified

- **Browsers.** Only Chromium was tested, through Playwright. Safari and Firefox were not, which matters for `:has()`, `color-mix()`, `backdrop-filter` and SVG `<use>` with inherited custom properties. Real iOS and Android devices were not tested either; mobile was emulated at 390×844 with touch.
- **Screen readers.** The structure was checked in code (labels, roles, `aria-*`, focus order, focus traps), but no screen reader was run.
- **Real email delivery.** Mail was captured by the dev logger, not sent through SMTP.
- **WordPress features beyond the defaults.** Custom menus, a custom logo, published Service and Review posts, translations and the Customizer preview were not exercised in the browser.
- **Performance budgets and Lighthouse scores** were not measured. The page loads about 470 KB of theme assets, uncompressed, including fonts and GSAP.
- **Real-world accuracy.** The map is schematic and not to scale. The prices, times and policies are samples.

## Screenshots

| Desktop | Mobile |
|---|---|
| ![Story, bath](screenshots/desktop-02-story-bath.png) | ![Menu](screenshots/mobile-02-menu.png) |
| ![Calculator](screenshots/desktop-03-quote.png) | ![Calculator](screenshots/mobile-03-quote.png) |
| ![Before / after](screenshots/desktop-05-before-after.png) | ![Before / after](screenshots/mobile-04-before-after.png) |
| ![Price list](screenshots/desktop-09-prices.png) | ![Quick quote](screenshots/mobile-07-quick-quote.png) |
| ![Book](screenshots/desktop-11-book.png) | ![Book](screenshots/mobile-06-book.png) |

All the screenshots are in [`screenshots/`](screenshots/).

## Licences

- **Theme code:** GPL-2.0-or-later, as WordPress themes require.
- **GSAP 3.15.1** (gsap, ScrollTrigger, ScrollToPlugin): the GSAP "no charge" standard licence. See `assets/vendor/gsap/LICENSE.md`.
- **Schibsted Grotesk** (variable) and **IBM Plex Mono** (400, 500): SIL Open Font License 1.1, with the licence files beside the fonts in `assets/fonts/`. They are self-hosted, so the fonts make no third-party requests.
- **Drawings** (floor plan, people, case drawings, portrait, map and signature) were made for this demo as inline SVG.
