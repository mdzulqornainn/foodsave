#!/bin/sh
set -e
cd /var/www/html

# Pastikan folder storage lengkap (volume baru bisa kosong)
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache

if [ -z "$APP_KEY" ]; then
  echo "ERROR: APP_KEY kosong. Isi APP_KEY di file .env (lihat DEPLOY.md)." >&2
  exit 1
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Hanya container "app" yang menjalankan migrasi (RUN_MIGRATIONS=true)
if [ "$RUN_MIGRATIONS" = "true" ]; then
  echo "Menunggu database siap..."
  i=0
  until php artisan migrate --force; do
    i=$((i + 1))
    if [ "$i" -ge 30 ]; then echo "Database tidak bisa dihubungi." >&2; exit 1; fi
    sleep 2
  done
fi

exec "$@"
