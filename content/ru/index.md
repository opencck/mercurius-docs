---
title: "Меркуриус — личный ИИ-агент на вашем сервере"
description: "Поручайте поиск, документы, публикации, напоминания и серверы обычным сообщением — в Telegram, Slack или своём приложении. Работает на вашем сервере и спрашивает перед важными шагами."
source: references/mercurius/README.ru.md@c6732c4c
seo:
  title: "Личный ИИ-агент на вашем сервере"
  description: "Поручайте поиск, документы, публикации, напоминания и серверы обычным сообщением — в Telegram, Slack или своём приложении. Работает на вашем сервере и спрашивает перед важными шагами."
  ogImage: https://mercurius.opencck.org/images/og-ru.jpg
---
<!-- spec: BRIEF §4.1 — главная: блоки в порядке брифа; факты — README Меркуриуса; оформление — DESIGN.md -->

:m-schema{name="Меркуриус" description="Личный ИИ-агент на вашем сервере: принимает задачи в Telegram, Slack и ваших приложениях и спрашивает перед важными шагами." url="https://mercurius.opencck.org/ru"}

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
  - label: "Установка"
    lines:
      - cmd: "mkdir mercurius && cd mercurius"
        comment: "имя папки — любое"
      - cmd: "git clone https://github.com/opencck/mercurius.git ."
      - cmd: "git submodule update --init --depth 1 packages/llm packages/connectors packages/messenger packages/messenger-slack packages/messenger-telegram packages/search packages/i18n packages/mcp-client packages/memory packages/peer packages/device packages/todo skills/skill-creator skills/memory-file skills/context-compact services/web"
      - cmd: "cp .env.example .env && chmod 600 .env"
        comment: "впишите ключ модели; для Telegram — токен бота и ваш id"
      - cmd: "sed -i \"s/^POSTGRES_PASSWORD=.*/POSTGRES_PASSWORD=$(openssl rand -hex 24)/;s/^SANDBOX_TOKEN=.*/SANDBOX_TOKEN=$(openssl rand -hex 24)/\" .env"
        comment: "пароли базы и песочницы"
      - cmd: "chmod 1777 storage/app storage/browser storage/whisper"
      - cmd: "docker compose up -d --build"
  - label: "Сервисы"
    kind: services
    note: "Отметьте сервисы — команда ниже соберётся сама"
    empty: "отметьте хотя бы один сервис"
    tokensComment: "токены сервисов"
    services:
      - id: web
        name: "Веб-приложение"
        text: "Чат с агентом в браузере и в Telegram Mini App"
        default: true
      - id: browser
        name: "Браузер"
        text: "Открывает сайты, заполняет формы, делает снимки страниц"
        default: true
      - id: media-docs
        name: "Документы"
        text: "Читает PDF и офисные файлы, создаёт таблицы и презентации"
        default: true
      - id: media-video
        name: "Видео"
        text: "Разбирает видео на кадры и звук"
      - id: whisper
        name: "Речь"
        text: "Голосовые — в текст прямо на сервере"
      - id: llama
        name: "Своя модель"
        text: "Модель ИИ на вашем сервере, около 3,5 ГБ оперативной памяти"
  - label: "Настройка"
    kind: models
    prompt: "›"
    note: "модели для простых, обычных и сложных задач: нажмите, чтобы сменить; каждую строку — отдельным сообщением агенту"
    search: "Найти модель"
    levels:
      - key: CHEAP
        label: "простые задачи"
        default: "openrouter:nvidia/nemotron-3.5-lightning:free"
      - key: MAIN
        label: "обычные задачи"
        default: "openrouter:nvidia/nemotron-3.5-super-vl:free"
      - key: STRONG
        label: "сложные задачи"
        default: "openrouter:nvidia/nemotron-3-ultra-550b-a55b:free"
channels:
  label: "Общайтесь в"
  items:
    - { icon: i-simple-icons-telegram, name: Telegram }
    - { icon: i-simple-icons-slack, name: Slack }
    - { icon: i-lucide-app-window, name: Браузер }
    - { icon: i-lucide-monitor, name: Компьютер }
  more: "и в своих приложениях через API"
