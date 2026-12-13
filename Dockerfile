# Deploy ke Hugging Face Spaces (Docker, port 7860) atau host Docker lain.
# Aplikasi Laravel ada di subfolder tinggalin/.
FROM composer:2 AS vendor
WORKDIR /app
COPY tinggalin/composer.json tinggalin/composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist --optimize-autoloader
COPY tinggalin/ .
RUN composer dump-autoload --no-dev --optimize

FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev libicu-dev libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql intl zip gd opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Hugging Face menjalankan container sebagai user 1000 (non-root), jadi Apache
# dipasang di port 7860 dan semua path tulis diarahkan ke folder milik user tsb.
RUN useradd -m -u 1000 user
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    APACHE_RUN_USER=user \
    APACHE_RUN_GROUP=user \
    APACHE_PID_FILE=/tmp/apache2.pid \
    APACHE_RUN_DIR=/tmp/apache2 \
    APACHE_LOCK_DIR=/tmp/apache2-lock \
    PORT=7860 \
    MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt
RUN mkdir -p /tmp/apache2 /tmp/apache2-lock \
    && sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri 's/Listen 80/Listen 7860/' /etc/apache2/ports.conf \
    && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:7860>/' /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's/^ServerTokens .*/ServerTokens Prod/; s/^ServerSignature .*/ServerSignature Off/' /etc/apache2/conf-available/security.conf \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf && a2enconf servername
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini

WORKDIR /var/www/html
COPY --from=vendor --chown=user:user /app /var/www/html
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R user:user storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

USER user
EXPOSE 7860
HEALTHCHECK --interval=30s --timeout=5s --start-period=60s CMD curl -fsS http://127.0.0.1:7860/up || exit 1
ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]
