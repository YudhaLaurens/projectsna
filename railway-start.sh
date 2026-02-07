#!/bin/bash
set -e

echo "Creating required directories..."
mkdir -p /var/www/bootstrap/cache
mkdir -p /var/www/storage/framework/cache/data
mkdir -p /var/www/storage/framework/sessions
mkdir -p /var/www/storage/framework/views
mkdir -p /var/www/storage/logs

echo "Setting permissions..."
chmod -R 775 /var/www/storage
chmod -R 775 /var/www/bootstrap/cache

echo "Running migrations..."
php artisan migrate --force

echo "Clearing and caching config..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Starting application..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
