# Deployment ke VPS

## 1. Persiapan di VPS

1. Install Docker dan Docker Compose.
2. Pastikan port `80` dan `443` terbuka.
3. Pastikan domain sudah mengarah ke VPS.

## 2. Copy kode ke VPS

- Gunakan `git clone` atau `rsync` dari komputer lokal ke VPS.
- Pastikan file `.env` belum pernah disertakan di repository.

## 3. Buat file `.env` di VPS

Contoh `.env`:

```
APP_NAME="Ari Aliansah Portfolio"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://domain-anda.com
APP_LOCALE=id
LOG_CHANNEL=stderr
LOG_LEVEL=debug

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=neondb
DB_USERNAME=neondb_owner
DB_PASSWORD=2BAI5oeHTENy

BROADCAST_DRIVER=log
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
FILESYSTEM_DRIVER=public

MAIL_MAILER=log
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

- Generate `APP_KEY` dengan:

```bash
docker compose run --rm app php artisan key:generate --force
```

## 4. Build dan jalankan container

```bash
docker compose up -d --build
```

## 5. Migrasi database dan cache

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

## 6. Set izin storage

```bash
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
docker compose exec app chmod -R 775 storage bootstrap/cache
```

## 7. Akses aplikasi

- Buka `http://IP-VPS:8000` atau sesuai port yang Anda expose.

## 8. Optional: SSL dan reverse proxy

- Jika menggunakan Nginx/Traefik di host, gunakan proxy ke `localhost:8000`.
- Atau deploy langsung dengan port `80` di VPS.
