# syntax=docker/dockerfile:1

# 1) Compila el frontend (Vue 3 + PrimeVue) con Vite.
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# 2) Imagen final: PHP 8.4 con Nginx y PHP-FPM, escuchando en el puerto 8080.
FROM serversideup/php:8.4-fpm-nginx-alpine

# Al arrancar, la imagen ejecuta las migraciones y el seeder (que se puede
# repetir sin duplicar datos) y cachea la configuración, rutas y vistas.
ENV PHP_OPCACHE_ENABLE=1 \
    AUTORUN_ENABLED=true \
    AUTORUN_LARAVEL_MIGRATION_SEED=true \
    HEALTHCHECK_PATH=/up \
    LOG_CHANNEL=stderr

WORKDIR /var/www/html

COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader --prefer-dist

COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build
RUN composer dump-autoload --no-dev --optimize
