#!/bin/sh
# Container start: cache Laravel configuration from the runtime environment, then start Apache.
set -e
cd /var/www/html

if [ -z "$APP_KEY" ]; then
    echo "WARNING: APP_KEY is not set. Using a temporary key; sessions reset on every restart." >&2
    APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
    export APP_KEY
fi

# Render's environment variables are only available at run time, so the caches are built here.
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
