#!/bin/sh
set -e
cd /var/www/html

if [ "$APP_ENV" = "production" ] && [ -z "$APP_KEY" ]; then
    echo "APP_KEY belum di-set (Settings > Secrets). Buat dengan: php artisan key:generate --show" >&2
    exit 1
fi

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

# Owner pertama dari secret (idempoten). Hapus OWNER_PASSWORD setelah login pertama.
if [ -n "$OWNER_EMAIL" ] && [ -n "$OWNER_PASSWORD" ]; then
    php artisan tinggal:create-owner "$OWNER_EMAIL" --name="${OWNER_NAME:-Owner}" --password="$OWNER_PASSWORD" || true
fi

# Data demo (opsional, hanya jika belum ada kamar): set SEED_DEMO=true
if [ "$SEED_DEMO" = "true" ]; then
    ROOMS="$(php artisan tinker --execute='echo \App\Models\Room::count();' 2>/dev/null | tail -n 1)"
    if [ "$ROOMS" = "0" ]; then
        ALLOW_DEMO_SEED=true php artisan db:seed --force || true
    fi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec docker-php-entrypoint "$@"
