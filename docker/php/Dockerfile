FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql gd zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

COPY docker/php/php.ini /usr/local/etc/php/php.ini
COPY docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf

RUN mkdir -p /var/www/html/public/uploads && \
    chown -R www-data:www-data /var/www/html

WORKDIR /var/www/html

EXPOSE 80
