FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm install --no-audit --no-fund \
    && npm run build

FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" bcmath exif gd mbstring pdo_mysql zip \
    && printf 'upload_tmp_dir=/tmp\nupload_max_filesize=12M\npost_max_size=110M\n' > /usr/local/etc/php/conf.d/uploads.ini \
    && a2enmod rewrite \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -ri '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .
COPY --from=frontend /app/public/build ./public/build

RUN composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --optimize-autoloader \
    && mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
    CMD php -r '$socket = @fsockopen("127.0.0.1", 80, $errorNumber, $errorMessage, 2); if ($socket === false) { exit(1); } fclose($socket);'

CMD ["sh", "-c", "php artisan optimize:clear && php artisan migrate --force && php artisan storage:link --force && if [ -n \"$R2_ACCESS_KEY_ID\" ] && [ -n \"$R2_SECRET_ACCESS_KEY\" ] && [ -n \"$R2_BUCKET\" ] && [ -n \"$R2_ENDPOINT\" ] && [ -n \"$R2_URL\" ]; then php artisan storage:sync-public-images-to-r2 || echo 'Warning: could not sync public images to R2'; fi && apache2-foreground"]
