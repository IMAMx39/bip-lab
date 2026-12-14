# Production image: FrankenPHP serves the app and the Mercure hub on the same domain,
# and docker/start.sh also runs the Messenger worker.
FROM dunglas/frankenphp:1-php8.4

RUN install-php-extensions intl opcache pdo_sqlite zip

COPY --from=composer/composer:2-bin /composer /usr/bin/composer

WORKDIR /app

ENV APP_ENV=prod \
    APP_DEBUG=0 \
    COMPOSER_ALLOW_SUPERUSER=1

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-progress

COPY . .
RUN composer dump-autoload --classmap-authoritative --no-dev \
    && php bin/console importmap:install \
    && php bin/console asset-map:compile \
    && php bin/console cache:warmup

COPY docker/Caddyfile /etc/frankenphp/Caddyfile
COPY docker/php.ini $PHP_INI_DIR/conf.d/zz-app.ini
COPY --chmod=755 docker/start.sh /usr/local/bin/start

CMD ["start"]
