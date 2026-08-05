FROM php:8.4-fpm

# Dépendances système nécessaires aux extensions PHP + outils utiles
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    default-mysql-client \
    && rm -rf /var/lib/apt/lists/*

RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs
# Extensions PHP requises par Laravel (+ pdo_mysql pour MySQL)
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip

# Installer Composer (copié depuis l'image officielle Composer)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copier uniquement les fichiers de dépendances d'abord (meilleur cache Docker)
COPY composer.json composer.lock ./

RUN composer install --no-scripts --no-autoloader --no-interaction

# Copier le reste du code de l'application
COPY . .

RUN composer dump-autoload --optimize

# Permissions Laravel (storage et cache doivent être écrivables)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]
