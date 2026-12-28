FROM node:22-alpine AS frontend

WORKDIR /var/www/html

COPY package.json ./
RUN npm install --ignore-scripts --no-package-lock

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

FROM php:8.5-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libsqlite3-dev libzip-dev unzip \
    && docker-php-ext-install mbstring pdo_sqlite zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

COPY --from=frontend /var/www/html/public/build ./public/build
COPY docker/entrypoint.sh /usr/local/bin/docker-entrypoint

EXPOSE 80

ENTRYPOINT ["sh", "/usr/local/bin/docker-entrypoint"]
