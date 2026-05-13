ARG USE_HOST_NETWORK=false
FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    curl \
    git \
    libzip-dev \
    libpq-dev \
    libssl-dev \
    ca-certificates \
    dnsutils \
    && docker-php-ext-install pdo_mysql
# Copy custom php.ini settings
RUN echo "upload_max_filesize = 10M" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "post_max_size = 12M" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "memory_limit = 128M" >> /usr/local/etc/php/conf.d/custom.ini

RUN docker-php-ext-install pcntl
RUN docker-php-ext-configure pcntl --enable-pcntl

# Set working directory
WORKDIR /var/www/html

