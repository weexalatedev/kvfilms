# KV Films: Static site to WordPress + Elementor (free): Phase 0 audit

Status: **Phase 0 delivered, waiting for approval.** No theme or plugin code has been written.

| | |
|---|---|
| Source audited | The KV Films site in `kvfilms/` (Next.js app that renders the Webflow export). Pages live as HTML strings in `kvfilms/site-content/*.ts`; styles, fonts, scripts and images in `kvfilms/public/site/` and `kvfilms/public/images/`. |
| Not audited | `paragon.zip` and `www.paragonproductions.co-static-export.zip` (two identical copies of the original Paragon Productions export). Out of scope, as you asked. |
| Companion files | `docs/mapping-table.md` and `.csv` (127 rows), `docs/seed-content.json` (all clone content as structured data), `docs/assets-inventory.csv` (102 master images) |
| Reproduce | `python3 scripts/audit/extract_clone.py` then `python3 scripts/audit/build_mapping.py` (needs `beautifulsoup4`) |

## Placeholders (proposed, please confirm: Q1)

| Placeholder | Proposed value | Basis |
|---|---|---|
| [Your Brand Name] | KV Films | `kvfilms/lib/data.ts` |
| [brand-slug] | `kvfilms` | repo name |
| [prefix] | `kvf` | short, unused by WordPress core or the planned plugins |
| [Agency Name] | WeExalate | ASSUMPTION: from the prompt byline |
| [Client Domain] | `www.kvfilms.in` | `lib/siteMetadata.ts`, `data-wf-domain` |
| [Staging URL] | unknown | Q16 |
| [Admin Email] | `hello@kvfilms.in`? | ASSUMPTION: general inquiries address on the contact page |
| [CRM Webhook URL] | none | Q6 |

---

## 0.1 Page inventory

| # | Clone source | URL | Purpose | WordPress equivalent |
|---|---|---|---|---|
| P1 | `site-content/home.ts` | `/` | Home | Front page, built in Elementor (`front-page.php` prints `the_content()`) |
| P2 | `site-content/work.ts` | `/work` | Work listing (hero tabs, index/grid list, CTA) | Page "Work" built in Elementor with query widgets. **Not** a CPT archive (`has_archive` false), so the designed page owns `/work` (Q10). |
| P3 | `lib/projectPage.ts` (Next.js-only, not in the export) | `/work/{slug}` | Project single | `single-project.php` (theme PHP), same layout as today |
| P4 | `site-content/why.ts` | `/why` | Who We Are | Page built in Elementor |
| P5 | `site-content/news.ts` | `/news` | News list | Posts page, rendered by `home.php` with the clone's markup (Q11) |
| P6 | none | `/news/{slug}` | News single | **Missing in the clone.** Cards link to `/news`. `single.php` needs a design (Q9). |
| P7 | `site-content/contact.ts` | `/contact` | Contact and team directory | Page built in Elementor |
| P8 | none | — | 404 | `404.php`, **no design in the clone** (Q9) |
| P9 | none | `/?s=` | Search | `search.php`, no design; the clone has no search UI (Q9) |
| P10 | none | — | Privacy policy, legal | **None exist.** The newsletter collects emails, so a privacy page is needed (Q9) |
| P11 | `app/(payload)/*` | `/admin` | Payload CMS admin | Replaced by WP Admin |

Body colour theme per page (from `app/*/layout.tsx`): `u-theme-invert` (dark) on Home, Work, Why; `u-theme-light` on News and Contact. In WordPress this becomes the `kvf_page_theme` page field.

## 0.2 Section inventory

Global sections are theme template-parts (header, footer and overlays sit outside Elementor). Page sections are one top-level Elementor Container each, holding one custom widget.

