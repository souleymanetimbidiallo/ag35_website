FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libzip-dev unzip git \
 && docker-php-ext-install intl pdo_mysql zip opcache \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

ENV APP_ENV=prod COMPOSER_ALLOW_SUPERUSER=1 APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf 'upload_max_filesize=20M\npost_max_size=25M\nvariables_order=EGPCS\n' > "$PHP_INI_DIR/conf.d/uploads.ini"

COPY --from=docker.io/library/composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
# URL factice : évite que Doctrine se connecte pour détecter la version pendant cache:clear
RUN DATABASE_URL="mysql://build:build@127.0.0.1:3306/build?serverVersion=mariadb-11.0.0" composer install --no-dev --optimize-autoloader --no-interaction \
 && echo "ASSET_VERSION=$(cat public/css/*.css public/js/*.js | md5sum | cut -c1-8)" >> .env \
 && chown -R www-data:www-data var public
