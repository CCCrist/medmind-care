FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libpng-dev libzip-dev curl \
    && docker-php-ext-install pdo_pgsql pgsql gd zip

# Install Node.js 20 & Composer
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && apt-get install -y nodejs
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN npm ci && npm run build
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD php artisan migrate --force && php artisan optimize && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}