# Azzure Marine Associates: container image for the Render (free Docker web service) client demo.
# Apache 2.4 + mod_php serves Laravel's public/ folder on $PORT, with Brotli and the
# cache headers from deploy/apache/azzuremarine.conf. No database is needed.

# 1. Front end assets (Vite production build)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# 2. Runtime
FROM php:8.3-apache-bookworm

ENV PORT=10000 \
    AZM_PUBLIC=/var/www/html/public \
    COMPOSER_ALLOW_SUPERUSER=1 \
    APP_ENV=production \
    APP_DEBUG=false \
    SEO_INDEXABLE=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    SESSION_DRIVER=file \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync \
    TRUSTED_PROXIES=*

# PHP extensions: the official image already includes ctype, curl, dom, fileinfo, filter,
# mbstring, openssl, pdo, session, tokenizer and xml. OPcache is added; unzip is for Composer.
RUN apt-get update \
 && apt-get install -y --no-install-recommends unzip \
 && rm -rf /var/lib/apt/lists/* \
 && docker-php-ext-install opcache \
 && a2enmod rewrite headers brotli deflate \
 && a2dissite 000-default \
 && echo "# Listen is set in sites-available/azzuremarine.conf from \$PORT" > /etc/apache2/ports.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/php/production.ini /usr/local/etc/php/conf.d/zz-azzuremarine.ini
COPY deploy/apache/azzuremarine.conf /etc/apache2/azzuremarine-directives.conf
COPY docker/apache/site.conf /etc/apache2/sites-available/azzuremarine.conf
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" && a2ensite azzuremarine

WORKDIR /var/www/html

# PHP dependencies first, for layer caching.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev \
 && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && sed -i 's/\r$//' docker/entrypoint.sh \
 && chmod +x docker/entrypoint.sh

EXPOSE 10000
ENTRYPOINT ["/var/www/html/docker/entrypoint.sh"]
CMD ["apache2-foreground"]
