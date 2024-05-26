FROM php:8.1-apache

# Set the working directory
WORKDIR /var/www/html

# Update the keyring and install necessary packages
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        gnupg2 \
        dirmngr \
    && apt-get install -y --no-install-recommends debian-archive-keyring \
    && rm -rf /var/lib/apt/lists/* \
    && apt-key adv --keyserver hkps://keyserver.ubuntu.com --recv-keys 648ACFD622F3D138 \
    && apt-get update \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Linux Library
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpq-dev \
        libzip-dev \
        unzip \
        git \
        curl \
    && docker-php-ext-install pdo_mysql zip bcmath \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*





RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer



COPY composer.json composer.lock ./
COPY database/ database/
COPY resources/ resources/
COPY routes/ routes/
COPY storage/ storage/
COPY app/ app/
COPY bootstrap/ bootstrap/
COPY config/ config/
COPY public/ public/
COPY artisan ./

#check where it is
COPY .env ./

ADD . /var/www/html




# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# PHP Extension
RUN docker-php-ext-install gettext intl pdo_mysql gd

RUN docker-php-ext-configure gd --enable-gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd

CMD ["php artisan serve"]
