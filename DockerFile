
FROM php:8.3-apache

# 1. Installer les dépendances système nécessaires
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    libsqlite3-dev \
    && docker-php-ext-install \
    mbstring \
    bcmath \
    pdo_sqlite \
    zip \
    && rm -rf /var/lib/apt/lists/*

# 2. Activer le module de réécriture Apache
RUN a2enmod rewrite

# 3. Configurer Apache pour servir le dossier public de Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
    -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" \
    /etc/apache2/sites-available/000-default.conf \
    && sed -ri \
    -e 's/AllowOverride None/AllowOverride All/g' \
    /etc/apache2/apache2.conf

# 4. Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 5. Définir le dossier de travail
WORKDIR /var/www/html

# 6. Copier les fichiers du projet
COPY . .

# 7. Installer les dépendances Laravel
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist

# 8. Préparer les dossiers utilisés par Laravel
RUN mkdir -p storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# 9. Configurer le port utilisé par Render
EXPOSE 10000

# 10. Démarrer Apache sur le port fourni par Render
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
