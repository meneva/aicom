FROM php:8.2-fpm

# System Dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    libxslt1-dev \
    libpq-dev \
    libwebp-dev \
    libxpm-dev \
    libgmp-dev \
    libmagickwand-dev \
    libssl-dev \
    default-mysql-client

# Configure GD
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg

# PHP Extensions
RUN docker-php-ext-install \
        pdo \
        pdo_mysql \
        mysqli \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
        intl \
        gd \
        soap \
        sockets \
        opcache

# Imagick
RUN pecl install imagick \
    && docker-php-ext-enable imagick

# Redis
RUN pecl install redis \
    && docker-php-ext-enable redis

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

CMD ["php-fpm"]