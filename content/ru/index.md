---
title: "Меркуриус — автономный ИИ-агент на своём сервере в Telegram"
description: "Опенсорсный ИИ-агент на вашем сервере, управляется из Telegram. Выполняет команды в песочнице, спрашивает перед необратимым, держит жёсткие лимиты расходов."
source: references/mercurius/README.ru.md@0fc19d22
seo:
  title: "Автономный безопасный ИИ-агент на своём сервере"
  description: "Опенсорсный ИИ-агент на вашем сервере, управляется из Telegram. Выполняет команды в песочнице, спрашивает перед необратимым, держит жёсткие лимиты расходов."
  ogImage: https://mercurius.opencck.org/images/og-ru.jpg
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркуриуса; оформление — DESIGN.md -->

:m-schema{name="Меркуриус" description="Опенсорсный автономный ИИ-агент на вашем сервере, работает через Telegram." url="https://mercurius.opencck.org/ru"}

::m-hero
---
install:
  label: Установить на свой сервер
  to: /ru/getting-started/installation
github:
  label: Код на GitHub
  to: https://github.com/opencck/mercurius
imageAlt: Крылатая титановая сандалия — знак Меркуриуса
tabsLabel: Команды установки
copyLabel: Нажмите, чтобы скопировать
copiedLabel: Скопировано
tabs:
  - label: "Сервер"
    lines:
      - cmd: "git clone https://github.com/opencck/mercurius.git"
      - cmd: "cd mercurius && cp .env.example .env"
      - cmd: "chmod 600 .env"
        comment: "затем токен бота, ваш id, ключ модели"
      - cmd: "docker compose up -d --build"
  - label: "Сервисы"
    lines:
      - cmd: "git submodule update --init --depth 1 services/browser services/media-docs"
      - cmd: "echo \"COMPOSE_PROFILES=browser,media-docs\" >> .env"
        comment: "и BROWSER_TOKEN, MEDIA_DOCS_TOKEN"
      - cmd: "docker compose up -d --build"
  - label: "Обновление"
    lines:
      - cmd: "bin/update.sh"
        comment: "сначала копия, затем git pull, сабмодули, сборка и запуск"
  - label: "Копия"
    lines:
      - cmd: "bin/backup.sh"
        comment: "база, данные и .env; хранятся последние 7 копий"
      - cmd: "bin/restore.sh backups/<время>"
  - label: "A2A"
    lines:
      - cmd: "echo \"A2A_TOKEN=$(openssl rand -hex 32)\" >> .env"
        comment: "токен, с которым к этому агенту подключается ведущий"
      - cmd: "docker compose up -d"
  - label: "Telegram"
    prompt: "›"
    lines:
      - cmd: "/doctor"
        comment: "проверка ключей, миграций, песочницы, модулей, диска"
      - cmd: "/set LLM_MAIN_MODELS openrouter:<модель>"
      - cmd: "/models"
      - cmd: "/usage"
        comment: "расход и остатки ключей и подписок"
strip:
  - icon: i-simple-icons-opensourceinitiative
    label: MIT
  - icon: i-lucide-languages
    label: Мультиязычность
  - title: "Провайдеры моделей: OpenRouter, OpenAI, Anthropic, Google Gemini, DeepSeek, Moonshot, Qwen, MiniMax, Ollama, Hugging Face, NVIDIA и ещё 20"
    providers:
      - { icon: i-simple-icons-openrouter, name: OpenRouter }
      - { icon: i-simple-icons-openai, name: OpenAI }
      - { icon: i-simple-icons-anthropic, name: Anthropic }
      - { icon: i-simple-icons-googlegemini, name: Google Gemini }
      - { icon: i-simple-icons-deepseek, name: DeepSeek }
      - { icon: i-simple-icons-moonshotai, name: Moonshot }
      - { icon: i-simple-icons-qwen, name: Qwen }
      - { icon: i-simple-icons-minimax, name: MiniMax }
      - { icon: i-simple-icons-ollama, name: Ollama }
      - { icon: i-simple-icons-huggingface, name: Hugging Face }
      - { icon: i-simple-icons-nvidia, name: NVIDIA }
    more: "+20"
  - icon: i-simple-icons-modelcontextprotocol
    label: Подключение сервисов (MCP)
---
#title
Автономный и безопасный агент

#description
Меркуриус — опенсорсный агент, который живёт на вашем сервере и работает через Telegram: ищет информацию, пишет код, ведёт серверы и проекты, выполняет задания по расписанию. Перед тем, что нельзя отменить, он спрашивает вас, а пределы на задачу и расходы, которые задаёте вы, не дают зависшей задаче превратиться в счёт.
::

