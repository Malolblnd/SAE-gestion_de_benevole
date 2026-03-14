FROM php:8.4-fpm

ARG USER_ID=1000
ARG GROUP_ID=1000

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev gosu \
    && apt-get install -y netcat-openbsd \
    && docker-php-ext-install pdo_mysql zip pcntl

RUN if [ ${USER_ID:-0} -ne 0 ] && [ ${GROUP_ID:-0} -ne 0 ]; then \
    groupmod -g ${GROUP_ID} www-data && \
    usermod -u ${USER_ID} -g ${GROUP_ID} www-data \
;fi


COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY entrypoint.sh /usr/local/bin/entrypoint.sh
COPY scripts/init-dev.sh /usr/local/bin/init-dev.sh
COPY scripts/init-prod.sh /usr/local/bin/init-prod.sh
COPY scripts/wait-mariadb.sh /usr/local/bin/wait-mariadb.sh
COPY scripts/wait-typesense.sh /usr/local/bin/wait-typesense.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
             /usr/local/bin/init-dev.sh \
             /usr/local/bin/init-prod.sh \
             /usr/local/bin/wait-mariadb.sh \
             /usr/local/bin/wait-typesense.sh

WORKDIR /var/www/app

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]