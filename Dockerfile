FROM php:8.2-apache

# Install PDO MySQL extension required by MySchool
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache rewrite module (mod_rewrite) for routing flexibility
RUN a2enmod rewrite

# Copy custom php.ini configuration
COPY custom-php.ini /usr/local/etc/php/conf.d/custom-php.ini

# Set working directory
WORKDIR /var/www/html

# Copy all project files into the container's web directory
COPY . /var/www/html/

# Adjust permissions so the web server can read and write to directories if needed
RUN chown -R www-data:www-data /var/www/html
