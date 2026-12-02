---
title: Меркурий — свой автономный агент на своём сервере
description: "Меркурий — опенсорсный автономный агент: ставится на ваш сервер через Docker Compose, общение — через Telegram. Всё необратимое ждёт вашего подтверждения."
source: references/mercurius/README.ru.md@0fc19d22
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркурия; оформление — DESIGN.md -->

::m-hero
---
install:
  label: Установить на свой сервер
  to: /ru/getting-started/installation
github:
  label: Код на GitHub
  to: https://github.com/opencck/mercurius
imageAlt: Крылатая титановая сандалия — знак Меркурия
tabsLabel: Команды установки
tabs:
  - label: Сервер
    lines:
      - cmd: git clone https://github.com/opencck/mercurius.git
      - cmd: cd mercurius && cp .env.example .env
      - cmd: chmod 600 .env
        comment: затем токен бота, ваш id, ключ модели
      - cmd: docker compose up -d --build
  - label: Модули
    lines:
      - cmd: git submodule update --init --depth 1 services/browser services/media-docs
      - cmd: echo "COMPOSE_PROFILES=browser,media-docs" >> .env
        comment: и BROWSER_TOKEN, MEDIA_DOCS_TOKEN
      - cmd: docker compose up -d --build
facts:
  - Лицензия MIT
  - Говорит по-русски, по-английски и по-китайски
  - OpenRouter, OpenAI, Anthropic, Gemini и ещё 30+ провайдеров
  - Документация для ИИ-агентов по MCP
---
#title
Свой агент. На своём сервере.

#description
Меркурий работает в Docker Compose на машине, которой управляете вы, и выполняет поручения через Telegram-бота: ищет в интернете, пишет код, ведёт серверы по SSH, планирует и тестирует. Всё необратимое ждёт вашего подтверждения.
::

::m-dialog
---
chatLabel: Пример диалога с Меркурием в Telegram
bot:
  name: Меркурий
  status: выполняет поручение
task: Обнови nginx на prod и проверь, что сайт отвечает.
plan: "План: проверить текущую версию, обновить пакет, перезагрузить nginx, запросить главную страницу. Для обновления нужен SSH на prod."
approval:
  title: Нужно подтверждение
  command: ssh prod — apt-get install --only-upgrade nginx
  allow: Разрешить
  always: Разрешать всегда
  deny: Отклонить
result: Готово. nginx обновлён и перезагружен, главная отвечает 200. Команда и её вывод — в журнале сервера.
points:
  - "git push, ssh, выгрузка, HTTP кроме GET, посты в канал и запросы с секретом ждут вашей карточки."
  - "«Разрешать всегда» сохраняет разрешение на это действие и эту цель."
  - "Каждая SSH-команда проходит политику команд и попадает в журнал."
---
#title
Сначала спросит, потом сделает

#description
Вы даёте Меркурию поручение обычными словами. Он строит план, сам делает безопасное и останавливается на карточке, когда действие нельзя отменить.
::

::m-features
---
more:
  label: Читать введение
  to: /ru/getting-started/introduction
items:
  - icon: i-lucide-repeat
    title: Агентский цикл
    text: Инструменты, лимиты ходов, токенов и времени в коде; запуски переживают перезапуск; длинный контекст сжимается.
  - icon: i-lucide-brain
    title: Память
    text: Слои фактов с источниками, поиск по смыслу, /memory и /forget, ночная проверка того, что он помнит.
  - icon: i-lucide-server
    title: Серверы
    text: Хранилище секретов, реестр серверов, SSH с политикой команд и журналом, маршруты через VLESS.
  - icon: i-lucide-globe
    title: Интернет
    text: Поиск через SearXNG, Brave, Tavily или модель с веб-поиском; чтение страниц и документов; браузер в своём контейнере.
  - icon: i-lucide-puzzle
    title: Скиллы и MCP
    text: Каталог скиллов с вашим одобрением, скиллы SKILL.md из GitHub, MCP-серверы по HTTP и stdio в песочнице.
  - icon: i-lucide-calendar-clock
    title: Планировщик и проекты
    text: Задания по расписанию или подписанному webhook, тихие часы; проекты с карточкой, папкой, скиллами и заданиями.
  - icon: i-lucide-users
    title: Участники
    text: Незнакомцы ждут вашего решения; у каждого участника свои инструменты, лимиты, проекты и память.
  - icon: i-lucide-git-fork
    title: Делегирование
    text: Воркеры с чистым контекстом и своими правами, модель под часть, проверяющий для дорогих частей, фоновая работа.
  - icon: i-lucide-sparkles
    title: Самоулучшение
    text: Разбирает свои трассы и предлагает изменения; каждое проходит проверочные задачи и вашу карточку и откатывается.
---
#title
Что он умеет

#description
Один агент для работы, которую иначе делаешь руками в терминале и браузере.
::

::m-route
---
diagramLabel: "Как работает Меркурий: вы пишете в Telegram или через WebSocket API; Меркурий планирует и работает; необратимые действия проходят ваше подтверждение; работа идёт в песочнице, на ваших серверах, в интернете и с выбранными вами моделями."
you:
  title: Вы
  text: Telegram или WebSocket API
core:
  title: Меркурий
  text: планирует, помнит, делегирует
