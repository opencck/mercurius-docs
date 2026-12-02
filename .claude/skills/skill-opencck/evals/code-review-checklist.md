# OpenCCK Code Review Checklist

Чек-лист для code review нового кода.

## Блокирующие вызовы

- [ ] `sleep()` → `Amp\delay()`
- [ ] `file_get_contents()` HTTP → `$httpClient->request()`
- [ ] `curl_exec()` → `$httpClient->request()`
- [ ] `PDO` / `mysqli` → `Query` / drift-dbal
- [ ] `proc_open()` → `Amp\Process\Process`

## Обработка ошибок

- [ ] `JSON_THROW_ON_ERROR` в json_encode/json_decode
- [ ] Exception с правильным HTTP-кодом (400, 401, 403, 404, 500)
- [ ] `$response->getBody()->buffer()` вызывается (утечка соединений без этого)

## DDD

- [ ] Entity не зависит от HTTP/Repository/Infrastructure
- [ ] Controller не работает с БД напрямую — только через Service
- [ ] Service не форматирует HTTP-ответы

## Singleton

- [ ] `private function __construct()`
- [ ] `private static self $_instance`
- [ ] `public static function getInstance(): self`

## Безопасность

- [ ] Пароли через `password_hash()` / `password_verify()`
- [ ] JWT через `OpenCCK\Infrastructure\API\JWT`
- [ ] Session-based auth через `$session->get('user_id')`
- [ ] Input фильтрация через `$params->get('key', default, Filter::TYPE)`
