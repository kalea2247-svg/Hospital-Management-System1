FROM php:8.2-apache

# Install MySQL support for PHP
RUN docker-php-ext-install mysqli pdo_mysql

# Enable Apache rewrite
RUN a2enmod rewrite

# Copy project files
COPY . /var/www/html/

# Give Apache access to files
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80