FROM serversideup/php:8.3-fpm-nginx

WORKDIR /var/www/html

COPY . .

# Jalankan perintah dengan root agar bisa buat folder
USER root
RUN mkdir -p bootstrap/cache \
    && chmod -R 777 bootstrap/cache \
    && chown -R www-data:www-data bootstrap/cache

# Install dependency (boleh tetap pakai root)
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Balik lagi ke user www-data (lebih aman untuk runtime)
USER www-data

EXPOSE 8080
CMD ["php-fpm"]
