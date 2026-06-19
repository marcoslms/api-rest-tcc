FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git libpq-dev libsqlite3-dev libxml2-dev unzip \
    && docker-php-ext-install pdo_pgsql pdo_sqlite xml dom \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 8000

CMD ["sh", "-c", "until [ -f vendor/autoload.php ]; do echo 'Aguardando composer install...'; sleep 2; done; exec php artisan serve --host=0.0.0.0 --port=8000"]