::m-audience
---
items:
  - icon: i-lucide-server-cog
    who: Разработчики и админы
    title: Ведёте серверы и проекты
    text: "Поручаете из Telegram: обновить программу на сервере, проверить сайт, разобраться в ошибке. Каждая команда на ваших серверах ждёт вашего подтверждения и остаётся в журнале."
  - icon: i-lucide-users
    who: Небольшие команды
    title: Нужен один агент на всех
    text: "У каждого участника свои права, пределы, проекты и память. В групповом чате у проекта может быть своя тема. Незнакомцы ждут вашего решения."
  - icon: i-lucide-calendar-clock
    who: Регулярная работа
    title: Одно и то же каждый день
    text: "Задания по расписанию или по сигналу от другой системы. Результат приходит в чат, где задание поставлено, а ночной отчёт не разбудит вас — дождётся конца тихих часов."
  - icon: i-lucide-key-round
    who: Осторожные с данными
    title: Ключи не отдаёте чужому сервису
    text: "Агент работает на вашем сервере. Пароли и ключи хранятся там же, и модель видит только их названия, а не значения. Используются только те модели, которые выбрали вы."
notFor:
  text: "Не подойдёт, если нужен помощник на ноутбуке без сервера или в другом мессенджере: Меркуриус работает на сервере и общается через Telegram и свой программный интерфейс."
  link:
    label: Сравнение с OpenClaw и Hermes Agent
    to: /ru/compare/agents
---
#title
Кому нужен Меркуриус

#description
Тем, у кого есть свой сервер и работа, которую хочется поручать из чата, — не отдавая ключи чужому сервису и не теряя контроль над тем, что агент делает.
::

::m-features
---
more:
  label: Читать введение
  to: /ru/getting-started/introduction
items:
  - icon: i-lucide-repeat
    title: Доводит задачу до конца
    text: Разбивает работу на шаги и выполняет их в пределах времени и расходов, которые задали вы. Начатая задача продолжится и после перезапуска сервера.
    to: /ru/agent/agent-loop
  - icon: i-lucide-brain
    title: Помнит важное
    text: Хранит факты с источником и степенью доверия — отдельно для каждого человека и проекта — и ночью проверяет память на копии и противоречия.
    to: /ru/memory/layers
  - icon: i-lucide-server
    title: Работает с вашими серверами
    text: Подключается к серверам по защищённому каналу, выполняет только разрешённые команды и записывает каждую в журнал. Пароли лежат в отдельном хранилище.
  - icon: i-lucide-globe
    title: Ищет и читает в интернете
    text: Ищет через несколько поисковых сервисов, читает страницы и документы, а на сайтах, где нужно нажимать и заполнять, работает в своём браузере.
  - icon: i-lucide-puzzle
    title: Осваивает новые навыки и сервисы
    text: Ставит навыки и подключает внешние инструменты сам, а в работу они попадают только после вашего одобрения.
  - icon: i-lucide-calendar-clock
    title: Работает по расписанию и ведёт проекты
    text: Выполняет задания по расписанию или по сигналу от другой системы, соблюдает тихие часы; у каждого проекта своя карточка, папка, навыки и задания.
  - icon: i-lucide-users
    title: Работает с командой
    text: Незнакомцы ждут вашего решения; у каждого участника свои права, пределы, проекты и память.
    to: /ru/people/roles
  - icon: i-lucide-git-fork
    title: Делит работу между помощниками
    text: Поручает части задачи помощникам со своими правами, подбирает модель под каждую часть и отдаёт дорогие результаты на проверку.
  - icon: i-lucide-sparkles
    title: Учится на своей работе
    text: Разбирает прошлые задачи и предлагает улучшения. Каждое проверяет отдельная модель на тестовых задачах; включается оно с вашего одобрения и откатывается.
    to: /ru/agent/system-prompt
---
#title
Что умеет Меркуриус

#description
Главное, что агент делает для вас. Как это настроить — в документации.
::

::m-memory
---
layersTitle: Что агент знает, когда берётся за задачу
layers:
  - { tone: always, title: Правила и личность, text: "Задаёте вы; сам агент их не меняет" }
  - { tone: always, title: Профиль и рабочая сводка, text: "Кто вы и как с вами работать; новое — с вашего согласия" }
  - { tone: project, title: Проект, text: "Цель, решения и открытые задачи — для того, кто сейчас пишет" }
  - { tone: search, title: Факты, text: "Только те, что относятся к сообщению" }
  - { tone: search, title: История и опыт, text: "Прошлые разговоры и удачные приёмы — когда нужны" }
