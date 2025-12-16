# Gunakan PHP 8.3 CLI (versi teraman & kompatibel)
FROM php:8.3-cli

# Install dependensi sistem
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    zlib1g-dev \
    libonig-dev \
    libicu-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && rm -rf /var/lib/apt/lists/*

# Install ekstensi PHP
RUN docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        zip \
        mbstring \
        gd \
        intl

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin --filename=composer

# Set working dir
WORKDIR /var/www/html

# Copy semua file (kecuali yg di-ignore via .dockerignore)
COPY . .

RUN composer install --no-interaction --prefer-dist --optimize-autoloader
