FROM php:8.2-apache


WORKDIR /var/www/html
# Mod Rewrite
RUN a2enmod rewrite

RUN apt-get update -y && apt-get install -y ntpdate && ntpdate -u pool.ntp.org

# Update GPG keys
RUN apt-key adv --keyserver keyserver.ubuntu.com --recv-keys 648ACFD622F3D138
RUN apt-key adv --keyserver keyserver.ubuntu.com --recv-keys 04EE7237B7D453EC

# Use `--allow-releaseinfo-change` to handle changes in release info
RUN apt-get update --allow-releaseinfo-change

# Ensure sources.list is correctly set up
RUN echo "deb http://deb.debian.org/debian bookworm main" > /etc/apt/sources.list
RUN echo "deb-src http://deb.debian.org/debian bookworm main" >> /etc/apt/sources.list
RUN echo "deb http://deb.debian.org/debian-security bookworm-security main" >> /etc/apt/sources.list
RUN echo "deb-src http://deb.debian.org/debian-security bookworm-security main" >> /etc/apt/sources.list


# Linux Library
RUN apt-get update -y && apt-get install -y \
    libicu-dev \
    libmariadb-dev \
    unzip zip \
    zlib1g-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev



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
