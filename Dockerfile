FROM php:8.4-apache

LABEL org.opencontainers.image.source="https://github.com/LucaMZM/Eventos-ModaTix"

RUN docker-php-ext-install pdo_mysql

WORKDIR /var/www/html
COPY index.php ./
COPY model/ model/
COPY module/ module/
COPY view/ view/