steps:
  - icon: i-lucide-file-check
    title: Запоминает факты, а не пересказ
    text: "Каждое утверждение хранится отдельно: откуда оно, насколько ему можно доверять и как менялось. Сказанное вами весит больше, чем вывод агента, а факт, который подвёл, теряет доверие."
  - icon: i-lucide-users
    title: Отдельно для людей и проектов
    text: "У каждого человека и проекта своя область памяти. То, что агент узнал в одном разговоре, не всплывает в чужом."
  - icon: i-lucide-filter
    title: Берёт в работу только нужное
    text: "Перед каждым шагом агент ищет по словам и по смыслу и передаёт модели только то, что относится к делу. Лишнее не раздувает счёт и не сбивает модель. Поиск по смыслу работает на вашем сервере — тексты памяти не уходят стороннему сервису."
  - icon: i-lucide-moon-star
    title: Ночью наводит порядок
    text: "Когда включён ночной сон, агент находит копии и противоречия — например, два разных города для одного человека. Что удалить или исправить, решаете вы; правила он при этом не трогает."
links:
  - { label: Слои памяти, to: /ru/memory/layers }
  - { label: Ночной сон, to: /ru/memory/sleep }
---
#title
Как Меркуриус помнит

#description
От памяти зависит, с чем агент приходит к каждой задаче. Меркуриус хранит не пересказ разговоров, а отдельные факты с источником и степенью доверия — и перед каждым шагом берёт только то, что относится к делу.
::

::m-dialog
---
dateLabel: Сегодня
inputLabel: Сообщение
chatLabel: Пример диалога с Меркуриусом в Telegram
bot:
  name: Меркуриус
  status: бот
task: Обнови nginx на prod и проверь, что сайт отвечает.
plan: "План: проверить текущую версию, обновить пакет, перезагрузить nginx, запросить главную страницу. Для обновления нужен доступ к серверу `prod`."
approval:
  title: Нужно подтверждение
  command: ssh prod — apt-get install --only-upgrade nginx
  allow: Разрешить
  always: Разрешать всегда
  deny: Отклонить
result: Готово. nginx обновлён и перезагружен, главная отвечает 200. Команда и её вывод — в журнале сервера.
points:
  - "Отправка кода, команды на серверах, выгрузка файлов, посты в канал и запросы с паролями ждут вашего подтверждения."
  - "«Разрешать всегда» запоминает разрешение только на это действие и эту цель."
  - "Каждая команда на сервере проверяется по правилам и записывается в журнал."
---
#title
Ключи остаются у вас

#description
Безопасную часть Меркуриус делает сам. Когда шаг выходит наружу — отправить код, выполнить команду на сервере, послать запрос, — он показывает, что именно хочет сделать, и ждёт.
::

::m-route
---
diagramLabel: "Как работает Меркуриус: вы пишете в Telegram или через WebSocket API; Меркуриус планирует и работает; необратимые действия проходят ваше подтверждение; работа идёт в песочнице, на ваших серверах, в интернете и с выбранными вами моделями."
you:
  title: Вы
  text: Telegram или WebSocket API
core:
  title: Меркуриус
  text: планирует, помнит, делегирует
gate: ваше подтверждение
targets:
  - title: Песочница
    text: команды и файлы, в лимитах
  - title: Ваши серверы
    text: команды по правилам и с журналом
  - title: Интернет
    text: поиск, страницы, браузер
  - title: Модели
    text: по ролям, от дешёвой до сильной
---
#title
Посланник между чатом и серверами

#description
Как бог, чьи крылатые сандалии у него на логотипе, Меркуриус носит поручения между мирами: из вашего Telegram — в песочницу, на ваши серверы, в интернет и к моделям — и возвращается с результатом. Всё работает на вашем сервере.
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
Любые модели. Только разрешённые вами

#description
Разложите модели по категориям — дешёвая, основная, сильная, зрение, речь, поиск. Меркуриус выбирает внутри ваших списков под каждый запрос и не вызывает модель, которую вы не назвали. Остатки ваших ключей и подписок видны прямо в чате.
::

::m-compare
---
more:
  label: Подробное сравнение
  to: /ru/compare/agents
criterionLabel: Сравнение Меркуриуса, OpenClaw и Hermes Agent
---
#title
Где агенты на самом деле отличаются

