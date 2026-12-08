#!/bin/sh
set -e

# Render tells the container which port to listen on
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan view:cache
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan storage:link || true
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
