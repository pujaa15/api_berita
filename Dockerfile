# gunakan image resmi php dengan apache
FROM php:8.4-apache 

# install depedensi msql
RUN docker-php-ext-install mysqli pdo pdo_mysql

# salin sourcode ke dalam container
COPY src/ /var/www/html/

#EXPOSE port apache
EXPOSE 80