| ID | Section | Clone class | Type | Rendered by |
|---|---|---|---|---|
| GL-01 | Header: desktop nav, CTA, mobile menu with marquee and socials, skip link | `nav_wrap` | global | `template-parts/header/*` |
| GL-02 | Page transition overlay | `transition_wrap` | global | `template-parts/global/transition.php` |
| GL-03 | Loading screen (first visit per session; quicker after that) | `loading_wrap` | global, front page only | `template-parts/global/loader.php` |
| GL-04 | Custom floating cursor | `floating-elements_wrap` | global (Home, News, Contact) | `template-parts/global/cursor.php` |
| GL-05 | Footer: menu, socials, heading, CTA, newsletter, copyright | `footer_wrap` | global | `template-parts/footer/*` |
| GL-06 | Illustration band (decorative SVG) | `illustration_wrap` | reused (Home, Why) | widget `kvf-illustration-band` |
| HOME-01 | Hero: video background, H1, wordmark, button | `home-hero_wrap` | unique | `kvf-home-hero` |
| HOME-02 | What We Do: 3-card services accordion | `home-services_wrap` | unique | `kvf-services-accordion` |
| HOME-03 | Featured work: 5 cards with hover video | `featured-work_wrap` | unique (card reused on Work) | `kvf-featured-work` |
| HOME-04 | Illustration band | GL-06 | reused | `kvf-illustration-band` |
| HOME-05 | Pillars: 3 cards and button | `home-pilars_wrap` | unique (card reused on Why) | `kvf-pillars` |
| HOME-06 | Gallery: 15 images in parallax columns | `home-gallery_wrap` | unique | `kvf-gallery-parallax` |
| HOME-07 | Studio updates: 3 latest news | `home-news_wrap` | unique | `kvf-news-latest` |
| HOME-08 | Testimonials slider (7) | `testimonial_wrap` | unique | `kvf-testimonials-slider` |
| HOME-09 | CTA with draggable stickers | `home-cta_wrap` | unique | `kvf-sticker-cta` |
| WORK-01 | Hero: 3 auto-cycling video tabs | `work-hero_wrap` | unique | `kvf-work-hero` |
| WORK-02 | Work list: Index/Grid toggle, 8 projects | `work-list_wrap` | unique | `kvf-work-list` |
| WORK-03 | CTA banner | `work-cta_wrap` | unique | `kvf-cta-banner` |
| WHY-01 | Hero with cursor image trail | `about-hero_wrap` | unique | `kvf-about-hero` |
| WHY-02 | Statement: 5 lines, scroll highlight | `about-statement_wrap` | unique | `kvf-statement` |
| WHY-03 | Two-image gallery | `about-gallery_wrap` | unique | `kvf-image-pair` |
| WHY-04 | Reasons: 4 numbered cards | `kv-reasons_wrap` | unique | `kvf-reasons` |
| WHY-05 | Illustration band | GL-06 | reused | `kvf-illustration-band` |
| WHY-06 | Philosophy: pinned horizontal scroll, 10 panels, progress % | `creative_wrap` | unique | `kvf-philosophy-scroll` |
| NEWS-01 | Hero "Latest ( n )" | `blog-hero_wrap` | unique | `home.php` part |
| NEWS-02 | News list (4) | `blog-list_wrap` | unique | `home.php` part |
| CON-01 | Hero: heading, intro, general email | `contact-hero_wrap` | unique | `kvf-contact-hero` |
| CON-02 | Team directory with cursor-follow photos, socials | `contact-form_wrap` (contains **no form**) | unique | `kvf-team-directory` |
| CON-03 | Draggable image marquee | `contact-marquee_wrap` | unique | `kvf-marquee-gallery` |
| PROJ-* | Project single: hero, meta, synopsis, credits, film, gallery, next project | `project_*` | template | `single-project.php` |

Dropped, not rebuilt: `guide_wrap` (the Webflow 12-column grid overlay, plus its style-guide classes, on every page) and the `home-directors` script (no matching markup).

## 0.3 Design tokens

All tokens come from the Webflow `:root` block in `kvfilms/public/site/68be24b22b086720602bcd38/css/*.css`. Sizes are **fluid** clamps between a 20rem (320px) and a 90rem (1440px) viewport.

### Colours → Elementor Global Colors

Swatch names in the CSS no longer match their values: the rebrand changed the hex codes but kept Paragon's names ("red" is amber, "blue" is orange). The theme keeps the old variable names as aliases so the ported CSS keeps working. Elementor gets role names.

| Elementor Global Color (proposed) | Value | Clone variable | Used for |
|---|---|---|---|
| Ink (primary text, dark bg) | `#0b0c10` | `--_color---swatch--black` | text on light, background on invert pages, borders |
| Paper (light bg, text on dark) | `#f3f4f6` | `--_color---swatch--white` | light background, transition panel |
| Accent | `#d97706` | `--_color---swatch--blue` | main button background |
| Accent Bright | `#f59e0b` | `--_color---swatch--red` | "red" button, text selection on invert |
| Accent Light | `#fbbf24` | `--_color---swatch--blue-light` | highlights |
| Accent Deep | `#92400e` | `--_color---swatch--teal` | accents |
| Text Muted | `#6b7280` | `grey-500` | secondary text on light |
| Surface | `#e9eaec` | `grey-50` | secondary background, secondary text on invert |
| Grey 100 | `#d5d7db` | `grey-100` | |
| Border Light | `#c5c7cc` | `grey-300` | button hover background, tertiary background |
| Grey 400 | `#9ca3af` | `grey-400` | tertiary background on invert |
| Grey 600 | `#272930` | `grey-600` | |
| Error / Error Light | `#d32f2f` / `#ffcdd2` | system | form states |
| Success / Success Light | `#4caf50` / `#c8e6c9` | system | form states |
| Warning / Warning Light | `#ff9800` / `#fff3e0` | system | |
| Focus / Focus Light | `#2196f3` / `#bbdefb` | system | focus ring |

