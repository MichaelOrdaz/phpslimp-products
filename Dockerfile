FROM php:8.5.12-fpm

ADD --chmod=0755 https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN apt-get update && apt-get install -y --no-install-recommends git unzip micro && rm -rf /var/lib/apt/lists/*

RUN install-php-extensions gd xdebug opcache mysqli pdo_mysql zip intl bcmath soap sockets pcntl exif

COPY --from=composer /usr/bin/composer /usr/bin/composer

RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

ARG UID=1000
ARG GID=1000

RUN groupadd -g ${GID} appuser && useradd -u ${UID} -g ${GID} -m appuser

USER appuser

WORKDIR /var/www/html