# Build frontend assets in a separate stage
FROM node:20 AS assets
WORKDIR /var/www/html

COPY package.json package-lock.json* ./
COPY vite.config.js postcss.config.js tailwind.config.js .
COPY resources resources
RUN npm install
RUN npm run build

# Production PHP stage
FROM serversideup/php:8.3-fpm-nginx
WORKDIR /var/www/html

COPY . .
COPY --from=assets /var/www/html/public/build ./public/build

USER root
RUN mkdir -p bootstrap/cache storage/framework cache storage/logs storage/app/public \
    && chown -R www-data:www-data bootstrap/cache storage \
    && chmod -R 775 bootstrap/cache storage

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

USER www-data

EXPOSE 8080
CMD ["php-fpm"]
