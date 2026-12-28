#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    APP_KEY="$(php artisan key:generate --show)"
    export APP_KEY
fi

database_file="${DB_DATABASE:-/data/database.sqlite}"
mkdir -p "$(dirname "$database_file")"
touch "$database_file"
chown www-data:www-data "$database_file"
chmod 664 "$database_file"

php artisan migrate --force

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

exec apache2-foreground
