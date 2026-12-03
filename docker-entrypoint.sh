#!/usr/bin/env sh
set -eu

PORT="${PORT:-8080}"

# Configure Apache to listen on the dynamic port assigned by Render/Railway
printf "Listen %s\n" "$PORT" > /etc/apache2/ports.conf
sed -i -E "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure required writable directories exist
mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    storage/app/private \
    storage/app/public \
    bootstrap/cache \
    public/uploads/profiles

# Recreate public/storage symlink cleanly for Linux
rm -rf public/storage
php artisan storage:link --no-interaction || true

# Ensure Apache worker user owns writable directories
chown -R www-data:www-data storage bootstrap/cache public/uploads

# Rebuild config & view caches (do NOT run route:cache because routes/web.php has Closure routes)
php artisan config:clear --no-interaction || true
php artisan view:clear --no-interaction || true
php artisan config:cache --no-interaction
php artisan view:cache --no-interaction

# Run migrations automatically (Render free tier has no shell tab)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

# Run initial DatabaseSeeder automatically when database has no users yet (or when RUN_SEEDER=true)
if [ "${RUN_SEEDER:-auto}" = "true" ]; then
    php artisan db:seed --force --no-interaction
elif [ "${RUN_SEEDER:-auto}" = "auto" ]; then
    USER_COUNT=$(php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        echo \App\Models\User::count();
    ' 2>/dev/null || echo "1")
    if [ "$USER_COUNT" = "0" ]; then
        echo "No users found in database; running DatabaseSeeder..."
        php artisan db:seed --force --no-interaction
    fi
fi

# Re-apply ownership in case artisan wrote log/cache files as root
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
