#!/usr/bin/env bash
set -e

PORT="${PORT:-7860}"

if [ "${PORT}" != "7860" ]; then
    sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:[0-9]\+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

export APP_NAME="${APP_NAME:-RYPER_HUB}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export LOG_LEVEL="${LOG_LEVEL:-warning}"
export DB_CONNECTION="${DB_CONNECTION:-pgsql}"
export DB_SSLMODE="${DB_SSLMODE:-require}"
export SESSION_DRIVER="${SESSION_DRIVER:-database}"
export SESSION_SECURE_COOKIE="${SESSION_SECURE_COOKIE:-true}"
export SESSION_SAME_SITE="${SESSION_SAME_SITE:-none}"
export SESSION_PARTITIONED_COOKIE="${SESSION_PARTITIONED_COOKIE:-true}"
export CACHE_STORE="${CACHE_STORE:-database}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"

if [ -z "${DB_URL:-}" ] && [ -n "${DATABASE_URL:-}" ]; then
    export DB_URL="${DATABASE_URL}"
fi

if [ -z "${APP_URL:-}" ]; then
    if [ -n "${SPACE_HOST:-}" ]; then
        export APP_URL="https://${SPACE_HOST}"
    elif [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
        export APP_URL="${RENDER_EXTERNAL_URL}"
    fi
fi

if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: Environment variable APP_KEY belum diisi." >&2
    exit 1
fi

if [ "${DB_CONNECTION}" = "pgsql" ] && [ -z "${DB_URL:-}" ] && [ -z "${DB_HOST:-}" ]; then
    echo "ERROR: Environment variable DB_URL (atau DB_HOST) belum diisi." >&2
    exit 1
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache
fi

if [ "${DB_CONNECTION}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "${DB_FILE}")"
    if [ ! -f "${DB_FILE}" ]; then
        touch "${DB_FILE}"
    fi
fi

php artisan config:clear

MAX_RETRIES=5
COUNT=0
until php artisan migrate --force; do
    COUNT=$((COUNT + 1))
    if [ "${COUNT}" -ge "${MAX_RETRIES}" ]; then
        echo "Migrasi gagal setelah ${MAX_RETRIES} percobaan." >&2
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
