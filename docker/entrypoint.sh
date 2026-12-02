#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]\+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "${DB_FILE}")"
    if [ ! -f "${DB_FILE}" ]; then
        touch "${DB_FILE}"
        chown www-data:www-data "${DB_FILE}"
    fi
fi

php artisan config:clear

MAX_RETRIES=5
COUNT=0
until php artisan migrate --force; do
    COUNT=$((COUNT + 1))
    if [ "${COUNT}" -ge "${MAX_RETRIES}" ]; then
        echo "Migrasi gagal setelah ${MAX_RETRIES} percobaan."
        exit 1
    fi
    echo "Database belum siap, mencoba ulang dalam 3 detik (${COUNT}/${MAX_RETRIES})..."
    sleep 3
done

php artisan db:seed --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
