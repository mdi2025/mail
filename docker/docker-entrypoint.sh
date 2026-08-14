#!/bin/sh
set -e

# Link public storage if not linked
php artisan storage:link --quiet || true

# Execute container main command
exec "$@"
