FROM php:8.2-cli

# Dependencias del sistema
RUN apt-get update && apt-get install -y \
    git unzip zip libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring zip

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Scripts de arranque
COPY scripts/ /opt/camp/scripts/
COPY templates/ /opt/camp/templates/
RUN chmod +x /opt/camp/scripts/entrypoint.sh

ENTRYPOINT ["/opt/camp/scripts/entrypoint.sh"]

