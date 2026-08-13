# Imagen base: PHP 8.3 en su versión "cli" (línea de comandos),
# que es la que necesitamos para correr "php artisan serve"
FROM php:8.3-cli

# Instalamos dependencias del sistema operativo que Laravel necesita
# (no son "extensiones de PHP" todavía, son librerías del sistema)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install zip pdo pdo_mysql

# Copiamos el binario de Composer (el "npm" de PHP) desde su imagen oficial.
# Así no tenemos que instalarlo a mano.
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Carpeta de trabajo DENTRO del contenedor
WORKDIR /var/www/html

# El puerto que usará el servidor de desarrollo de Laravel
EXPOSE 8000
