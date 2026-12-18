#!/bin/sh
set -e

cd /var/www

# Ensure Laravel storage and cache directories exist with appropriate permissions
mkdir -p /var/www/storage/framework/cache/data \
         /var/www/storage/framework/sessions \
         /var/www/storage/framework/views \
         /var/www/storage/logs \
         /var/www/bootstrap/cache

chmod -R 775 /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true

# Rebuild package manifest without host dev-only providers when bind-mounted
rm -f /var/www/bootstrap/cache/packages.php /var/www/bootstrap/cache/services.php
php artisan package:discover --ansi --no-interaction

# Initialize .env and APP_KEY on first local Docker run if missing
if [ ! -f /var/www/.env ] && [ -f /var/www/.env.docker.example ] && [ -z "${APP_KEY:-}" ]; then
    cp /var/www/.env.docker.example /var/www/.env
fi

if [ -f /var/www/.env ] && grep -q '^APP_KEY=$' /var/www/.env && [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force --no-interaction
fi

# Ensure public storage symlink exists
[ -L /var/www/public/storage ] || php artisan storage:link --quiet || true

# Run pending database migrations and seed initial demo data if database is empty
if [ "${RUN_MIGRATIONS_ON_BOOT:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
    USER_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();' 2>/dev/null || echo "")
    if [ "$USER_COUNT" = "0" ]; then
        php artisan db:seed --force --no-interaction
    fi
fi

exec "$@"
