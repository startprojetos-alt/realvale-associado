#!/bin/sh
set -e
cd /var/www/html
mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache

# espera o banco
i=0
until php -r 'try{new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT")?:3306), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));}catch(Exception $e){exit(1);}'; do
  i=$((i+1)); [ $i -gt 30 ] && echo "banco indisponível" && exit 1; sleep 2
done

php artisan migrate --force
[ -f storage/oauth-private.key ] || php artisan passport:keys --force || true
php artisan config:cache
php artisan route:cache || true
exec "$@"
