#!/bin/bash
set -e

echo "--- STARTING RAD API CONTAINER ---"
echo "Building Laravel configuration cache natively..."
php artisan config:cache --no-interaction

exec "$@"