Also present, not tokens: `#000`, `#fff`, `#ddd`, `#222`, `#333` (Webflow base and normalize CSS, plus inline embeds). Semi-transparent borders use `color-mix(… 80%, transparent)`.

Contrast (WCAG): Ink on Paper 17.8:1; Ink on Accent (button) 6.1:1; **Text Muted on Paper 4.39:1, just under 4.5:1 for body text** (flag for Phase 10, no change without approval).

### Typography → Elementor Global Fonts

| Role | Family (CSS var) | Files in clone | Where used |
|---|---|---|---|
| Display / H1 | Review Condensed (`--font-family--secondary`) | `ReviewCondensed-Bold-Web.woff2` (700 only) | H1, display, big headings (41 references) |
| Body and H2–H6 | Roobert (`--font-family--tertiary`) | Regular, Regular Italic, SemiBold, SemiBold Italic (OTF) | body, headings (161 references) |
| Labels / eyebrows | Simplon Norm (`--font-family--quaternary`) | Bold WebS, Bold WebXL (TTF) | uppercase labels, eyebrows, meta (51 references) |
| (barely used) | Proxima Nova (`--font-family--primary`) | Thin, Light, Regular, Medium, Semibold (TTF) | 5 references; probably droppable |

Text styles (desktop 1440 → mobile 320, fluid):

| Style | Family | Size | Line height | Weight |
|---|---|---|---|---|
| Display | Review Condensed | 9.75rem → 3.75rem | 95% | 500* |
| H1 large | Review Condensed | 7rem → 3rem | 95% | 500* |
| H1 | Review Condensed | 6rem → 2.5rem | 95% | 500* |
| H2 | Roobert | 3rem → 2.25rem | 110% | 500* |
| H3 | Roobert | 2.5rem → 2rem | 110% | 500* |
| H4 | Roobert | 2rem → 1.75rem | 110% | 500* |
| H5 | Roobert | 1.75rem → 1.5rem | 110% | 500* |
| H6 | Roobert | 1.5rem → 1.25rem | 131.5% | 500* |
| Text large | Roobert | 1.25rem → 1.125rem | 131.5% | 400 |
| Text medium | Roobert | 1.125rem → 1rem | 131.5% | 400 |
| Body (main) | Roobert | 1rem → 0.875rem | 131.5% | 400 |
| Small | Roobert | 0.875rem → 0.75rem | 131.5% | 400 |
| Extra small | Roobert | 0.75rem | 131.5% | 400 |
| Mobile nav | (per component) | 5.125rem → 3rem | | |
| Directors title | | 7rem → 1.5rem | | |

\* Weight 500 is requested but no 500 face is loaded, so browsers fall back to the nearest face (Roobert 400; Review Condensed 700). The rebuild reproduces what renders, not what is declared. Letter-spacing tokens: 0, −0.01em, 0.2em.

Elementor note: the fluid `clamp()` sizes are typed into Global Fonts using Elementor's custom size unit and mirrored in `tokens.css` (ASSUMPTION, verified in Phase 2: R6).

### Spacing, layout, radius

- Max width `--max-width--main` 90rem (1440px); also large 120rem, small 80rem, extra-small 50rem, blog post 45.375rem.
- Site margin 1rem → 3rem; gutter 1rem → 1.5rem; 12-column grid.
- Space scale `space-1` … `space-12`: 0.375–0.5rem up to 5–10rem. Section padding: none, extra-small (1–1.5rem), small (1.5–3), main (2.5–5), medium (3–6.25), large (4–7.5), extra-large (5–10), page-top (6.25–12.5rem).
- Radius 0.25 / 0.5 / 0.75 / 1rem / round. Border width 0.063rem.
- Motion: the main easings are `power2.out`/`in`, `power3`, `power4.out` and `back.out(3)`; durations run from 0.3s to 2.4s (see 0.5).

### Breakpoints → Elementor

The CSS uses the Webflow defaults: `max-width: 991px` (13 blocks), `767px` (14), `479px` (8), plus one `min-width: 768px`.

| Elementor breakpoint | Value | Matches |
|---|---|---|
| Mobile | 479 | Webflow mobile portrait |
| Mobile Extra | 767 | Webflow mobile landscape |
| Tablet | 991 | Webflow tablet |
| Tablet Extra, Laptop, Widescreen | off | not used by the clone |

