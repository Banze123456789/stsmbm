
# ============================================================
# STSMBM - Laravel 12 / PHP 8.2
# Render Docker
# ============================================================

FROM php:8.2-apache

# ------------------------------------------------------------
# Dependências do sistema
# ------------------------------------------------------------
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    curl \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    nodejs \
    npm \
    && rm -rf /var/lib/apt/lists/*

# ------------------------------------------------------------
# Extensões PHP
# ------------------------------------------------------------
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        xml \
        opcache

# ------------------------------------------------------------
# Configuração PHP
# ------------------------------------------------------------
RUN printf '%s\n' \
    'output_buffering=4096' \
    'expose_php=Off' \
    > /usr/local/etc/php/conf.d/99-render.ini

# ------------------------------------------------------------
# Composer
# ------------------------------------------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ------------------------------------------------------------
# Apache
# ------------------------------------------------------------
RUN a2enmod rewrite headers

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# ------------------------------------------------------------
# Porta do Render
# ------------------------------------------------------------
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' \
    /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

# ------------------------------------------------------------
# Diretório da aplicação
# ------------------------------------------------------------
WORKDIR /var/www/html

# ------------------------------------------------------------
# Composer
# ------------------------------------------------------------
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-scripts

# ------------------------------------------------------------
# Node / Vite
# ------------------------------------------------------------
COPY package.json ./

RUN npm install

# ------------------------------------------------------------
# Código Laravel
# ------------------------------------------------------------
COPY . .

# ------------------------------------------------------------
# Remoção de BOM UTF-8 dos arquivos PHP
# ------------------------------------------------------------
RUN find app bootstrap config public routes \
    -type f -name "*.php" \
    -exec sed -i '1s/^\xEF\xBB\xBF//' {} \;

# ------------------------------------------------------------
# Build dos assets
# ------------------------------------------------------------
RUN npm run build

# ------------------------------------------------------------
# Permissões Laravel
# ------------------------------------------------------------
RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
    && chmod -R 775 \
        storage \
        bootstrap/cache

# ------------------------------------------------------------
# Laravel storage link
# ------------------------------------------------------------
RUN php artisan storage:link || true

# ------------------------------------------------------------
# Cache de autoload
# ------------------------------------------------------------
RUN composer dump-autoload \
    --optimize \
    --no-dev \
    --no-interaction

# ------------------------------------------------------------
# Render
# ------------------------------------------------------------
ENV PORT=10000

CMD ["apache2-foreground"]
