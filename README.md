# KV Films: WordPress and Elementor rebuild

This repository holds two things:

| Path | What it is |
|---|---|
| `kvfilms/` | The current site: a Next.js app that serves the Webflow export. It is the source for the rebuild and stays untouched. |
| `wp-content/themes/kvfilms/` | The custom WordPress theme (classic PHP theme, built for Elementor free). |
| `wp-content/plugins/kvfilms-core/` | Companion plugin: post types, project categories, the Site Settings page and the Secure Custom Fields JSON. Content survives a theme change. |
| `scripts/audit/` | Phase 0 extractors that turn the clone into `docs/mapping-table.*`, `docs/seed-content.json` and `docs/assets-inventory.csv`. |
| `scripts/build/port_webflow_css.py` | Ports the Webflow CSS into the theme (`assets/css/…`, files marked GENERATED). |
| `scripts/dev/` | Local WordPress for checks (SQLite, no MySQL). |
| `docs/` | Audit, mapping table and the phase records. |

## Plugins

Free plugins only, installed from wordpress.org on the server:

Elementor, Secure Custom Fields, Contact Form 7 and Flamingo, Rank Math SEO, LiteSpeed Cache, Safe SVG, FluentSMTP, UpdraftPlus.

The theme and plugin keep working, with empty fields, while any of these are inactive.

## Install on a WordPress site

1. Copy `wp-content/themes/kvfilms` to the site's `wp-content/themes/` and `wp-content/plugins/kvfilms-core` to `wp-content/plugins/`.
2. Install and activate the free plugins above.
3. Activate **KV Films Core**, then the **KV Films** theme.
4. Settings → Permalinks → Post name. Saving the page also refreshes the `/work/{slug}` rules.
5. Settings → Reading: a static front page (Home) and a posts page (News).
6. Appearance → Menus: assign menus to Primary, Mobile, Footer and Legal.
7. Site Settings (left admin menu): header, footer, social, labels and integrations.

## Local development

Needs PHP 8.1+ with `pdo_sqlite`, Composer 2, and Node 18+ for browser checks.

```bash
composer install
```

```bash
bash scripts/dev/setup-local.sh
```

```bash
bash scripts/dev/serve.sh
```

The site runs at http://localhost:8088 (admin / admin). `setup-local.sh` rebuilds `.local/` from scratch each time: WordPress from Composer, a SQLite database, the theme and plugin linked from this repository, `WP_DEBUG` on with the log at `.local/wordpress/wp-content/debug.log`, and smoke content (pages, menus, Site Settings values). Elementor, SCF and CF7 are not installed locally; add them in wp-admin if your machine can reach wordpress.org.

### Checks

```bash
composer lint
```

```bash
composer pot
```

`composer lint` runs PHP_CodeSniffer with the WordPress standard (`phpcs.xml.dist`). `composer pot` regenerates `languages/kvfilms.pot` and `languages/kvfilms-core.pot`.

### Regenerating the ported CSS

```bash
pip install -r scripts/requirements.txt
```

```bash
python3 scripts/build/port_webflow_css.py
```

Never edit files marked GENERATED. Put overrides in `assets/css/main.css`.

## Conventions

- Prefixes: functions `kvf_`, constants `KVF_`, classes `Kvf_`, script and style handles `kvfilms-`, Elementor widgets `kvf-`.
- No inline CSS or JS in templates; every asset lives in `assets/` and is enqueued from `inc/enqueue.php`.
- No hard-coded content: templates read Secure Custom Fields, post types, menus, Site Settings or core settings. Interface labels have translatable defaults and can be overridden in Site Settings → Labels.
- Escape late, sanitize early; text domains `kvfilms` and `kvfilms-core`.
- Animation: GSAP 3.15.0 (free "no charge" licence, plugins included) and Lenis 1.2.3 (MIT), local copies in `assets/js/vendor/`. No jQuery.
