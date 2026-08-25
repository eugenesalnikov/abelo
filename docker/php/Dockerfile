FROM php:8.5-fpm

RUN apt update && apt install -y \
    git \
    unzip \
    libpq-dev \
    libexif-dev \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libonig-dev \
    libmagickwand-dev \
    $PHPIZE_DEPS \
    default-mysql-client \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp

RUN docker-php-ext-install \
    pdo_mysql \
    exif \
    intl \
    zip \
    gd \
    bcmath \
    pcntl

RUN pecl install imagick \
    && docker-php-ext-enable imagick

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ARG UID=1000
ARG GID=1000

RUN groupadd -g ${GID} app && \
    useradd -u ${UID} -g app -m -d /home/app -s /bin/bash app \
