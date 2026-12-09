# syntax=docker/dockerfile:1
# FoodSave - image produksi
#   target "app" : PHP-FPM (web app, migrasi, penjadwal notifikasi)
#   target "web" : Caddy (HTTPS otomatis + file statis)

############################
# 1. Build aset (Tailwind/Vite)
############################
FROM node:20-alpine AS assets
WORKDIR /src
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
RUN npm run build

############################
# 2. Aplikasi PHP
############################
FROM php:8.1-fpm-alpine AS app

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql bcmath gmp opcache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Dependensi PHP dulu agar cache Docker efektif
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
COPY --from=assets /src/public/build ./public/build
RUN composer dump-autoload --optimize --no-dev \
 && rm -f public/hot \
 && chown -R www-data:www-data storage bootstrap/cache

COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-foodsave.ini
COPY docker/php/entrypoint.sh /usr/local/bin/foodsave-entrypoint
RUN chmod +x /usr/local/bin/foodsave-entrypoint

ENTRYPOINT ["foodsave-entrypoint"]
CMD ["php-fpm"]

############################
# 3. Web server (Caddy)
############################
FROM caddy:2-alpine AS web
COPY docker/Caddyfile /etc/caddy/Caddyfile
COPY --from=app /var/www/html/public /var/www/html/public
