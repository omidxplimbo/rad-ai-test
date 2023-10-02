FROM 10.56.16.128:8138/repository/applicationplatform-docker-hosted/php:8.2-apache-rcs
COPY . .
RUN composer install 
RUN php artisan l5-swagger:generate
RUN chmod 777 -R  bootstrap/ storage/
