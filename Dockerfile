FROM php:8.2-apache

# Paket sistem + ekstensi PHP
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libonig-dev libxml2-dev curl \
    && docker-php-ext-install pdo pdo_mysql mbstring zip bcmath \
    && rm -rf /var/lib/apt/lists/*

# Node.js 20 untuk build Vite
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN a2enmod rewrite

WORKDIR /var/www/html

# Dependency dulu (cache lebih efisien)
# Folder database harus ada sebelum composer install karena autoload classmap
COPY composer.json composer.lock ./
COPY database ./database
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

COPY package.json package-lock.json ./
RUN npm ci

# Seluruh project, lalu build frontend
COPY . .
RUN composer dump-autoload --optimize --no-interaction \
    && npm run build \
    && rm -rf node_modules

# Apache: document root ke public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's#/var/www/html#${APACHE_DOCUMENT_ROOT}#g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's#/var/www/#${APACHE_DOCUMENT_ROOT}/#g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Folder yang dikecualikan .dockerignore harus dibuat ulang + permission
RUN mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

# Start: ikuti port Railway, siapkan SQLite + storage, migrasi, lalu jalankan Apache
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && touch database/database.sqlite && chown -R www-data:www-data database storage && php artisan storage:link --force; php artisan migrate --force --seed; apache2-foreground"]