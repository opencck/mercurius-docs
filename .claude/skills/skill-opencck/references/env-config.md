# Переменные окружения в OpenCCK

## Стандартные переменные (все проекты)

```bash
# HTTP сервер
HTTP_HOST=0.0.0.0
HTTP_PORT=8080
HTTP_DOCUMENT_ROOT=public

# Система
SYS_TIMEZONE=Europe/Moscow
SYS_MEMORY_LIMIT=1024M
SYS_CONNECTION_LIMIT=1000
SYS_CONNECTION_LIMIT_PER_IP=10

# Debug
DEBUG=false
AMP_DEBUG=false
```

## База данных (проекты с MySQL)

```bash
MYSQL_HOST=mysql
MYSQL_PORT=3306
MYSQL_USER=mysql
MYSQL_PASSWORD=mysql
MYSQL_DB=db
```

## Redis

```bash
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=
```

## Session (Redis)

```bash
SESSION_REDIS_HOST=redis
SESSION_REDIS_PORT=6379
SESSION_REDIS_PASSWORD=
```

## Безопасность

```bash
SYS_SECRET=change_me_in_production   # JWT secret key
SYS_AUTH_LOGIN=admin                  # Basic Auth логин
SYS_AUTH_PASSWORD=secret              # Basic Auth пароль
```

## Telegram бот

```bash
TELEGRAM_BOT_TOKEN=
TELEGRAM_BOT_CHAT_ID=
TELEGRAM_BOT_MESSAGE_ALERT=⚠️ {site} — {name} ({type}) недоступен: {value}
TELEGRAM_BOT_MESSAGE_WARNING=⚡ {site} — {name} ({type}) нестабилен: {value}
TELEGRAM_BOT_MESSAGE_SUCCESS=✅ {site} — {name} ({type}) снова доступен: {value}
```

## Мониторинг доступности (Prometheus-экспортёр)

```bash
SYS_METRICS_PREFIX=app_              # Префикс Prometheus метрик
SYS_CHECK_MAX_TRIES=3                 # Попыток перед алертом
```

## DNS-сервис (при работе с IP/CIDR)

```bash
SYS_DNS_RESOLVE_IP4=8.8.8.8,1.1.1.1  # DNS для IPv4
SYS_DNS_RESOLVE_IP6=2001:4860:4860::8888  # DNS для IPv6
SYS_DNS_RESOLVE_CHUNK_SIZE=50         # Домены за одну итерацию
SYS_DNS_RESOLVE_DELAY=100             # Задержка между чанками (мс)
SYS_IP6_SUBNET_PREFIX_CAP=64         # Максимальный префикс IPv6
STORAGE_SAVE_INTERVAL=120             # Интервал сохранения (сек)
GEOIP_PATH=/usr/bin/geoip            # Путь к geoip бинарнику
```

## Внешний REST API (при интеграции с внешними сервисами)

```bash
API_TOKEN=                            # Bearer токен внешнего API
API_ACCOUNT=                          # ID аккаунта (если применимо)
```

## Prometheus

```bash
PROMETHEUS_HOST=http://prometheus:9090
PROMETHEUS_USER=admin
PROMETHEUS_PASSWORD=secret
```

## SMTP (для MailTask)

```bash
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=noreply@example.com
SMTP_PASS=app_password
```

## Docker

```bash
COMPOSE_PROJECT_NAME=myproject
```

## Загрузка в PHP

```php
// В App::__construct()
$dotenv = Dotenv\Dotenv::createImmutable(PATH_ROOT);
$dotenv->safeLoad(); // Не перезаписывает уже установленные переменные

// Чтение с поддержкой quoted strings
function getEnv(string $key): ?string {
    if (!isset($_ENV[$key])) return null;
    // Убрать кавычки: "value" → value
    if (preg_match('/^"(.*)"$/i', $_ENV[$key], $matches)) {
        return $matches[1];
    }
    return $_ENV[$key];
}

// Использование
$port = (int) (getEnv('HTTP_PORT') ?: 8080);
$debug = getEnv('DEBUG') === 'true';
```

## .env.example — шаблон

Каждый проект содержит `.env.example` с дефолтными значениями.
Реальный `.env` добавляется в `.gitignore`.

```bash
# Создать из шаблона
cp .env.example .env
# Отредактировать
nano .env
```
