FROM composer:2 AS dependencias
WORKDIR /app
COPY composer.json composer.lock ./
COPY src/funcoes.php src/funcoes.php
RUN composer install --no-dev --no-interaction --no-progress --ignore-platform-req=ext-pdo_mysql --optimize-autoloader

FROM php:8.5-apache
RUN docker-php-ext-install pdo_mysql \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html
COPY . .
COPY --from=dependencias /app/vendor vendor
