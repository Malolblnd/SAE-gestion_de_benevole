FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo_mysql zip pcntl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY ./entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/app

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