strip:
  - icon: i-simple-icons-opensourceinitiative
    label: "Бесплатно, открытый код"
  - icon: i-lucide-server
    label: "Работает на вашем сервере"
  - title: "Провайдеры моделей: OpenRouter, OpenAI, Anthropic, Google Gemini, DeepSeek, Moonshot, Qwen, MiniMax, Ollama, Hugging Face, NVIDIA и другие"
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
  - icon: i-simple-icons-modelcontextprotocol
    label: "Подключает ваши сервисы"
---
#title
Автономный и безопасный агент

#description
Пишите Меркуриусу, как помощнику, — в Telegram, Slack или в своём приложении. Он найдёт и сравнит, разберёт документ, напомнит о деле, подготовит пост — спросит перед каждым важным шагом и не потратит больше, чем вы разрешили.
::

::m-audience
---
items:
  - icon: i-lucide-briefcase
    who: "Предпринимателю"
    title: "Бизнес под присмотром"
    text: "Настройте регулярные отчёты о делах компании — агент пришлёт их в удобный чат по вашему расписанию. Сотрудникам — свои права и потолок расходов, а посты в канал выходят только после вашего «да»."
  - icon: i-lucide-megaphone
    who: "Маркетологу"
    title: "От идеи до публикации"
    text: "Изучит сайты и материалы конкурентов, разберёт документы и картинки, сведёт выводы в таблицу или презентацию и подготовит пост — он выйдет, когда вы одобрите."
  - icon: i-lucide-palette
    who: "Дизайнеру"
    title: "От референса до вёрстки"
    text: "Разберёт макет или скриншот — структуру, тексты, элементы, — соберёт визуальные референсы с сайтов и подготовит описание экрана для разработчика. Инструменты дизайна, у которых есть сервер MCP — общий стандарт подключения, — агент подключит с вашего одобрения."
  - icon: i-lucide-code
    who: "Разработчику"
    title: "Код, проекты и серверы"
    text: "Разберётся в незнакомом коде, найдёт причину ошибки и предложит исправление, напишет и доработает код в репозитории проекта. Команды на ваших серверах ждут подтверждения и остаются в журнале."
  - icon: i-lucide-graduation-cap
    who: "Тем, кто учится и исследует"
    title: "Ответ с источниками"
    text: "Поиск сразу в нескольких поисковых сервисах, чтение статей и документов, сводка по теме — и память о том, что уже найдено."
  - icon: i-lucide-house
    who: "Для себя и семьи"
    title: "Меньше мелких дел"
    text: "Напомнить о важном в нужный час, найти и сравнить товары, разобрать голосовое сообщение, заполнить форму на сайте."
notFor:
  text: "Выбираете между ИИ-агентами?"
  link:
    label: "Сравните Меркуриус с OpenClaw и Hermes Agent"
    to: /ru/compare/agents
---
#title
Помощник для любой работы

#description
Меркуриус помогает с рабочими и повседневными делами: ищет и сравнивает, разбирает документы, готовит тексты, следит за сроками. Часть работы он берёт на себя — а у вас остаётся время на главное.
::

::m-features
---
more:
  label: "Как это устроено"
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
    text: Посетители ждут вашего решения; у каждого участника свои права, пределы, проекты и память.
    to: /ru/people/roles
  - icon: i-lucide-network
    title: Работает в команде с другими агентами
    text: Делит задачу между своими помощниками, а по сети передаёт части другим агентам — Меркуриусам и совместимым с открытым протоколом A2A — и собирает итог. Агенты узнают друг друга по ключам, и каждый работает по правилам своего владельца.
    to: /ru/network/a2a
  - icon: i-lucide-sparkles
    title: Учится на своей работе
    text: Разбирает прошлые задачи и предлагает улучшения. Каждое проверяет отдельная модель на тестовых задачах; включается оно с вашего одобрения и откатывается.
    to: /ru/agent/system-prompt
---
#title
Поручите — и занимайтесь своим

#description
Меркуриус сам разбивает задачу на шаги, выбирает инструменты и возвращается с результатом. Вот что он умеет.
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
    title: "Запоминает факты, а не пересказ"
    text: "Каждое утверждение хранится отдельно: откуда оно, насколько ему можно доверять и как менялось. Сказанное вами весит больше, чем вывод агента, а факт, который подвёл, теряет доверие."
  - icon: i-lucide-users
    title: "Отдельно для людей и проектов"
    text: "У каждого человека и проекта своя область памяти. То, что агент узнал в одном разговоре, не всплывает в чужом."
  - icon: i-lucide-filter
    title: "Собирает для задачи только нужное"
    text: "Перед каждым шагом агент складывает вместе ваши правила, профиль, описание проекта и только те факты и прошлые разговоры, что относятся к делу. Ищет по словам и по смыслу в базе данных на вашем сервере — тексты памяти не уходят стороннему сервису."
  - icon: i-lucide-moon-star
    title: "Ночью закрепляет важное"
    text: "Когда включён ночной сон, агент находит копии и противоречия — например, два разных города для одного человека, — а в долгую память переносит то, что вы повторяли в разные дни. Что удалить или исправить, решаете вы; правила он не трогает."
