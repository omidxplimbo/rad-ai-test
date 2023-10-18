FROM 10.56.16.128:8138/repository/applicationplatform-docker-hosted/php:8.2-apache-rcs
WORKDIR /app
COPY . /app/
RUN composer install 
RUN php artisan config:cache \
    && php artisan config:clear \
    && php artisan l5-swagger:generate
RUN chmod 777 -R  bootstrap/ storage/
EXPOSE 80
