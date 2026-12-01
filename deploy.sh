#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

echo "==> Menarik kode terbaru"
git pull --ff-only origin main

echo "==> Build image"
docker compose build --pull app

echo "==> Menjalankan container"
docker compose up -d --remove-orphans

echo "==> Migrasi database"
docker compose exec -T app php artisan migrate --force

echo "==> Discover packages"
docker compose exec -T app php artisan package:discover

echo "==> Optimasi cache produksi"
docker compose exec -T app php artisan optimize

echo "==> Storage link"
docker compose exec -T app php artisan storage:link --force

echo "==> Restart queue worker"
docker compose exec -T app php artisan queue:restart

echo "==> Membersihkan image dangling dan build cache lama"
docker image prune -f
docker builder prune -f --keep-storage 2GB

echo "==> Status"
docker compose ps
docker system df
