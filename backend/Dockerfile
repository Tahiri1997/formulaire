FROM php:8.2-fpm

# Installation des extensions PHP nécessaires
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Installation de Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers de dépendances
COPY composer.json ./

# Installer les dépendances PHP
RUN composer install --no-dev --optimize-autoloader

# Copier le reste des fichiers
COPY . .

# Permissions
RUN chown -R www-data:www-data /var/www/html

# Exposer le port 9000
EXPOSE 9000

CMD ["php-fpm"]