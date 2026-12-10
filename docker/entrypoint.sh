#!/bin/sh
set -eu

mkdir -p /var/www/html/storage/app/public/reports
if [ -z "$(find /var/www/html/storage/app/public/reports -mindepth 1 -maxdepth 1 -print -quit)" ]; then
    cp -R /opt/fixmyblock-seed-uploads/. /var/www/html/storage/app/public/reports/
fi

php artisan storage:link --force
php artisan migrate --force

exec "$@"
