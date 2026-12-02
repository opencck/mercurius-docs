FROM php:8.1-cli

RUN apt-get update && apt-get install -y \
    libev-dev git unzip curl \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pcntl sockets
RUN pecl install ev && docker-php-ext-enable ev

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN echo "opcache.enable=1" >> /usr/local/etc/php/php.ini && \
    echo "opcache.jit_buffer_size=256M" >> /usr/local/etc/php/php.ini && \
    echo "opcache.jit=1255" >> /usr/local/etc/php/php.ini && \
    echo "assert.exception=1" >> /usr/local/etc/php/php.ini && \
    echo "zend.assertions=1" >> /usr/local/etc/php/php.ini && \
    echo "memory_limit=1024M" >> /usr/local/etc/php/php.ini

WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --no-dev --optimize-autoloader
COPY . .

EXPOSE 8080
CMD ["php", "index.php"]
