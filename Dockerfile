FROM php:7.4-apache

RUN apt-get update && \
    apt-get install -y --no-install-recommends \
      ca-certificates curl git zip unzip \
      libpng-dev libjpeg-dev libfreetype6-dev \
      libxml2-dev libonig-dev libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql mbstring xml zip \
    && rm -rf /var/lib/apt/lists/*


COPY www/ /var/www/html/

RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

EXPOSE 80
CMD ["apache2-foreground"]
