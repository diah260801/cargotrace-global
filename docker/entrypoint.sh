#!/bin/sh
set -e

cd /var/www/html

php artisan package:discover --ansi || true
php artisan migrate --force --seed || true
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
