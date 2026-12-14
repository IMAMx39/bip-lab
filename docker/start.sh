#!/bin/sh
set -e

# Railway sets RAILWAY_PUBLIC_DOMAIN when the service has a public domain:
# the public URLs are built from it unless they are set with a domain.
has_no_host() {
    case "$1" in ''|http://|https://|http:///*|https:///*|http://localhost|https://localhost) return 0 ;; esac
    return 1
}

if [ -n "$RAILWAY_PUBLIC_DOMAIN" ]; then
    has_no_host "$DEFAULT_URI" && export DEFAULT_URI="https://$RAILWAY_PUBLIC_DOMAIN"
    has_no_host "$MERCURE_JWT_ISSUER" && export MERCURE_JWT_ISSUER="https://$RAILWAY_PUBLIC_DOMAIN"
    has_no_host "$MERCURE_PUBLIC_URL" && export MERCURE_PUBLIC_URL="https://$RAILWAY_PUBLIC_DOMAIN/.well-known/mercure"
fi

case "$MERCURE_PUBLIC_URL" in
    ''|https://|http://|https:///*|http:///*)
        echo "MERCURE_PUBLIC_URL has no domain: \"$MERCURE_PUBLIC_URL\" (RAILWAY_PUBLIC_DOMAIN=\"$RAILWAY_PUBLIC_DOMAIN\")." >&2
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
