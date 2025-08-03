FROM php:8.3-apache

WORKDIR /var/www/html


COPY app /var/www/html/app
COPY data /var/www/html/data
COPY public /var/www/html/public
COPY .htaccess /var/www/html/

RUN a2enmod rewrite

RUN chown -R www-data:www-data /var/www/html/data

EXPOSE 80
