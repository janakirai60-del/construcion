#!/usr/bin/env bash
# Mandala Construction — production deploy (Linux/VPS with Nginx + PHP-FPM + MySQL)
# Usage:  bash deploy/deploy.sh
# Prerequisites: git, composer, PHP 8.3+, MySQL 8, web server docroot -> public/
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/mandala}"
cd "$APP_DIR"

echo "==> Pulling latest code"
git pull --ff-only

echo "==> Installing production dependencies"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Building frontend assets"
npm ci --omit=dev 2>/dev/null || npm install --omit=dev
npm run build

echo "==> Running database migrations"
php artisan migrate --force

echo "==> Linking storage"
php artisan storage:link || true

echo "==> Caching configuration, routes and views"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Restarting queue workers"
php artisan queue:restart || true

echo "==> Backing up after deploy"
php artisan mandala:backup --keep=14 || true

echo "Deploy complete."
