FROM php:8.1-apache

# Install mysqli extension and enable apache rewrite
RUN docker-php-ext-install mysqli \
    && a2enmod rewrite

COPY src/ /var/www/html/
WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]
