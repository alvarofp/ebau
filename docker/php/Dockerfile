FROM php:8.3-fpm

ARG UID=1000
ARG GID=1000
ARG USER=laravel

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    curl \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libzip-dev \
    libicu-dev \
    libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    # mbstring ya viene compilada de serie en php:8.3-fpm
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN groupadd -g "${GID}" "${USER}" \
    && useradd -u "${UID}" -g "${GID}" -m -s /bin/bash "${USER}" \
    && sed -i '/^user = /d; /^group = /d' /usr/local/etc/php-fpm.d/www.conf \
    && chown -R "${USER}:${USER}" /var/www

WORKDIR /var/www

USER ${USER}
