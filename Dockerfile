FROM php:8-apache
RUN apt-get update && apt-get install -y libpq-dev && docker-php-ext-install pdo pdo_pgsql
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer require slim/slim "^4.15.1" slim/psr7
RUN composer require doctrine/orm
RUN composer require symfony/uid
RUN composer require symfony/cache
RUN composer require phpoffice/phpspreadsheet
COPY src/ /var/www/html/
EXPOSE 80
