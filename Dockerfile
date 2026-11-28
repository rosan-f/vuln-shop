FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    libxml2-dev libzip-dev zip unzip git curl \
    && docker-php-ext-install pdo_mysql xml zip \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /app

COPY composer.json composer.lock* ./
RUN composer install --no-interaction --no-scripts --no-autoloader 2>/dev/null || composer install --no-interaction --no-scripts --no-autoloader --ignore-platform-reqs

COPY . .
RUN composer dump-autoload --optimize

RUN mkdir -p storage/logs storage/framework/sessions storage/framework/views storage/framework/cache/data bootstrap/cache public/uploads \
    && chmod -R 777 storage bootstrap/cache public/uploads

EXPOSE 8000

CMD sh -c "until php artisan migrate --force; do echo 'Waiting for DB...'; sleep 2; done && php artisan db:seed --force 2>/dev/null || true && php artisan serve --host=0.0.0.0 --port=8000"
