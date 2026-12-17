#!/bin/sh
set -e

# Without a domain in MERCURE_PUBLIC_URL, the browser cannot reach the hub and no toast arrives in real time.
case "$MERCURE_PUBLIC_URL" in
    ''|https://|http://|https:///*|http:///*)
        echo "MERCURE_PUBLIC_URL has no domain: \"$MERCURE_PUBLIC_URL\"." >&2
        echo "Set DEFAULT_URI, MERCURE_PUBLIC_URL and MERCURE_JWT_ISSUER with the domain of the lab." >&2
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