compare:
  caption: "Как устроена память у разных агентов"
  products: ["Меркуриус", "OpenClaw", "Hermes Agent"]
  rows:
    - label: "Как хранится"
      values: ["Отдельные факты с источником, доверием и историей изменений", "Заметки в файлах и записи по дням", "Два небольших файла — заметки и профиль; отдельные факты — только через внешние плагины"]
    - label: "Свои для людей и проектов"
      values: ["Да: у каждого человека и проекта своя память", "Не описано", "Не описано"]
    - label: "Что попадает к модели"
      values: ["Правила, профиль, проект и только факты, относящиеся к сообщению", "Найденные поиском фрагменты заметок", "Оба файла целиком в каждом запросе и поиск по прошлым разговорам"]
    - label: "Поиск по смыслу"
      values: ["На вашем сервере, без стороннего сервиса", "По умолчанию через внешний сервис, можно на своём сервере", "Только через внешние плагины"]
    - label: "Ночная обработка"
      values: ["Находит копии и противоречия; спорное решаете вы", "Включена по умолчанию, переносит важное в файл памяти", "Через отдельный плагин"]
links:
  - { label: Слои памяти, to: /ru/memory/layers }
  - { label: Ночной сон, to: /ru/memory/sleep }
---
#title
Помнит вас, ваши дела и договорённости

#description
Не нужно повторять одно и то же. Меркуриус запоминает факты о вас и ваших проектах, к каждой задаче берёт только нужное, а ночью наводит в памяти порядок. От памяти зависит, насколько точно агент работает, — поэтому она устроена глубже, чем у других.
::

::m-dialog
---
dateLabel: Сегодня
inputLabel: Сообщение
chatLabel: Пример диалога с Меркуриусом
bot:
  name: Меркуриус
  status: бот
task: "Подготовь пост о скидке 20% до воскресенья и опубликуй в канале магазина."
plan: "План: написать текст, подобрать заголовок и опубликовать в канале «Магазин». Публикация — только после вашего подтверждения."
approval:
  title: Нужно подтверждение
  command: "Пост в канал «Магазин»: «Скидка 20% на всё до воскресенья…»"
  allow: Разрешить
  always: Разрешать всегда
  deny: Отклонить
result: "Готово. Пост опубликован в канале «Магазин»."
points:
  - "Публикации, отправка файлов и кода, команды на серверах и запросы с паролями ждут вашего подтверждения."
  - "«Разрешать всегда» действует только для этого действия и этой цели, а не для всего сразу."
  - "Каждая команда на ваших серверах проверяется по правилам и записывается в журнал."
---
#title
Важные шаги — только с вашего согласия

#description
Обычную работу Меркуриус делает сам. Перед тем, что нельзя отменить, — опубликовать, отправить, изменить на сервере, — он показывает, что собирается сделать, и ждёт вашего ответа.
::

::m-route
---
diagramLabel: "Как работает Меркуриус: вы пишете в мессенджере или в своём приложении; Меркуриус планирует и работает; необратимые шаги ждут вашего подтверждения; работа идёт на отдельном рабочем месте агента, на ваших серверах, в интернете и с выбранными вами моделями ИИ."
you:
  title: "Вы"
  text: "Мессенджер или ваше приложение"
core:
  title: "Меркуриус"
  text: "планирует, помнит, распределяет работу"
gate: "ваше подтверждение"
targets:
  - title: "Рабочее место агента"
    text: "отдельное и защищённое, в ваших пределах"
  - title: "Ваши серверы"
    text: "только разрешённые команды, всё в журнале"
  - title: "Интернет"
    text: "поиск, сайты, документы"
  - title: "Модели ИИ"
    text: "простое — недорогим, сложное — сильным"
---
#title
Посланник между вами и вашими делами