Desktop is anything above 991px; the fluid scale tops out at 1440px. Theme CSS keeps the same three values.

## 0.4 Assets

**Images** (full list with dimensions, size and usage in `docs/assets-inventory.csv`):
- 64 master content images, 1–6 responsive `-p-500/800/1080/1600/2000` variants each. Formats are AVIF (most), WebP and JPG. Typical sizes: project stills 1008×1251; banners 2048×1152.
- 29 files in `public/images/` are **duplicates** of Webflow images. Only 4 are referenced, so 25 are dead weight. There are also 5 unused Next.js default SVGs.
- Brand files in `public/site/kv/`: `kv-wordmark.svg`, `kv-logo.svg`, `kv-mark.svg`, `kv-sticker.svg`, `kv-favicon.svg`, 3 PNG logos at 1254px.
- Content images with empty `alt`: featured-work and work-list stills, news images, team photos. Home gallery alts repeat one boilerplate sentence (Q13).
- Decorative inline SVGs: illustration band, star icons, 15 loader logos, testimonial logos.
- WordPress handles AVIF uploads only if the server's image library supports it (R9).

**Video**: 9 distinct Vimeo "progressive" MP4 links (IDs 1116435733, …800, …830, …923, …988, 1116436066, 1122238458, 1122248725, 1123324482). They are signed URLs and appear to belong to another Vimeo account (R2).

