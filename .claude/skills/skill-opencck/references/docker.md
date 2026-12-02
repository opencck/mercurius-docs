# Docker в OpenCCK

## Dockerfile — стандартный

```dockerfile
FROM php:8.1-cli

# Системные зависимости
RUN apt-get update && apt-get install -y \
    libev-dev \
    libpcre3-dev \
    git \
    unzip \
    curl \
    ipcalc \
    whois \
    iputils-ping \
    && rm -rf /var/lib/apt/lists/*

# PHP расширения
RUN docker-php-ext-install pcntl sockets
RUN pecl install ev && docker-php-ext-enable ev

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# php.ini оптимизации для async сервера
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
```

## docker-compose.yml — полный стек

```yaml
version: '3.8'

services:
  api:
    build: .
    restart: unless-stopped
    ports:
      - "8080:8080"
    env_file: .env
    environment:
      - HTTP_HOST=0.0.0.0
      - HTTP_PORT=8080
    volumes:
      - ./storage:/app/storage
    depends_on:
      mysql:
        condition: service_healthy
      redis:
        condition: service_started
    networks:
      - internal

  nginx:
    image: nginx:alpine
    restart: unless-stopped
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx/conf.d:/etc/nginx/conf.d
      - ./nginx/ssl:/etc/nginx/ssl
    depends_on:
      - api
    networks:
      - internal

  mysql:
    image: mariadb:10.11
    restart: unless-stopped
    environment:
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD:-root}
      MYSQL_DATABASE: ${MYSQL_DB:-db}
      MYSQL_USER: ${MYSQL_USER:-mysql}
      MYSQL_PASSWORD: ${MYSQL_PASSWORD:-mysql}
    volumes:
      - mysql_data:/var/lib/mysql
      - ./mysql/init:/docker-entrypoint-initdb.d
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      timeout: 10s
      retries: 5
    networks:
      - internal

  redis:
    image: redis:7-alpine
    restart: unless-stopped
    command: redis-server --appendonly yes
    volumes:
      - redis_data:/data
    networks:
      - internal

volumes:
  mysql_data:
  redis_data:

networks:
  internal:
    driver: bridge
```

## docker-compose.dev.yml — для разработки

```yaml
version: '3.8'

services:
  api:
    build: .
    volumes:
      - .:/app  # mount всего проекта для hot reload
    environment:
      - DEBUG=true
      - AMP_DEBUG=true
    command: ["php", "-d", "opcache.enable=0", "index.php"]
```

## Nginx конфигурация для WebSocket + SSE

```nginx
# nginx/conf.d/default.conf
upstream api {
    server api:8080;
}

server {
    listen 80;
    server_name example.com;

    location / {
        proxy_pass http://api;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;

        # WebSocket upgrade
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";

        # SSE: отключить буферизацию
        proxy_buffering off;
        proxy_cache off;
        proxy_read_timeout 3600s;
    }
}
```

## Ключевые php.ini настройки для AMPHP

| Параметр | Значение | Зачем |
|----------|----------|-------|
| `opcache.jit=1255` | 1255 | JIT компиляция для async hot paths |
| `opcache.jit_buffer_size=256M` | 256M | Буфер JIT |
| `pcntl` extension | включён | trapSignal для graceful shutdown |
| `sockets` extension | включён | Работа с сокетами |
| `ev` extension | рекомендован | Нативный event loop (быстрее uv) |
| `memory_limit` | 1024M+ | Singleton storage в памяти |
| `assert.exception=1` | 1 | Assertions бросают Exception |

## PHP расширения

```bash
# Обязательные
pcntl       # Signal handling (SIGINT, SIGTERM)
sockets     # Low-level socket operations

# Рекомендуемые
ev          # libev event loop backend (fastest)
fileinfo    # MIME type detection
libxml      # XML parsing (некоторые API)

# Для DNS
ext-intl    # Internationalized domain names
```

## Переменные окружения — полный список

Смотри [env-config.md](env-config.md) для полного списка.
