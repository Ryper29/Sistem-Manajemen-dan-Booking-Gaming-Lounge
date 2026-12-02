# Stage 1: Install dependensi PHP produksi
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Stage 2: Build aset Vite + Tailwind CSS v4
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm ci && npm run build

# Stage 3: Runtime Apache + PHP 8.4 (siap non-root UID 1000 & port 7860)
FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev \
        libsqlite3-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        pdo_mysql \
        bcmath \
        opcache \
    && rm -rf /var/lib/apt/lists/*

RUN useradd -m -u 1000 user \
    && a2enmod rewrite \
    && printf "ServerName localhost\nPidFile /tmp/apache2.pid\nMutex file:/tmp\n" > /etc/apache2/conf-available/hf.conf \
    && a2enconf hf \
    && sed -i 's/^Listen 80$/Listen 7860/' /etc/apache2/ports.conf

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /var/run/apache2 /var/lock/apache2 /var/log/apache2 \
    && php artisan package:discover --ansi \
    && chown -R user:user /var/www/html /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf /var/log/apache2 /var/run/apache2 /var/lock/apache2

USER user
EXPOSE 7860

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
