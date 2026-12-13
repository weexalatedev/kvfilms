#!/usr/bin/env bash
# Local WordPress for checking the KV Films theme and plugin. Needs PHP 8.1+ with pdo_sqlite and Composer.
#
# Builds .local/wordpress from the Composer copy of WordPress, uses SQLite (no MySQL),
# links the theme and plugin from this repository, activates them and adds smoke content:
# the five pages, menus and the Site Settings values the header and footer read.
#
# Re-running deletes and rebuilds .local/ only (never anything outside it).
#
# Usage: bash scripts/dev/setup-local.sh [port]   (default port 8088)
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
PORT="${1:-8088}"
URL="http://localhost:${PORT}"
LOCAL="${ROOT}/.local"
WP_DIR="${LOCAL}/wordpress"
WP="${ROOT}/vendor/bin/wp --path=${WP_DIR}"
# Containers often run as root; WP-CLI refuses that without the flag. Never needed on a normal machine.
if [ "$(id -u)" = "0" ]; then WP="${WP} --allow-root"; fi

[ -d "${ROOT}/vendor/johnpbloch/wordpress-core" ] || (cd "${ROOT}" && composer install --no-interaction)

rm -rf "${LOCAL}"
mkdir -p "${LOCAL}"
cp -R "${ROOT}/vendor/johnpbloch/wordpress-core" "${WP_DIR}"
rm -f "${WP_DIR}/composer.json"
mkdir -p "${WP_DIR}/wp-content/database" "${WP_DIR}/wp-content/themes" "${WP_DIR}/wp-content/plugins"
cp "${ROOT}/vendor/aaemnnosttv/wp-sqlite-db/src/db.php" "${WP_DIR}/wp-content/db.php"
ln -s "${ROOT}/wp-content/themes/kvfilms" "${WP_DIR}/wp-content/themes/kvfilms"
ln -s "${ROOT}/wp-content/plugins/kvfilms-core" "${WP_DIR}/wp-content/plugins/kvfilms-core"

${WP} config create --dbname=kvfilms --dbuser=local --dbpass=local --dbhost=localhost --skip-check --force --quiet \
	--extra-php <<PHP
define( 'DB_DIR', __DIR__ . '/wp-content/database/' );
define( 'DB_FILE', 'kvfilms.sqlite' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', __DIR__ . '/wp-content/debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', true );
define( 'KVF_DEV', true );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'DISABLE_WP_CRON', true );
define( 'AUTOMATIC_UPDATER_DISABLED', true );
PHP

${WP} core install --url="${URL}" --title="KV Films" --admin_user=admin --admin_password=admin \
	--admin_email=admin@example.test --skip-email --quiet
${WP} rewrite structure '/%postname%/' --quiet
${WP} theme activate kvfilms --quiet
${WP} plugin activate kvfilms-core --quiet

# Pages. Placeholder copy from the clone (approved for staging).
home_id=$(${WP} post create --post_type=page --post_status=publish --post_title='Home' --post_name=home --porcelain)
work_id=$(${WP} post create --post_type=page --post_status=publish --post_title='Work' --post_name=work --porcelain)
why_id=$(${WP} post create --post_type=page --post_status=publish --post_title='Who We Are' --post_name=why --porcelain)
news_id=$(${WP} post create --post_type=page --post_status=publish --post_title='Latest' --post_name=news --porcelain)
contact_id=$(${WP} post create --post_type=page --post_status=publish --post_title='Contact' --post_name=contact --porcelain)
${WP} option update show_on_front page --quiet
${WP} option update page_on_front "${home_id}" --quiet
${WP} option update page_for_posts "${news_id}" --quiet
for id in "${home_id}" "${work_id}" "${why_id}"; do ${WP} post meta update "${id}" kvf_page_theme invert --quiet; done
for id in "${home_id}" "${news_id}" "${contact_id}"; do ${WP} post meta update "${id}" kvf_page_cursor 1 --quiet; done
${WP} post meta update "${why_id}" kvf_page_main_variant secondary --quiet

# One project and one article so the single templates can be checked.
${WP} post delete 1 --force --quiet || true
project_id=$(${WP} post create --post_type=project --post_status=publish --post_title='Always in Pursuit' --post_name=always-in-pursuit \
	--post_excerpt='A brand film built on the pursuit of craft.' --porcelain)
${WP} post term set "${project_id}" project_category branded-film --quiet
${WP} post meta update "${project_id}" project_director 'KV Films' --quiet
second_id=$(${WP} post create --post_type=project --post_status=publish --post_title='Kart to Car' --post_name=kart-to-car --porcelain)
${WP} post term set "${second_id}" project_category commercial --quiet
${WP} post create --post_type=post --post_status=publish --post_title='Work Worth Doing' --post_content='<p>Placeholder article.</p>' --quiet
${WP} post meta update "$(${WP} post list --post_type=post --field=ID --posts_per_page=1)" news_byline 'Jack Linderman' --quiet

# Menus.
menu_item() { ${WP} menu item add-post "$1" "$2" --title="$3" --quiet; }
${WP} menu create Primary --quiet && ${WP} menu location assign Primary primary --quiet
menu_item Primary "${work_id}" 'Work'; menu_item Primary "${why_id}" 'Who We Are'; menu_item Primary "${news_id}" 'News'
${WP} menu create Mobile --quiet && ${WP} menu location assign Mobile mobile --quiet
menu_item Mobile "${work_id}" 'Work'; menu_item Mobile "${why_id}" 'Who We Are'; menu_item Mobile "${news_id}" 'News'; menu_item Mobile "${contact_id}" 'Contact Us'
${WP} menu create Footer --quiet && ${WP} menu location assign Footer footer --quiet
menu_item Footer "${work_id}" 'Work'; menu_item Footer "${why_id}" 'Why KV'; menu_item Footer "${news_id}" 'News'

# Site Settings values as SCF stores them (options_ prefix), so the theme reads them with or without SCF.
contact_url="${URL}/contact/"
opt() { ${WP} option update "options_$1" "$2" --quiet; }
optj() { ${WP} option update "options_$1" "$2" --format=json --quiet; }
opt opt_header_marquee_text 'ALWAYS IN PURSUIT //'
optj opt_header_cta "{\"title\":\"Contact Us\",\"url\":\"${contact_url}\",\"target\":\"\"}"
optj opt_footer_cta "{\"title\":\"Get In Touch\",\"url\":\"${contact_url}\",\"target\":\"\"}"
opt opt_footer_heading 'Always in pursuit.'
opt opt_footer_subheading $'Built with care,\nbacked with craft'
opt opt_footer_copyright '{year} KV Films'
opt opt_footer_rights 'All Rights Reserved'
opt opt_newsletter_heading 'Subscribe to our NEWSLETTER'
optj opt_social '[{"network":"vimeo","url":"https://vimeo.com/","label":""},{"network":"instagram","url":"https://www.instagram.com/","label":""},{"network":"linkedin","url":"https://www.linkedin.com/","label":""}]'

echo "Local site ready: ${URL} (admin / admin). Start it with: bash scripts/dev/serve.sh ${PORT}"
