#!/bin/sh

set -eu

if [ "${DB_CONNECTION:-sqlite}" = "pgsql" ] && [ "${DB_AUTO_MIGRATE:-false}" = "true" ]; then
    # Start the database initializer without delaying the HTTP listener past Vercel's
    # container startup window. The initializer is idempotent and takes a PostgreSQL
    # advisory lock so concurrent cold starts serialize their migrations safely.
    php /app/artisan portfolio:initialize --no-interaction &
fi

exec frankenphp run --config /etc/frankenphp/Caddyfile