**Fonts** (all commercial typefaces, uploaded to Paragon's Webflow project; **licence status for KV Films unknown**: R3, Q3):

| Family | Foundry | Files | Licence |
|---|---|---|---|
| Review Condensed | Typotheque? (needs confirming) | 1 WOFF2 | commercial, unknown for KV |
| Roobert | Displaay | 4 OTF (~210 KB each) | commercial, unknown for KV |
| Simplon Norm | Colophon | 2 TTF | commercial, unknown for KV |
| Proxima Nova | Mark Simonson | 5 TTF | commercial, unknown for KV |

OTF and TTF files need WOFF2 conversion and subsetting, but only if the licence allows it.

**Libraries**:

| Library | Version | Licence | Status |
|---|---|---|---|
| GSAP core + ScrollTrigger, SplitText, Draggable, InertiaPlugin, Flip, Observer | 3.15.0 (local) | GreenSock "standard no-charge" licence: free including commercial use and all plugins, **but not an OSI open-source licence** (GitHub README; gsap.com not reachable from here) | Q4 |
| Lenis smooth scroll | 1.2.3 | MIT | **missing from the repo: the referenced JS and CSS return 404 today** (D1) |
| jQuery | 3.5.1 (local) | MIT | used by 4 scripts; plan is to rewrite those in plain JS (no jQuery on the front end) |
| webflow.js | export runtime | Webflow | dropped: no Webflow interactions (`data-w-id`) are used |

## 0.5 Interactions and animations

None of these can be reproduced exactly by Elementor's free entrance animations (they need line splitting, scrubbing, pinning or dragging), so **all go to theme JS** in `/assets/js`. Each is hooked to `elementor/frontend` so it also runs in the editor preview.

| # | Where | Trigger | Target and effect | Timing and easing | Build |
|---|---|---|---|---|---|
| A1 | Global | wheel / touch | Lenis smooth scroll | lerp 0.1, wheelMultiplier 1.2 | JS (vendor Lenis, MIT) |
| A2 | Global | click on an internal link | overlay fades in, then navigates | 0.4s power2.out | JS |
| A3 | Global (per page) | load | transition panel to `#f3f4f6`, fades out; nav drops in from −4em; `[page-load-title]` rises 0.5em; `[page-load-content]` fades in | 0.8–2s power2.in, 0.8s power2.out, 1s, 0.8s; hero media 2.4s | JS |
| A4 | Front page | first load in the session / later loads | loader cycles 15 logos then collapses (sessionStorage key) | loop 1.4s, collapse 1.2s (×0.7 on later loads), fade-in 0.8s | JS |
| A5 | Global | scroll direction | nav hides (yPercent −100, opacity 0) going down, returns going up | 0.3s power2.in | JS |
| A6 | Global | menu button / Esc | mobile menu opens and closes, items stagger | CSS transitions, 0.05s per item | JS + CSS |
| A7 | Global | in view (`[data-text-reveal]`) | SplitText lines masked, slide up from 110% | 0.6s power4.out, stagger 0.1 total, start "top bottom" | JS |
| A8 | Home, News, Contact | mouse move / hover | custom cursor follows, changes type on hover | lerp 0.15 per frame | JS |
| A9 | Buttons | hover | stacked 3× label slides | CSS | CSS |
| A10 | HOME-02 | scroll "top 60%", click | first card opens on enter; click switches the active card; card title marquee | class toggle + CSS | JS + CSS |
| A11 | HOME-03, WORK-02 | hover | card plays its preview video | CSS/JS | JS |
| A12 | HOME-06 | scroll (scrub) | columns move y −30% / −50% / −70% | scrub 1 / 2 / 1.5 | JS |
| A13 | HOME-08 | drag, buttons, autoplay | slider with inertia, autoplay while in view | 1s power2.out | JS (GSAP Draggable, Q4) |
| A14 | HOME-09 | drag | stickers drag inside bounds; press scale 1.2 with random ±30° tilt; release springs back | 0.1s; back.out(3) 0.2s | JS |
| A15 | WORK-01 | load and timer | 3 tabs auto-cycle; progress bar follows video length; backgrounds cross-fade | per video | JS |
| A16 | WORK-02 | click Index/Grid | view switches through transition-out states | CSS | JS + CSS |
| A17 | WHY-01 | mouse move over hero | image trail (8 images) | 0.3s hide | JS |
| A18 | WHY-02 | scroll (scrub) | lines highlight from 40% to 100% opacity | "top 80%" → "center center" | JS |
| A19 | WHY-06 | scroll (pinned) | horizontal scroll across 10 panels (length 5× width), progress % counter, per-panel parallax and colour changes | scrub 1; per panel | JS |
| A20 | NEWS-01 | load | "( n )" count | — | **PHP** (`found_posts`), works without JS |
| A21 | CON-02 | hover a person | photo follows the cursor, swaps between people | quickTo 0.6s power3 | JS |
| A22 | CON-03 | drag / wheel | marquee with velocity; cards tilt | 0.5s power3, back.inOut(3) | JS (GSAP Observer) |
| A23 | Mobile menu, services cards | always | text marquees | CSS keyframes | CSS |

Gaps to fix in the rebuild, without visual change: none of these respect `prefers-reduced-motion`; `[data-prevent-flicker]` content stays hidden if JS fails (needs a `no-js` fallback).

## 0.6 Forms

| Form | Where | Fields | Validation | Destination today |
|---|---|---|---|---|
| Newsletter | Footer (every page) | `EMAIL` (type email, placeholder "Subscribe", label "Email") | browser email check | Mailchimp `kvfilms.us6.list-manage.com/subscribe/post?u=beff…&id=0ee5…`. **Broken**: the host name was rebranded from the original, but the account and list IDs belong to another Mailchimp account (D5). |

There is **no contact form** anywhere: the contact page is a team directory with `mailto:` links. Plan: rebuild the newsletter in Contact Form 7 (with Flamingo storage, plus a webhook or provider sync per Q6), and ask whether a contact form is wanted (Q7).

## 0.7 Content model

Content types are registered in a companion plugin `kvfilms-core` so content survives a theme switch (Q18).

**Custom post types**

| Key | Rewrite | Public / single | Supports | Replaces |
|---|---|---|---|---|
| `project` | `/work/%postname%`, `has_archive` false | yes / `single-project.php` | title, excerpt (synopsis), thumbnail, revisions, page-attributes (order) | Payload `works` + `lib/data.ts` WORKS |
| `testimonial` | none | no (`publicly_queryable` false) | title (person name), page-attributes | home slider markup |
| `team_member` | none | no | title (name), thumbnail, page-attributes | Payload `team` + contact directory |

News uses the core `post` type (replaces Payload `news`). No `service`, `product` or `faq` types: the clone has no such pages, so home services are a repeater (see the list decisions below).

**Taxonomy**: `project_category` (Commercial, Branded Film, Branded Content, Campaign, Documentary, Behind the Scenes). It drives the format labels and any future filter.

**Field groups** (stable keys `group_kvf_*`, Local JSON in `kvfilms-core/acf-json`):

| Group | Location | Tabs / fields |
|---|---|---|
| Page: Settings | all pages | `kvf_page_theme` (invert / light), `kvf_page_cursor` (on / off) |
| Page: Home | front page | tabs HOME-01 … HOME-09 |
| Page: Work | page `work` | WORK-02 heading; WORK-03 CTA |
| Page: Who We Are | page `why` | WHY-01 … WHY-06 (10 panels) |
| Page: News | the posts page | NEWS-01 heading |
| Page: Contact | page `contact` | CON-01 texts; CON-03 marquee images |
| CPT: Project | `project` | director, client, year, format label, portrait, preview video, film, credits, gallery, featured flags |
| CPT: Testimonial | `testimonial` | label, quote, role |
| CPT: Team Member | `team_member` | role, email |
| Post: News | `post` | `news_byline` |
| Options: Site Settings | options page `kvf-settings` | tabs below |

**Options page tabs**: Branding (wordmark, loader logos, loader on/off) · Contact (email, location, phone and WhatsApp if wanted) · Social (repeater: network, URL) · Header (CTA link, marquee text) · Footer (heading, subheading, CTA, newsletter heading and form, copyright with `{year}`, rights line) · Labels (skip link, Index, Grid, View Project, Format:, Director:, Written by, All Work, Synopsis, Credits, Next Project, 404 and empty-state texts) · Integrations (GA4 ID, Meta Pixel ID, Search Console code).

**Menus**: `primary` (Work, Who We Are, News), `mobile` (adds Contact Us), `footer` (Work, Why KV, News).

**Custom Elementor widgets** (category "KV Films"; each widget's Content tab only picks a data source, and the Style tab holds spacing, typography and colours bound to the globals):

| Widget | Data source | Main style controls |
|---|---|---|
| `kvf-home-hero` | Page: Home HOME-01; Options wordmark | overlay, heading size, video fit |
| `kvf-services-accordion` | Page: Home HOME-02 repeater | panel widths (open 48.75rem / closed 5.75rem), colours |
| `kvf-featured-work` | `project` query (featured, count, order) | columns per breakpoint, card ratio |
| `kvf-illustration-band` | none (theme SVG) | theme variant, padding |
| `kvf-pillars` | Page: Home HOME-05 repeater | columns, gap |
| `kvf-gallery-parallax` | Page: Home gallery | columns, parallax strength |
| `kvf-news-latest` | `post` query (count) | columns |
| `kvf-testimonials-slider` | `testimonial` query | slides per view per breakpoint, autoplay, speed |
| `kvf-sticker-cta` | Page: Home HOME-09 | sticker size |
| `kvf-work-hero` | `project` query (work-hero flag) | tab duration fallback, overlay |
| `kvf-work-list` | `project` query (terms, count, order) | default view (index / grid), grid columns |
| `kvf-cta-banner` | page fields (any page) | layout, image ratio |
| `kvf-about-hero` | Page: Who We Are WHY-01 | trail density |
| `kvf-statement` | WHY-02 repeater | highlight start opacity |
| `kvf-image-pair` | WHY-03 gallery | ratio, gap |
| `kvf-reasons` | WHY-04 repeater | columns |
| `kvf-philosophy-scroll` | WHY-06 panel fields | scroll length multiplier |
| `kvf-contact-hero` | Page: Contact + Options email | layout |
| `kvf-team-directory` | `team_member` query + Options social | follower size |
| `kvf-marquee-gallery` | page gallery field | speed, card size |
| `kvf-form` | picks a CF7 form | field styles |

Theme PHP (not widgets): header, mobile menu, loader, transition, cursor, footer and newsletter, `single-project.php`, `home.php` (news), `single.php`, `404.php`, `search.php`.

**Repeating-list decisions**

| List | Decision | Why |
|---|---|---|
| Projects (featured, work hero, work list, singles) | CPT `project` + query widgets | reused in 4 places, have single pages |
| News | core posts | already blog-shaped |
| Testimonials (7) | CPT `testimonial` | editors reorder and add; may be reused |
| Team (4) | CPT `team_member` | editors reorder and add |
| Services (3 cards with items) | SCF Repeater on Home | one place, no single pages |
| Pillars (3), Reasons (4), Statement lines (5), Panel-9 lines | SCF Repeater | one place each |
| Home gallery (15), stickers (5), trail images (8), marquee images, panel images | SCF Gallery | image-only lists |
| Social links | Options Repeater | used in header, footer, contact |

**Mapping table**: `docs/mapping-table.md` (127 rows) covers every visible text, image, link and video in the clone. Repeaters list their defaults there in short form; the full text of every item is in `docs/seed-content.json`.

## 0.8 Free-plugin check

**Not completed: blocked.** wordpress.org and gsap.com do not resolve from this cloud session (the network allowlist excludes them), so I could not confirm the current plugin pages as Phase 0 requires. Verified so far, from the official GitHub repositories:

- Elementor: free, GPL-3.0 (feature-by-feature free/Pro split not yet confirmed).
- GSAP 3.x: free including all plugins and commercial use, under GreenSock's own licence (not OSI open source).
- Lenis: MIT.

Still to confirm before Phase 1, each against its current WordPress.org page: Secure Custom Fields (Repeater, Flexible Content, Gallery, Clone, Options pages and Icon Picker all free); Elementor free (Flexbox and Grid Containers, custom breakpoints including Mobile Extra, Global Colors and Fonts, Kit export/import; Theme Builder, Custom Fonts, Custom CSS, Motion Effects, Sticky, Loop Grid and Form are Pro-only); Contact Form 7 (reCAPTCHA v3 built in; whether Turnstile is now built in); Flamingo; LiteSpeed Cache; Rank Math free (schema and breadcrumbs); FluentSMTP; Safe SVG; UpdraftPlus. Q20 asks how you want to unblock this.

The plan depends only on features I expect to be free. If any of them turns out to be Pro-only, the fallback is custom theme code, which is already the approach for every widget.

## 0.9 Decisions for you (with my recommendation)

| # | Decision | Recommendation |
|---|---|---|
| D-a | SEO plugin | **Rank Math free**: schema types and breadcrumbs in the free tier (to be verified, 0.8) |
| D-b | Spam protection | **Cloudflare Turnstile** (no cookies, nothing to solve); reCAPTCHA v3 if you prefer Google |
| D-c | CDN | **Cloudflare free** in front of Hostinger if DNS can move; otherwise Hostinger CDN |
| D-d | Editor role | a **Site Editor** role: content, menus and the Options page; no plugins, themes or Elementor settings |
| D-e | Content registration | **companion plugin `kvfilms-core`** for CPTs, taxonomy and field JSON |
| D-f | Animation stack | **keep GSAP + Lenis** for a 1:1 match; drop jQuery and webflow.js |
| D-g | Testimonial slider | **GSAP Draggable** (as in the clone) rather than Elementor's Swiper, to keep the drag feel |
| D-h | News index | **Posts page rendered by `home.php`**: native pagination; heading from the page's fields |
| D-i | Work index | **Elementor page at `/work`**, projects at `/work/{slug}`, no CPT archive |

## 0.10 Risks, defects and open questions

### Risks

| # | Risk | Impact |
|---|---|---|
| R1 | **Content belongs to another studio.** The clone is Paragon Productions' site rebranded: team names (Jack Linderman, Jacob Nobbe, Brian Vaughan), testimonials naming real people and companies (e.g. T. Marzetti Company), Vimeo films, photos, sticker art and loader logos are Paragon's. Publishing them as KV Films would misattribute real people's words and use someone else's work. | **Blocks launch.** I will seed this content only as clearly marked placeholders on local and staging (noindex, password-protected) if you approve; it must be replaced before go-live. |
| R2 | Videos are signed Vimeo progressive URLs from another account | may stop working at any time; must be replaced with KV's own hosting |
| R3 | Four commercial font families with unknown licence for KV | legal; also needed to convert the files to WOFF2 |
| R4 | GSAP licence is free but not OSI open source; the prompt's library rule says "free and open source" | your call (Q4) |
| R5 | Heavy page: autoplay videos, 10-panel pinned scroll, many images | mobile Lighthouse 85+ will be tight; needs poster images, lazy video and per-widget JS |
| R6 | Elementor Global Fonts and fluid `clamp()` sizes | if the custom unit is not accepted, theme CSS carries the fluid sizes and Elementor keeps fixed per-breakpoint values |
| R7 | Pinned horizontal scroll and Lenis inside the Elementor editor | editor preview needs a static fallback mode |
| R8 | Page slug `work` and CPT rewrite `work` share a base | fine with `has_archive` false; child pages under `/work/` would clash |
| R9 | AVIF uploads need server support (Imagick/GD with AVIF) on Hostinger | otherwise convert to WebP at import |
| R10 | Muted text contrast 4.39:1 | Phase 10 proposal |

### Defects in the current clone (rebuild will fix, nothing visual changes without approval)

- D1 Lenis JS and CSS are referenced but missing (404), so smooth scroll is off today.
- D2 The contact page renders the nav 5 times.
- D3 Webflow grid-overlay and style-guide markup ships on every page.
- D4 LinkedIn links in the footer and contact page are LinkedIn "authwall" redirect URLs (the nav has the clean URL).
- D5 The newsletter form posts to a broken Mailchimp endpoint.
- D6 The team directory has no email for Brian Vaughan (`#`); two entries reuse Jack Linderman's photo.
- D7 Project data disagree: the Index view, the Grid view, `lib/data.ts` and the home cards give different formats and descriptions (e.g. Indianapolis is "Commercial" in one place and "Documentary" in another; the Indianapolis and Last Looks descriptions are swapped). The clone shows 8 projects, the data file has 13.
- D8 In the static HTML every work and news card links to the listing page, not to a single page (the Next.js app adds `/work/{slug}`).
- D9 Headings: Work has 3 H1s, Who We Are has 2; the News H1 reads "Latest ( 0 )" until JS runs; contact names and roles use H2.
- D10 The copyright year is hardcoded to 2025.
- D11 Headings ask for weight 500 but no 500 face is loaded.
- D12 25 unused duplicate images in `public/images/`, plus unused Next.js starter SVGs.

### Open questions

1. Confirm the placeholders in the table at the top (`kvfilms`, `kvf`, WeExalate, `www.kvfilms.in`, admin email).
2. **Content (R1):** do you have KV Films' own projects, films, photos, team, testimonials and logos? Until they arrive, may I seed the clone's content as marked placeholders on local and staging only?
3. **Fonts (R3):** will KV buy web licences for Review Condensed, Roobert and Simplon Norm (Proxima Nova can likely be dropped), or should I propose free (OFL) look-alikes, accepting that the type will not be 1:1?
4. **GSAP (R4):** accept GSAP's free no-charge licence? It is the only way to match the animations 1:1 without rewriting them.
5. **Video hosting:** where will KV's films live: Vimeo (which plan; progressive MP4 links need a paid plan), self-hosted MP4 in WordPress, or another host?
6. **Newsletter:** which provider and list (Mailchimp under KV's account, another service, or Flamingo only for now)? Any CRM webhook?
7. **Contact form:** add a project-enquiry form on the contact page, or keep it email-only? Do you want a phone or WhatsApp number shown anywhere?
8. **Source of truth for projects (D7):** which wins: the static clone text, `kvfilms/lib/data.ts`, or the live Payload database (if one has real entries)?
9. **Missing designs:** news single, 404, search and privacy/legal pages. May I design them from the existing tokens (news single modelled on the project single)?
10. Confirm Work as an Elementor page at `/work` with projects at `/work/{slug}` (D-i).
11. Confirm News as the WordPress posts page rendered by `home.php` (D-h).
12. Footer says "Why KV" and the header says "Who We Are" for the same page `/why`. Keep both labels and the `/why` URL?
13. Replace the repeated boilerplate gallery alt texts and the empty alts with short descriptive alts?
14. Home gallery as its own image field (recommended), or built from each project's portrait still?
15. Heading fixes (D9): one H1 per page, everything else demoted with no visual change. Approve in principle now, detail in Phase 8?
16. **Environment:** local tool (LocalWP, wp-env with Docker, or LAMP)? Hostinger plan (does it include staging?), staging URL, and PHP version? What is live at `www.kvfilms.in` today, and will WordPress replace it?
17. Decisions D-a to D-c: SEO plugin, spam protection, CDN.
18. D-d and D-e: Site Editor role and the `kvfilms-core` companion plugin.
19. The 15 loader logos and 5 sticker images are Paragon-era artwork. Replace them with KV marks?
20. **Plugin verification (0.8):** this session cannot reach wordpress.org. Should I add wordpress.org (and gsap.com) to the environment's allowed hosts so I can finish the check (you approve the change), or will you confirm the plugin features yourself?
21. The Payload admin and database go away with WordPress. Is there content in a live Payload database that must be migrated? `lib/projects.ts` reads it first and falls back to the bundled data.

## Acceptance check (Phase 0)

| Criterion | Result |
|---|---|
| Every section and every visible text and image appears in the mapping table | **Pass.** 30 sections, 127 rows; full item content in `seed-content.json`; images in `assets-inventory.csv` |
| Every colour and font in the CSS is in the token list | **Pass.** 22 token colours plus the non-token base colours listed; 4 families |
| Every planned feature confirmed free | **Fail (blocked).** wordpress.org unreachable from this session (Q20) |
| Every ambiguity is a numbered question | **Pass.** 21 questions |

## Checkpoint 0 report

- **Phase and status:** Phase 0, done except 0.8 (blocked on network access).
- **Built:** audit, mapping table (MD and CSV), seed content extract, asset inventory, two re-runnable audit scripts.
- **Files:** `docs/00-audit.md`, `docs/mapping-table.md`, `docs/mapping-table.csv`, `docs/seed-content.json`, `docs/assets-inventory.csv`, `scripts/audit/extract_clone.py`, `scripts/audit/build_mapping.py`.
- **How to verify:** `pip install beautifulsoup4`, then run both scripts; the outputs regenerate identically. Spot-check any row of `mapping-table.csv` against `kvfilms/site-content/*.ts`.
- **Assumptions:** placeholder values; Elementor accepts `clamp()` in Global Fonts; Review Condensed's foundry; `hello@kvfilms.in` as admin email.
- **Next phase (1), after approval:** scaffold the `kvfilms` theme and the `kvfilms-core` plugin; port the Webflow CSS into `tokens.css`, `main.css` and per-widget files; vendor GSAP and Lenis; set up PHPCS; register menus, image sizes, CPTs, the taxonomy and the Options page.
