#!/bin/bash
set -e

cd /var/www/html

mkdir -p \
    storage/tmp \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Volume montado do Windows: garante escrita para www-data (Apache)
chmod -R 777 storage bootstrap/cache 2>/dev/null || true

exec "$@"
