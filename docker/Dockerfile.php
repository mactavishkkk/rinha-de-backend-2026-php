FROM php:8.5-fpm

RUN apt-get update && apt-get install -y \
    libpng-dev \
    zlib1g-dev \
    unzip \
    && docker-php-ext-install bcmath gd pdo_mysql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
