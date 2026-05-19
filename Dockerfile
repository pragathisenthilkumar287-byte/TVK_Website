FROM php:8.2-apache

# Enable mysqli for MySQL connection
RUN docker-php-ext-install mysqli

# Copy project files to Apache server root
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html/

EXPOSE 80
