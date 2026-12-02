# Как работает opencck/server внутри проекта

Подробные описания:
- [references/app-module-system.md](../references/app-module-system.md)
- [references/server-router.md](../references/server-router.md)
- [references/channels.md](../references/channels.md)

## Порядок запуска

```
index.php
  ↓
App::getInstance()          # .env, Logger, EventDispatcher, DB
  ↓
->addHandler(fn($app) =>    # Closure получает App
    Server::getInstance(...) # Конфигурация HTTP-сервера
  )
  ↓
->addHandler(fn($app) =>    # Дополнительные модули
    NotificationModule::getInstance()
  )
  ↓
->start()                    # Запуск всех модулей + EventLoop
  ↓
trapSignal(SIGINT, SIGTERM)  # Ожидание сигнала завершения
  ↓
->stop()                     # Graceful shutdown (модули в обратном порядке)
```

## Поток запроса (с Mapper)

```
HTTP Request
  ↓
SocketHttpServer → Router (nikic/fast-route) → route match
  ↓
Middleware stack (Session, Auth, CORS)
  ↓
HTTPHandler.getHandler()
  ↓
SessionMiddleware → создаёт/загружает Session
  ↓
getController(name, request, mapper, session, headers)
  ↓
Controller::getResponse() → Mapper::map(controller)
  ↓
Mapper читает Request body (JSON-RPC), вызывает execute(method, params)
  ↓
Controller method(Input $params) → возвращает данные
  ↓
Mapper::result(data) → JSON Response
```

## WebSocket поток

```
WS Upgrade Request
  ↓
Router → WebsocketHandler
  ↓
SessionMiddleware → Session (из cookie или ?session=)
  ↓
WebsocketClientHandler::handleClient(client, request, response)
  ↓
gateway.addClient(client) → регистрация в WebsocketClientGateway
  ↓
while ($message = $client->receive()) → обработка сообщений
  ↓
EventDispatcher → Channel → gateway.broadcast(payload) → всем клиентам
```

## SSE поток

```
GET /events
  ↓
ClosureRequestHandler → Response с content-type: text/event-stream
  ↓
ReadableIterableStream(generator) → yield "event: ...\ndata: ...\n\n"
```
