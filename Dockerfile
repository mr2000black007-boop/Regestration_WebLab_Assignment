FROM php:8.2-apache

# Enable Apache rewrite module (optional but useful)
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy project files into the Apache document root
COPY . /var/www/html/

# Ensure uploads directory exists and is writable
RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html/uploads && chmod 755 /var/www/html/uploads

EXPOSE 80

# Apache runs in foreground by default in this image
ENTRYPOINT ["apache2-foreground"]
