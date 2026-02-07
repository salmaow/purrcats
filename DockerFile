FROM php:8.2-apache

# Aktifkan mod_rewrite (jika pakai .htaccess)
RUN a2enmod rewrite

# Install extension MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy project ke server
COPY . /var/www/html/

# Permission
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
