# syntax=docker/dockerfile:1

FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip opcache pdo_mysql gd \
    && printf 'expose_php=Off\nopcache.validate_timestamps=0\nopcache.memory_consumption=128\nopcache.max_accelerated_files=20000\nupload_max_filesize=12M\npost_max_size=16M\nmax_file_uploads=20\nmemory_limit=256M\nmax_execution_time=60\n' \
        > "$PHP_INI_DIR/conf.d/zz-production.ini"

WORKDIR /app

# /public/build ada di .gitignore, jadi aset harus dibangun di image
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .
COPY --from=assets /app/public/build ./public/build

# Precompile di build: filesystem runtime read-only, jadi tidak ada yang ditulis saat request
RUN mkdir -p \
        storage/app/public \
        storage/fonts \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        bootstrap/cache \
    && ln -sfn ../storage/app/public public/storage \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && php artisan view:cache \
    && php artisan route:cache \
    && php artisan event:cache

FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

# www-data harus bisa bind port 80 dan menulis direktori internal Caddy
RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

# Fail-safe; env dari dashboard Vercel menimpa nilai ini
ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    CACHE_STORE=database \
    SESSION_DRIVER=database \
    SESSION_SECURE_COOKIE=true \
    QUEUE_CONNECTION=database

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
