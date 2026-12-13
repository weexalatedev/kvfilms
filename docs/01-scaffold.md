# Phase 1: theme and plugin scaffold

Status: built and checked locally. Waiting for approval before Phase 2.

## What was built

**Theme** `wp-content/themes/kvfilms`

- `style.css`, `functions.php` and `inc/`:
  - setup: supports, four menus, five image sizes, page colour theme as a body class
  - helpers: field getters with fallbacks, button, link, SVG and image renderers
  - nav walker
  - template tags
  - enqueue: cascade order, deferred footer scripts, font preload, favicon fallback
  - Elementor font group and widget autoloader
  - small hardening, performance and CF7 hooks
- Templates:
  - `header.php`, `footer.php`
  - `front-page.php`, `page.php`, `home.php`, `single.php`, `single-project.php`
  - `archive.php`, `search.php`, `searchform.php`, `404.php`, `index.php`
- Template parts:
  - nav, footer, newsletter
  - transition, loader, cursor
  - social links, news card
  - page content, list, empty state
- CSS:
  - generated Webflow port (`tokens`, `webflow`, `base`, `header`, `footer`, `components/*`, `widgets/*`, `templates/*`)
  - hand-written `main.css`
- JS (vanilla, no jQuery):
  - `head.js`
  - `main.js`: Lenis, button character stagger, text reveal, page load, loader, page transition, `kvf:pageload` event for widgets
  - `header.js`: mobile menu with focus handling, hide on scroll
  - `components/cursor.js`
- Fonts, GSAP 3.15.0 and Lenis 1.2.3 as local files, KV brand SVGs, `screenshot.png`, `languages/kvfilms.pot`.

**Plugin** `wp-content/plugins/kvfilms-core`

- Post types:
  - `project`: public, `/work/{slug}`, no archive
  - `testimonial` and `team_member`: admin only
- Taxonomy `project_category` with the six default terms added on activation.
- `acf-json/` load and save paths.
- Site Settings options page `kvf-settings` (needs SCF).
- Notice when SCF is missing.

**Tooling**

- `composer.json` (WordPress 7.2, WP-CLI, WPCS 3, PHPCompatibilityWP, SQLite drop-in)
- `phpcs.xml.dist`
- `scripts/dev/setup-local.sh`, `serve.sh`, `router.php`
- `README.md`

## Checks run

| Check | Result |
|---|---|
| PHPCS, WordPress standard, theme and plugin | Pass: 0 errors, 0 warnings |
| All templates under `WP_DEBUG` (front page, 4 pages, project, post, search, 404) | Pass: correct status codes, `debug.log` empty |
| Browser, desktop 1440 and mobile 390: console errors, failed requests, page shown after load | Pass: 18 of 18 |
| Mobile menu: opens, `aria-expanded`, focus moves in, Escape closes | Pass |
| Reduced motion: no loader, no hidden page | Pass |
| JavaScript off: page visible | Pass |
| Theme activates with Elementor, SCF and CF7 absent | Pass |
| Theme activates with Elementor, SCF and CF7 active | Not run: wordpress.org is blocked from this environment |

## Fixes found while checking

- The CSS port folded repeated `@media` blocks into the first one, which put tablet rules ahead of the base rules they override (the mobile menu button was hidden). Each block now keeps its own place; the port script and generated files are updated.
- The clone's cursor CSS has a stray `)` that stops the cursor from ever showing. Corrected in `main.css`; the generated file is left as ported.
- The clone set button styles through `w-variant-*` classes. `kvf_button()` now prints them; style `blue|red|outlined` and size `main|thin|large`.
