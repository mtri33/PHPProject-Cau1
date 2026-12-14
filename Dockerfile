FROM php:8.2-apache

WORKDIR /var/www/html
COPY . /var/www/html

EXPOSE 80
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf; sed -i \"s/:80>/:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
