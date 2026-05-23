FROM php:8.2-apache

# Copiar todos los archivos del proyecto al contenedor
COPY . /var/www/html/

# Exponer el puerto estándar de Apache
EXPOSE 80

# Asegurar los permisos correctos para que Apache lea los archivos
RUN chown -R www-data:www-data /var/www/html