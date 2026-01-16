#!/bin/sh
set -e

echo "[BOOT] Waiting for MySQL..."

until php -r "
try {
    new PDO(
        'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT'),
        getenv('DB_USERNAME'),
        getenv('DB_PASSWORD')
    );
    echo 'MySQL is ready\n';
} catch (Exception \$e) {
    exit(1);
}
"; do
  sleep 2
done

echo "[BOOT] Applying system templates..."
cp -n /opt/camp/templates/.env.docker /var/www/html/.env 2>/dev/null || true

echo "[BOOT] Installing composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

echo "[BOOT] Generating app key..."
php artisan key:generate --force

echo "[BOOT] Running migrations..."
php artisan migrate --force

echo "[BOOT] Starting Laravel server..."
php artisan serve --host=0.0.0.0 --port=8000
