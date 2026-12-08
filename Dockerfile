FROM php:8.3-apache

# Install system dependencies required for common PHP extensions
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        mysqli \
        gd \
        zip \
        intl \
        mbstring \
        opcache

# Optional: Install Redis or Xdebug via PECL
# RUN pecl install redis xdebug && docker-php-ext-enable redis xdebug

# Enable Apache mod_rewrite (needed for Laravel, Symfony, WordPress, clean URLs)
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html