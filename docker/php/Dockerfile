FROM php:8.4-fpm
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    build-essential \
    autoconf \
    pkg-config \
    locales \
    vim \
    git \
    curl \
    zip \
    unzip \
    ffmpeg \
    poppler-utils \
    libzip-dev \
    libpq-dev \
    libxml2-dev \
    libicu-dev \
    zlib1g-dev \
    libkrb5-dev \
    libsasl2-dev \
    libssl-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libpng-dev \
    libexif-dev \
    libxslt1-dev \
    libtidy-dev \
    libgmp-dev \
    libldap2-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions && \
    install-php-extensions \
    apcu \
    bcmath \
    bz2 \
    calendar \
    dba \
    exif \
    ffi \
    ftp \
    gd \
    gettext \
    gmp \
    igbinary \
    imagick \
    imap \
    intl \
    ldap \
    mbstring \
    memcached \
    mysqli \
    opcache \
    pcntl \
    pcov \
    pdo_mysql \
    pdo_pgsql \
    pdo_sqlite \
    pgsql \
    posix \
    redis \
    shmop \
    soap \
    sockets \
    sodium \
    sqlite3 \
    sysvmsg \
    sysvsem \
    sysvshm \
    tidy \
    xdebug \
    xsl \
    zip \
    grpc
RUN { \
      echo "pcov.enabled=0"; \
      echo "pcov.directory=/var/www/src"; \
    } > /usr/local/etc/php/conf.d/pcov.ini
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN groupadd -g 1000 www && \
    useradd -u 1000 -ms /bin/bash -g www www
RUN mkdir -p /composer/cache && \
    chown -R www:www /composer && \
    chmod -R 775 /composer
WORKDIR /var/www
COPY --chown=www:www . /var/www
RUN chown -R www-data:www-data /var/www
RUN chmod -R 777 /var/www
USER www
EXPOSE 9000
CMD ["php-fpm"]