#description
Агенты получают доступ к серверам, деньгам и другим людям. Мы сравнили Меркуриус с OpenClaw и Hermes Agent по одним и тем же вопросам — от подтверждения рискованных действий до памяти. Если в документации другого агента чего-то не нашли, так и пишем: «не описано».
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
Подключите документацию к своему ассистенту

#description
У Меркуриуса подробная документация, и её можно подключить к вашему ИИ-ассистенту через MCP — общий способ давать ассистентам внешние источники. Тогда ассистент сам найдёт, как установить и настроить Меркуриус.
::

::m-modules
---
builtIn:
  title: "Встроено"
  note: "Работает сразу после установки"
  items:
    - icon: i-lucide-box
      title: "Агент и его база"
      text: "Сам агент, база данных и изолированная среда для команд"
    - icon: i-lucide-send
      title: "Telegram и программный интерфейс"
      text: "Группы, темы, каналы, файлы и кнопки; подключение других программ"
    - icon: i-lucide-brain
      title: "Память и ночной сон"
      text: "Факты с источниками, поиск по смыслу, ночная проверка"
    - icon: i-lucide-calendar-clock
      title: "Расписание и проекты"
      text: "Задания по времени или по сигналу, тихие часы"
    - icon: i-lucide-globe
      title: "Поиск и чтение страниц"
      text: "Несколько поисковых сервисов или модель с поиском"
    - icon: i-lucide-puzzle
      title: "Навыки и внешние инструменты"
      text: "Каталог навыков; подключение сервисов через MCP"
    - icon: i-lucide-terminal
      title: "Серверы и почта"
      text: "Готовые инструменты для работы с серверами и почтовым ящиком"
    - icon: i-lucide-network
      title: "Сеть агентов"
      text: "Связь с другими агентами — Меркуриусами и не только"
optional:
  title: "Модули"
  note: "Подключаются, когда понадобятся"
  how: "Модули подключаются на сервере, в общей конфигурации агента. Когда модуль запущен, у агента появляется его инструмент."
  howLink:
    label: "Как подключить модуль"
    to: "https://github.com/opencck/mercurius/blob/master/README.ru.md#модули"
  items:
    - icon: i-lucide-app-window
      name: "Браузер"
      text: "Открывает сайты, нажимает, заполняет формы и делает снимки страниц"
      to: https://github.com/opencck/mercurius-browser
    - icon: i-lucide-file-text
      name: "Документы"
      text: "Читает офисные документы и PDF, создаёт таблицы, тексты и презентации"
      to: https://github.com/opencck/mercurius-media-docs
    - icon: i-lucide-film
      name: "Видео"
      text: "Разбирает видео на кадры и звук для моделей, которые видео не смотрят"
      to: https://github.com/opencck/mercurius-media-video
    - icon: i-lucide-mic
      name: "Распознавание речи"
      text: "Переводит голосовые сообщения в текст прямо на вашем сервере"
      to: https://github.com/opencck/mercurius-whisper
    - icon: i-simple-icons-anthropic
      name: "Claude по подписке"
      text: "Модели Claude по вашей подписке, без отдельного ключа"
      to: https://github.com/opencck/mercurius-claude-code
    - icon: i-simple-icons-googlegemini
      name: "Google по подписке"
      text: "Модели Google по вашей подписке Antigravity"
      to: https://github.com/opencck/mercurius-antigravity
    - icon: i-lucide-cpu
      name: "Локальные модели"
      text: "Модели, которые работают на вашем сервере"
      to: https://github.com/opencck/mercurius-llama
    - icon: i-lucide-paperclip
      name: "Большие файлы в Telegram"
      text: "Свой сервер Telegram для файлов до 2 ГБ"
      to: https://github.com/opencck/mercurius-telegram-bot-api
code:
  label: "Код Меркуриуса на GitHub"
  to: https://github.com/opencck/mercurius
---
#title
Готовые функции и подключаемые модули

#description
Основное работает сразу после установки. Тяжёлые инструменты — браузер, распознавание речи, локальные модели — живут отдельно и подключаются, когда понадобятся.
::

::m-cta
---
install:
  label: Установить на свой сервер
  to: /ru/getting-started/installation
github:
  label: Код на GitHub
  to: https://github.com/opencck/mercurius
note: Нужны свой сервер, бот в Telegram и ключ хотя бы одной модели. Подробности — в инструкции по установке.
---
#title
Дайте ему крылья. Ключи оставьте себе.

#description
Скачайте код Меркуриуса с GitHub, впишите в настройки своего бота и ключ модели и запустите агента на сервере. Дальше давайте ему задачи в Telegram — он сообщит о ходе работы и результатах.
::
