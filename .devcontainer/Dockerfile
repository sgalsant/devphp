# syntax=docker/dockerfile:1
FROM php:8.3-fpm

# Importante en Windows: guarda este archivo con EOL = LF (no CRLF)

# Paquetes base. Quitamos libonig-dev (obsolete para PHP 8+)
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    zip \
    libzip-dev \
    libicu-dev \
    libpng-dev \
    && docker-php-ext-install \
       pdo \
       pdo_mysql \
       mysqli \
       intl \
       zip \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Config PHP
COPY php/conf.d/custom.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html

