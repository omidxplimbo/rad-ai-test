FROM php:8.2-apache

# نصب وابستگی‌های سیستم‌عامل، ابزارهای کامپایل و کتابخانه C زوکیپر
RUN apt-get update && apt-get install -y \
    libbz2-dev \
    libzip-dev \
    libxslt-dev \
    libpq-dev \
    libmagickwand-dev \
    libzookeeper-mt-dev \
    build-essential \
    && docker-php-ext-install bz2 bcmath calendar exif gettext pcntl shmop sockets sysvmsg sysvsem sysvshm zip xsl pdo_mysql mysqli pgsql pdo_pgsql opcache \
    && pecl install imagick && docker-php-ext-enable imagick \
    && pecl install zookeeper && docker-php-ext-enable zookeeper \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# تنظیمات بهینه php.ini برای جلوگیری از خراب شدن خروجی توسط کدهای قدیمی
RUN cp /usr/local/etc/php/php.ini-development /usr/local/etc/php/php.ini \
    && sed -i 's/display_errors = On/display_errors = Off/g' /usr/local/etc/php/php.ini \
    && sed -i 's/error_reporting = .*/error_reporting = E_ALL \& ~E_DEPRECATED \& ~E_NOTICE/g' /usr/local/etc/php/php.ini
    
WORKDIR /var/www/html

# تغییر مسیر پیش‌فرض آپاچی به پوشه public لاراول و فعال کردن mod_rewrite
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/apache2.conf \
    && a2enmod rewrite

# کپی کردن اسکریپت ورود استاندارد شده (بدون نیاز به اسکریپت‌های واسط)
COPY .docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]