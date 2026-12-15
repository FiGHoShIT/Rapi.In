# Rapi.in Production Container — PHP 8.3 FPM + Nginx (PostgreSQL + GD + OPcache)
FROM php:8.3-fpm-bookworm

ENV DEBIAN_FRONTEND=noninteractive

# Install system dependencies, Nginx, PostgreSQL client libs, GD image libs, and envsubst
RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx \
    gettext-base \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        pgsql \
        gd \
        zip \
        bcmath \
        mbstring \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# PHP production hardening & upload limits (support 2x 5MB KYC/evidence uploads)
RUN { \
    echo "expose_php=Off"; \
    echo "display_errors=Off"; \
    echo "log_errors=On"; \
    echo "upload_max_filesize=8M"; \
    echo "post_max_size=16M"; \
    echo "memory_limit=256M"; \
    echo "opcache.enable=1"; \
    echo "opcache.validate_timestamps=0"; \
    echo "opcache.max_accelerated_files=10000"; \
    echo "opcache.memory_consumption=128"; \
} > /usr/local/etc/php/conf.d/rapiin-production.ini

# Install Composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies cleanly (cached layer)
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Copy application source (secrets & local artifacts excluded by .dockerignore)
COPY . .

# Run package discovery now that app source is copied
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

# Prepare storage & cache directories with proper ownership
RUN mkdir -p storage/app/private/verifications \
        storage/app/private/booking-evidences \
        storage/app/private/review-photos \
        storage/app/private/avatars \
        storage/app/public \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Configure Nginx & entrypoint
COPY docker/nginx.conf.template /etc/nginx/templates/default.conf.template
COPY docker/entrypoint.sh /usr/local/bin/rapiin-entrypoint.sh
RUN rm -f /etc/nginx/sites-enabled/default /etc/nginx/conf.d/default.conf \
    && sed -i 's/\r$//' /usr/local/bin/rapiin-entrypoint.sh \
    && chmod +x /usr/local/bin/rapiin-entrypoint.sh

ENV PORT=10000
EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/rapiin-entrypoint.sh"]
