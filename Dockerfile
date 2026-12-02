FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libwebp-dev \
        libcurl4-openssl-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install gd mbstring pdo_mysql curl \
    && printf 'upload_max_filesize=8M\npost_max_size=12M\n' > /usr/local/etc/php/conf.d/uploads.ini \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite

COPY docker/apache.conf /etc/apache2/conf-enabled/agpr.conf
COPY docker/arranque.sh /usr/local/bin/agpr-arranque
COPY docker/preparar.php /usr/local/bin/agpr-preparar.php
RUN chmod +x /usr/local/bin/agpr-arranque

WORKDIR /var/www/html
EXPOSE 80

ENTRYPOINT ["agpr-arranque"]
