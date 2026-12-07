#!/bin/bash
set -e

cd /var/www/html

# Create .env from example if missing
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate app key if not set
if ! grep -q '^APP_KEY=.\+' .env; then
    php artisan key:generate --force
fi

# Link public storage (tolerant)
php artisan storage:link 2>/dev/null || true

# Ensure sqlite database file exists for standalone runs
if [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    touch "$DB_PATH"
    chown www-data:www-data "$DB_PATH"
fi

# Run migrations (and seed on first sqlite run)
php artisan migrate --force || true
if [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    php artisan db:seed --force || true
fi

# Cache for production
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec "$@"