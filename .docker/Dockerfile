# The PHP version is chosen at build time: PHP_VERSION=8.1 docker compose build
ARG PHP_VERSION=8.4
FROM php:${PHP_VERSION}-cli

RUN apt-get update \
    && apt-get --yes --no-install-recommends install \
        git \
        curl \
        unzip \
        pipx \
        libicu-dev \
    && rm -rf /var/lib/apt/lists/*

# Extensions the Roave BC check (azjezz/psl) needs
RUN docker-php-ext-install intl bcmath

COPY build/php/custom.ini /usr/local/etc/php/conf.d/

# Install extensions with PIE (PECL is deprecated)
COPY --from=ghcr.io/php/pie:bin /pie /usr/bin/pie
RUN pie install xdebug/xdebug

RUN php --version

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer --version

# Install the Roave BC check globally: its dependencies conflict with the project's. Composer picks
# the newest version that fits the PHP version (8.4 and 8.5 get the current one).
ENV COMPOSER_HOME=/opt/composer COMPOSER_CACHE_DIR=/home/php/.cache/composer
ENV PATH="${PATH}:/opt/composer/vendor/bin"
RUN composer global require roave/backward-compatibility-check

# The container runs as the host user (see docker-compose.yml), who has no entry in /etc/passwd.
# This writable home holds the Composer and pipx caches (a named volume keeps them between runs;
# `composer reuse-lint` runs `pipx run reuse`, which downloads reuse on the first run only).
ENV HOME=/home/php
RUN mkdir -p /home/php && chmod 777 /home/php

# The project directory is owned by the host user
RUN git config --system --add safe.directory /var/www/project \
    && git config --system --add safe.directory /var/www/project/.git

WORKDIR /var/www/project/
