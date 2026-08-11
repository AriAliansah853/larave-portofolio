# Laravel Portfolio

This repo contains a Laravel 11 portfolio site with a custom 3D CV page (Three.js + Vite).

Local development

1. Copy `.env.example` to `.env` and set values.
2. Install PHP deps: `composer install`.
3. Install Node deps: `npm install`.
4. Start dev server and asset watcher:

```powershell
npm run dev
php artisan serve
# open http://127.0.0.1:8000
```

Deploy to your VPS (Docker Compose)

Prerequisites on VPS: Docker and Docker Compose installed.

Run the provided deploy script from your machine (it uses `rsync` + `ssh`):

```bash
./scripts/deploy_vps.sh user@your-vps.example.com /var/www/laravel 22
```

The script will copy files (excluding `.git`, `node_modules`, `vendor`, and logs), ensure `.env` exists, and run `docker compose up -d --build` on the server.

Push to GitHub

Use the helper script to add a remote and push:

```bash
./scripts/git-push.sh origin git@github.com:USERNAME/REPO.git main
```

Continuous Integration

A GitHub Actions workflow (`.github/workflows/ci.yml`) builds the frontend and runs PHP tests on pushes to `main`.
