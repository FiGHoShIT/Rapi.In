#!/usr/bin/env sh
set -eu

PORT="${PORT:-10000}"
export PORT

# Render Nginx site config with dynamic platform port (Render / Fly / Railway)
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/conf.d/default.conf

# Ensure storage directories & permissions
mkdir -p storage/app/private/verifications \
    storage/app/private/booking-evidences \
    storage/app/private/review-photos \
    storage/app/private/avatars \
    storage/app/public \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Symlink public storage safely if not already linked
php artisan storage:link --no-interaction || true

# Run production migrations & idempotent service catalog seeder
php artisan migrate --force --no-interaction
php artisan db:seed --class=ServiceCatalogSeeder --force --no-interaction

# Optional one-time production admin bootstrap from environment variables
if [ -n "${INITIAL_ADMIN_EMAIL:-}" ] && [ -n "${INITIAL_ADMIN_PASSWORD:-}" ]; then
    php artisan rapiin:create-admin \
        --name="${INITIAL_ADMIN_NAME:-Admin Rapi.in}" \
        --email="${INITIAL_ADMIN_EMAIL}" \
        --phone="${INITIAL_ADMIN_PHONE:-}" \
        --password="${INITIAL_ADMIN_PASSWORD}" \
        --no-interaction || true
fi

# Cache configuration, routes, and views for optimal production performance
php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

# Start PHP-FPM in background and Nginx in foreground
php-fpm -D
exec nginx -g "daemon off;"