gate: ваше подтверждение
targets:
  - title: Песочница
    text: команды и файлы, в лимитах
  - title: Ваши серверы
    text: SSH с политикой и журналом
  - title: Интернет
    text: поиск, страницы, браузер
  - title: Модели
    text: по ролям, от дешёвой до сильной
---
#title
Как это устроено

#description
Всё работает на вашем сервере: агент, его база PostgreSQL и песочница для команд. Тяжёлое — браузер, документы, видео, речь — необязательные модули, которые вы включаете сами.
::

::m-providers
---
groups:
  - title: Провайдеры моделей по ключу
    names: [OpenRouter, OpenAI, Anthropic, Google Gemini, Vertex AI, AWS Bedrock, Moonshot, DeepSeek, xAI, Z.ai, DashScope, MiniMax, Groq, Nous, NVIDIA, Hugging Face, Fireworks, DeepInfra, Novita, Ollama, любой OpenAI-совместимый]
  - title: Подписки
    names: [Claude через Claude Code, Kimi Code, Antigravity, ChatGPT через Codex, GitHub Copilot]
---
#title
Модели на ваш выбор

#description
Меркурий сам выбирает дешёвую, основную или сильную модель под запрос из заданных вами списков и показывает остатки ключей и подписок в /usage.
::

::m-compare
---
more:
  label: Подробное сравнение
  to: /ru/compare/agents
criterionLabel: Сравнение Меркурия, OpenClaw и Hermes Agent
checkedLabel: Сверено
sourcesLabel: Источники
---
#title
Меркурий, OpenClaw и Hermes Agent

#description
Три опенсорсных агента, которых ставят себе. Они различаются тем, где живут и что ставят на первое место: OpenClaw и Hermes охватывают больше мессенджеров и ставятся одной командой; Меркурий — серверный агент, построенный вокруг вашего подтверждения.
::

::m-agents
---
commands:
  - label: Claude Code
    cmd: claude mcp add --transport http mercurius-docs https://mercurius.opencck.org/mcp
  - label: Любой MCP-клиент
    cmd: https://mercurius.opencck.org/mcp
links:
  - label: /llms.txt
    to: /llms.txt
  - label: /llms-full.txt
    to: /llms-full.txt
---
#title
Документация, которую читает ваш ИИ-ассистент

#description
Эта документация — MCP-сервер: список страниц, чтение страницы и поиск по всем трём языкам. Подключите её к своему ассистенту и спросите, как настроить Меркурий.
::

::m-modules
---
groups:
  - title: Модули и MCP из поставки
    repos:
      - name: mercurius-browser
        text: Chromium — страницы, нажатия, скрипты, скриншоты
        to: https://github.com/opencck/mercurius-browser
      - name: mercurius-media-docs
        text: текст офисных документов и PDF; новые docx, xlsx, pptx
        to: https://github.com/opencck/mercurius-media-docs
      - name: mercurius-media-video
        text: кадры и звук видео для моделей, которые видео не смотрят
        to: https://github.com/opencck/mercurius-media-video
      - name: mercurius-whisper
        text: распознавание речи на своей машине
        to: https://github.com/opencck/mercurius-whisper
      - name: mercurius-claude-code
        text: Claude по подписке владельца через Claude Code
        to: https://github.com/opencck/mercurius-claude-code
      - name: mercurius-telegram-bot-api
        text: файлы до 2000 МБ в Telegram
        to: https://github.com/opencck/mercurius-telegram-bot-api
      - name: mercurius-mcp-ssh, mercurius-mail-mcp
        text: SSH и почта (IMAP и SMTP) — MCP-серверы из поставки
        to: https://github.com/opencck/mercurius-mcp-ssh
  - title: Пакеты
    repos:
      - name: mercurius-llm
        text: единый интерфейс к языковым моделям — инструменты, стриминг, токены и стоимость
        to: https://github.com/opencck/mercurius-llm
      - name: mercurius-memory
        text: факты с версиями и происхождением, вспоминание по ключам и векторам
        to: https://github.com/opencck/mercurius-memory
      - name: mercurius-messenger
        text: интерфейс канала связи и адаптер Telegram Bot API
        to: https://github.com/opencck/mercurius-messenger
      - name: mercurius-search
        text: поиск в интернете за одним интерфейсом, с порядком и кешем
        to: https://github.com/opencck/mercurius-search
      - name: mercurius-peer
        text: связь агентов по A2A с ключами P-256 и подписями
        to: https://github.com/opencck/mercurius-peer
      - name: mercurius-mcp-client
        text: клиент MCP по Streamable HTTP
        to: https://github.com/opencck/mercurius-mcp-client
---
#title
Открыт целиком

#description
Тяжёлое и необязательное живёт в своих репозиториях и включается профилем compose. Компоненты, полезные вне Меркурия, — отдельные пакеты.
::

::m-cta
---
install:
  label: Установить на свой сервер
  to: /ru/getting-started/installation
github:
  label: Код на GitHub
  to: https://github.com/opencck/mercurius
note: Сервер с Docker Compose, около 4 ГБ памяти, бот Telegram и один ключ модели.
---
#title
Заведите своего агента

#description
Клонировать, заполнить .env, запустить контейнеры, написать боту. /doctor скажет, что исправить.
::
