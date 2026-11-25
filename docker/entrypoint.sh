#!/usr/bin/env sh
set -eu

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's assigned $PORT
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure storage directory exists and is writable by Apache
mkdir -p /var/www/html/storage/messages
chown -R www-data:www-data /var/www/html/storage
chmod -R 775 /var/www/html/storage

exec apache2-foreground
