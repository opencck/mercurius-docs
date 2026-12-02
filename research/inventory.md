# Инвентаризация Меркурия для сайта (референс @0fc19d22, 2026-12-02)

Что описывать на сайте и откуда брать. Только чтение `references/mercurius` (BRIEF §6.2). При сверке §5.3 этот файл
обновляется вместе с коммитом.

## Команды бота
Источник: `references/mercurius/src/App/Service/ChatService.php@0fc19d22:L376-L749` (разбор команд), обработчики —
`src/App/Service/*Commands.php`.

| Группа | Команды |
|---|---|
| Беседа | `/start`, `/stop`, `/new`, `/context`, `/effort`, `/ls`, `/stream`, `/streams` |
| Владелец и участники | `/overview`, `/permissions`, `/deny`, `/owner`, `/roles`, `/role`, `/apikey` |
| Отчёты и расход | `/usage`, `/runs`, `/trace`, `/delegation` |
| Память | `/memory`, `/forget`, `/consolidate`, `/dream`, `/aliases`, `/probe` |
| Модели и подписки | `/models`, `/claude`, `/kimi`, `/antigravity`, `/codex`, `/copilot`, `/kilo`, `/minimax`, `/grok` |
| Настройки и обслуживание | `/settings`, `/set`, `/restart`, `/doctor`, `/export`, `/import` |
| Самоулучшение | `/proposals`, `/prompt` |
| Сеть агентов | `/peer`, `/peers` |
| Планировщик и проекты | `/jobs`, `/hook`, `/project`, `/projects`, `/project export\|import` |
| Скиллы и MCP | `/skills`, `/skill`, `/mcp` |
| Серверы и секреты | `/servers`, `/server`, `/audit`, `/secret`, `/secrets`, `/sshkey` |

Описание каждой команды — из текстов i18n (`packages/i18n`) и обработчика; аргументы проверять по коду.

## Инструменты агента
Источник: `src/App/Agent/Tool/<группа>/`.

| Группа | Инструменты |
|---|---|
| Agents | участники, политика участника, запрос инструмента; A2A: call, cancel, delegate, directory, keys, links, orchestrate |
| Files | чтение/запись/поиск файлов, документы, медиа, генерация картинок, контрольные точки |
| Guard | классификатор внешних действий, маскировка секретов, обёртка недоверенных данных, защита адресов |
| Memory | поиск памяти, опыта, истории; предложения фактов, псевдонимы, отзыв, файл памяти, предпочтения |
| Messaging | сообщения, файлы, контент, посты в канал, темы форума, группы |
| Projects | проекты и их задания (создание, управление) |
| Sandbox | команды, git, ключи SSH |
| Self | о себе, контекст беседы, настройки, роли моделей, список моделей, расход, разбор трасс, предложения улучшений, OpenRouter BYOK |
| Servers | серверы, SSH, SQL-запросы |
| Skills | просмотр, сохранение, импорт скиллов; ресурсы MCP |
| Todo | план беседы |
| Web | поиск, чтение страниц, HTTP-запросы, браузер, TCP-проверка |

## Настройки (`.env.example`, 164 переменные)
Группы по комментариям файла: Compose и экземпляры; Telegram (токен, владелец, режим webhook/polling, свой Bot API);
маршруты (VLESS, прокси по сервисам); модели (запасные, роли cheap/main/strong, усилие, контекст); лимиты запуска и
воркеров; песочница (CPU, память, процессы); память; поиск; медиа (vision, video, speech, image, генерация);
модули (browser, media-*, claude-code, antigravity, whisper, llama); планировщик и тихие часы; инициатива и
самопроверка; секреты и метрики; провайдеры (~40 ключей: OpenAI, Anthropic, Bedrock, Gemini, Vertex, Moonshot, Kimi
Code, DeepSeek, xAI, Z.ai, DashScope, MiniMax, Groq, Nous, NVIDIA, HF, Ollama, Fireworks, Copilot и др., свои
OpenAI-совместимые); лимиты расходов; сеть агентов (A2A). Большинство меняется в диалоге (`/settings`, `/set`).

## Модули, MCP, скиллы, пакеты
- Сервисы (`services/`): browser, media-video, media-docs, claude-code, antigravity, whisper, llama, telegram-bot-api.
- MCP из поставки (`mcp/`): ssh, mail, gemini-api.
- Встроенные скиллы (`skills/`): memory-file, skill-creator.
- Пакеты (`packages/`): llm, connectors, messenger, search, i18n, mcp-client, memory, todo, peer.
- В README «Модули» нет `antigravity`, `llama`, `gemini-api` — есть только в каталогах; описание брать из их BRIEF/README.

## Карта документации: страница ← источник
Путь страницы — без префикса языка (`content/en/…`, `content/ru/…`, `content/zh/…`).

| Страница | Источник в референсе |
|---|---|
| `getting-started/introduction` | `README.md`, `brief/requirements.md` |
| `getting-started/installation` | `README.md` «Запуск», `.env.example`, `docker-compose.yml` |
| `getting-started/first-run` | `README.md` п.4, `src/App/Service/Doctor.php` |
| `getting-started/updating` | `README.md` «Обновление», `bin/update.sh`, `bin/backup.sh`, `bin/restore.sh` |
| `getting-started/multiple-instances` | `README.md` «Несколько экземпляров» |
| `features/telegram` | `brief/channels.md` |
| `features/agent-loop` | `brief/agent-loop.md` |
| `features/confirmations` | `brief/participants.md`, `src/App/Agent/Tool/Guard/` |
| `features/participants` | `brief/participants.md` |
| `features/memory` | `brief/memory.md`, `packages/memory` |
| `features/servers` | `brief/servers.md`, `mcp/ssh` |
| `features/internet` | `brief/internet.md`, `packages/search` |
| `features/skills-mcp` | `brief/skills-mcp.md` |
| `features/scheduler-projects` | `brief/scheduler.md` |
| `features/delegation` | `brief/orchestration.md` |
| `features/agent-network` | `brief/network.md`, `packages/peer` |
| `features/websocket-api` | `brief/channels.md`, `src/App/Api/` |
| `features/self-improvement` | `brief/self-improvement.md` |
| `features/export-import` | `brief/operations.md` |
| `models/overview` | `brief/models.md` (выбор, категории, усилие) |
| `models/providers` | `brief/models.md` (провайдеры, Hermes-список, оплата), `.env.example` |
| `models/subscriptions` | `brief/models.md` (Claude, Google по подписке), `services/claude-code`, `services/antigravity` |
| `modules/<имя>` | `services/<имя>/README.md`, `BRIEF.md` модуля |
| `reference/commands` | `src/App/Service/ChatService.php`, `*Commands.php`, i18n |
| `reference/settings` | `.env.example`, `src/App/Settings/SettingsCatalog.php` |
| `reference/tools` | `src/App/Agent/Tool/` |
| `operations/*` | `brief/operations.md` (настройки, язык, трассы и метрики, поставка) |
| `architecture/*` | `brief/architecture.md`, `packages/README.md` |
| `security` | `brief/history.md` (аудит безопасности), `brief/servers.md` |
