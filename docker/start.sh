#!/bin/sh
set -e

case "$MERCURE_PUBLIC_URL" in
    ''|https:///*|http:///*)
        echo "MERCURE_PUBLIC_URL has no domain: \"$MERCURE_PUBLIC_URL\"." >&2
        echo "On Railway, generate a public domain (Settings > Networking), then redeploy." >&2
        exit 1
        ;;
esac

# The Messenger worker runs next to the web server and restarts every hour,
# or after a crash, so that one failure does not stop the delayed toasts.
(
    while true; do
        php /app/bin/console messenger:consume async --time-limit=3600 --memory-limit=128M || sleep 5
    done
) &

exec frankenphp run --config /etc/frankenphp/Caddyfile
