#!/bin/sh
set -e

# The Messenger worker runs next to the web server and restarts every hour,
# or after a crash, so that one failure does not stop the delayed toasts.
(
    while true; do
        php /app/bin/console messenger:consume async --time-limit=3600 --memory-limit=128M || sleep 5
    done
) &

exec frankenphp run --config /etc/frankenphp/Caddyfile
