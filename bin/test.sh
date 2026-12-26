#!/usr/bin/env bash
# Checks the theme in a throwaway WordPress. Needs an empty database:
#   DB_NAME=wptest DB_USER=wp DB_PASSWORD=wp DB_HOST=127.0.0.1 composer test
set -euo pipefail

theme=$(cd "$(dirname "$0")/.." && pwd)
site=$(mktemp -d)
trap 'rm -rf "$site"' EXIT
export WP_CLI_PHP_ARGS="${WP_CLI_PHP_ARGS:--d memory_limit=512M}"
wp() { "$theme/vendor/bin/wp" --path="$site" "$@"; }

wp core download --version="${WP_VERSION:-latest}"
wp config create --dbname="${DB_NAME:-wptest}" --dbuser="${DB_USER:-wp}" --dbpass="${DB_PASSWORD:-wp}" \
    --dbhost="${DB_HOST:-127.0.0.1}" --dbprefix="theme_"
wp core install --url=theme.test --title="Theme test" --admin_user=admin --admin_email=admin@example.test --skip-email
ln -s "$theme" "$site/wp-content/themes/ludoistic"
wp theme activate ludoistic
wp post create --post_type=page --post_status=publish --post_title=Colophon
wp eval-file "$theme/tests/check.php"
