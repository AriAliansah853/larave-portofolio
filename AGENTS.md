# AGENTS — AI Assistant Instructions

Purpose

- Provide concise, actionable instructions for AI coding agents working on this repository.

Quick setup

- PHP: 8.2+ (see `composer.json`).
- Install PHP deps: `composer install`.
- Copy env: `cp .env.example .env` (Windows: copy `.env.example` `.env`).
- Generate key: `php artisan key:generate`.
- Run migrations (local): `php artisan migrate`.
- Install frontend deps: `npm install`.
- Start dev assets: `npm run dev` (or `npm run build` for production).

Tests

- Run PHP tests: `php artisan test` or `vendor/bin/phpunit`.

Important files & entry points

- `composer.json` — PHP dependencies and Composer scripts.
- `package.json` — frontend build scripts (`dev`, `build`).
- `routes/web.php` — main HTTP routes.
- `app/Http/Controllers/` — controller code.
- `resources/` — frontend assets and views.

Conventions & notes for agents

- Prefer `AGENTS.md` over adding long-form instructions elsewhere.
- Link to existing docs (do not duplicate). This repo's README is empty; prefer inline links to source files above.
- Keep changes minimal and focused, avoid wide refactors without user approval.

If unsure

- Ask the user before making structural changes or running database-destructive commands.
