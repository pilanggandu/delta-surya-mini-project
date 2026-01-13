FROM php:8.3-fpm-bookworm

ARG WWWUSER=1000
ARG WWWGROUP=1000

# OS deps + ekstensi PHP
RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip curl \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    && docker-php-ext-install -j$(nproc) pdo_pgsql pgsql mbstring intl zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Add permissions user
RUN groupadd -g ${WWWGROUP} appgroup \
    && useradd -m -u ${WWWUSER} -g appgroup appuser

WORKDIR /var/www/html

# php.ini custom
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-custom.ini

USER appuser
