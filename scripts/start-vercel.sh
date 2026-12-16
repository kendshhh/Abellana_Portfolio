#!/bin/sh

set -eu

if [ "${DB_CONNECTION:-sqlite}" = "pgsql" ] && [ "${DB_AUTO_MIGRATE:-false}" = "true" ]; then
    php /app/artisan portfolio:initialize --no-interaction
fi

exec frankenphp run --config /etc/frankenphp/Caddyfile
