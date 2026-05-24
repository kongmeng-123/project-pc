FROM php:8.2-apache

# Install both mysqli and pdo_mysql in one go
RUN docker-php-ext-install mysqli pdo_mysql

COPY . /var/www/html/