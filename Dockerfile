FROM php:8.2-apache
RUN apt-get update && apt-get install -y \
    libbz2-dev \
    libzip-dev \
    libxslt-dev \
    libpq-dev \
    libmagickwand-dev \

    && docker-php-ext-install \
    bz2 \
    bcmath \
    calendar \
    exif \
    gettext \
    pcntl \
    shmop \
    sockets \
    sysvmsg \
    sysvsem \
    sysvshm \
    zip \
    pcntl \
    xsl \
    pdo_mysql \
    mysqli \
    pgsql \
    pdo_pgsql \
    opcache \

    && pecl install imagick \

    && docker-php-ext-configure gd --with-freetype --with-jpeg \
	&& docker-php-ext-install -j$(nproc) gd
    
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