#description
Как бог с крылатыми сандалиями на его логотипе, Меркуриус носит поручения туда и обратно: вы пишете ему сообщение, а он сам решает, что нужно, — найти в интернете, поработать с файлами, зайти на ваш сервер или спросить подходящую модель ИИ — и приносит результат.
::

::m-providers
---
groups:
  - title: "По ключу"
    names: [OpenRouter, OpenAI, Anthropic, Google Gemini, Vertex AI, AWS Bedrock, Moonshot, DeepSeek, xAI, Z.ai, DashScope, MiniMax, Groq, Nous, NVIDIA, Hugging Face, Fireworks, DeepInfra, Novita, Ollama, и другие совместимые сервисы]
  - title: "По вашей подписке"
    names: [Claude через Claude Code, Kimi Code, Antigravity, ChatGPT через Codex, GitHub Copilot]
---
#title
Лучшие модели ИИ — на ваш выбор

#description
ChatGPT, Claude, Gemini, DeepSeek и многие другие — по ключу или по подписке, которая у вас уже есть. Простые задачи Меркуриус поручает недорогим моделям, сложные — сильным, не берёт модель, которую вы не выбрали, и показывает в чате, сколько осталось на счету.
::

::m-compare
---
more:
  label: Подробное сравнение
  to: /ru/compare/agents
criterionLabel: Сравнение Меркуриуса, OpenClaw и Hermes Agent
---
#title
Почему Меркуриус, а не другой агент

#description
Агенту доверяют деньги, данные и доступы к серверам. Мы сравнили Меркуриус с OpenClaw и Hermes Agent по одним и тем же вопросам. Если у другого агента чего-то не нашли, честно пишем: «не описано».
::

::m-agents
---
commands:
  - label: Claude Code
    cmd: claude mcp add --transport http mercurius-docs https://mercurius.opencck.org/mcp
  - label: "Любой ассистент с MCP"
    cmd: https://mercurius.opencck.org/mcp
links:
  - label: "Документация для ИИ — кратко"
    to: /llms.txt
  - label: "Документация для ИИ — полностью"
    to: /llms-full.txt
---
#title
Вопросы по установке? Спросите своего ИИ-ассистента

#description
У Меркуриуса подробная документация. Подключите её к своему ИИ-ассистенту — и он сам подскажет, как установить и настроить агента. Подойдёт любой ассистент с поддержкой MCP — общего стандарта подключения внешних источников.
::

::m-modules
---
builtIn:
  title: "Встроено"
  note: "Вместе со всем, о чём рассказано выше"
  items:
    - icon: i-lucide-shield-check
      title: "Защищённое рабочее место"
      text: "Команды агента выполняются отдельно от вашей системы и в заданных вами пределах"
    - icon: i-lucide-send
      title: "Telegram, Slack и ваши приложения"
      text: "Группы, темы, каналы и треды, файлы и кнопки; своё приложение подключается через API"
    - icon: i-lucide-monitor
      title: "Приложение для браузера и компьютера"
      text: "Веб-приложение и клиент для Windows, macOS и Linux: чаты проектов, голосовые сообщения, управление агентом; если разрешите — агент поработает на вашем компьютере"
    - icon: i-lucide-mail
      title: "Почта"
      text: "Читает и отправляет письма из вашего почтового ящика"
    - icon: i-lucide-network
      title: "Сеть агентов"
      text: "Передаёт задачи другим агентам — своим и чужим — и собирает результат"
optional:
  title: "Модули"
  note: "Подключаются, когда понадобятся"
  how: "Модуль подключают на сервере — после этого у агента появляется новый инструмент."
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
      name: "Речь"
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
Всё главное — сразу. Остальное — когда понадобится

#description
Основные возможности работают сразу после установки. Дополнительные модули — браузер, документы, распознавание речи, локальные модели — подключаются на сервере, когда они вам нужны.
::

::m-cta
---
install:
  label: Установить на свой сервер
  to: /ru/getting-started/installation
github:
  label: Код на GitHub
  to: https://github.com/opencck/mercurius
note: Понадобятся свой сервер и ключ хотя бы одной модели ИИ. Пошаговая инструкция — в документации.
---
#title
Дайте ему крылья. Ключи оставьте себе.

#description
Скачайте Меркуриус с GitHub, подключите ключ модели и свои сервисы, запустите агента на своём сервере — и давайте ему задачи. О ходе работы и результатах он будет сообщать сам.
::
