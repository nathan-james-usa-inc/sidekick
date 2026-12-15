FROM php:8.6-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

ARG INSTALL_XDEBUG=false
ARG XDEBUG_VERSION=3.6.0alpha1

RUN if [ "$INSTALL_XDEBUG" = "true" ]; then \
        set -e; \
        xdebug_dir="$(mktemp -d)"; \
        curl -fsSL "https://xdebug.org/files/xdebug-${XDEBUG_VERSION}.tgz" -o "$xdebug_dir/xdebug.tgz"; \
        tar -xzf "$xdebug_dir/xdebug.tgz" --strip-components=1 -C "$xdebug_dir"; \
        (cd "$xdebug_dir" && phpize && ./configure && make -j "$(nproc)" && make install); \
        docker-php-ext-enable xdebug; \
        rm -rf "$xdebug_dir"; \
    fi

COPY --from=composer/composer:2.11.4 /usr/bin/composer /usr/bin/composer

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -d /home/ubuntu ubuntu
RUN mkdir -p /home/ubuntu/.composer && \
    chown -R ubuntu:ubuntu /home/ubuntu

# Set working directory
WORKDIR /var/www

USER ubuntu
