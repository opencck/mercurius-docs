# Конкуренты: сайты и документация (сверено 2026-12-02)

Сырые данные исследования для BRIEF §3.3. Источник каждого факта — ссылка в строке. Звёзды — на дату сверки.
Цвета и шрифты сайтов не сняты (страницы читались как текст) — живой просмотр с скриншотами — отдельный шаг.

## Сводная таблица

| | OpenClaw | Hermes Agent | nanobot | Agent Zero | OpenHands | Alvin Bot | aidaemon |
|---|---|---|---|---|---|---|---|
| Сайт | [openclaw.ai](https://openclaw.ai/) | [hermes-agent.nousresearch.com](https://hermes-agent.nousresearch.com/) | [nanobot.wiki](https://nanobot.wiki) | [agent-zero.ai](https://www.agent-zero.ai/) | [openhands.dev](https://www.openhands.dev/) | [alvin.alev-b.com](https://alvin.alev-b.com/) | [aidaemon.ai](https://aidaemon.ai/) |
| Документация | [docs.openclaw.ai](https://docs.openclaw.ai/) | [/docs](https://hermes-agent.nousresearch.com/docs/) | [nanobot.wiki/docs](https://nanobot.wiki/docs/latest/getting-started/nanobot-overview) | [/p/docs](https://www.agent-zero.ai/p/docs/) + DeepWiki | [docs.openhands.dev](https://docs.openhands.dev) | handbook на GitHub | [docs.aidaemon.ai](https://docs.aidaemon.ai/) |
| Звёзды GitHub | ~396k | ~268k | ~50.5k | ~20k | ~94.7k | не проверено (репо 404) | 6 |
| Лицензия | MIT | MIT | MIT | MIT | MIT (+ коммерческий Enterprise) | противоречие: MIT в llms.txt, «proprietary» на сайте | MIT |
| Установка на первом экране | да, `curl … \| bash`, вкладки ОС | да, `curl … \| bash`, вкладки ОС | на сайте кнопка, в README `curl … \| sh` | нет (видео + Launcher) | нет, в доках `npm i -g` | да, npm / curl | да, curl / brew |
| Десктоп-приложение | да | да | WebUI | Launcher | Agent Canvas | .dmg | да |
| Каналы | 29 (Telegram, WhatsApp, Discord, Slack, Signal, iMessage…) | 20+ | 15+ | Web UI, Telegram, CLI | GUI, CLI, SDK | 6 | Telegram, Slack, Discord, app |
| Сравнение с другими | нет | да: [/compare](https://hermes-agent.nousresearch.com/compare), таблица, дата «Checked Nov 11, 2026» | нет | только «против закрытых» (ChatGPT, Claude…) | нет | да: [/vs/hermes-openclaw](https://alvin.alev-b.com/vs/hermes-openclaw) | нет |
| Движок доков | вероятно Mintlify | Docusaurus | вероятно Docusaurus | не определён | Mintlify | — | не определён |
| Языки | не проверено | en, zh-Hans | 10, в т.ч. ru и zh | — | en | de, en | en, es, de, pt, fr |
| llms.txt | да (+ `.md` к любой странице) | да (+ llms-full.txt) | да | да | да (+ OpenAPI) | да | не проверено |
| MCP-эндпоинт документации | нет | нет | нет | нет | нет | нет | нет |
| Соцдоказательство | твиты (Наделла, YC), пресса, спонсоры, фонд 501(c)(3) | звёзды, Discord, соцсети | звёзды, партнёры, витрина сообщества | Trendshift, цитата Linux Foundation | звёзды, $20M инвестиций | счётчик установок | — |

## Структура лендингов (порядок блоков)

- **OpenClaw:** герой («The AI that really does things.» + что делает + «No subscription. No hosted tier.») → установка
  во вкладках ОС → десктоп-приложения → отзывы (X) → блог → 6 карточек возможностей → «работает со всем» (каналы, модели)
  → что строят → пресса → рассылка → кто стоит за проектом → спонсоры → сообщество.
- **Hermes:** герой («The Agent That Grows With You» + установка во вкладках) → десктоп → 6 пронумерованных карточек
  (Connect, Remember, Schedule, Delegate, Search, Experiment) → FAQ → цены облака → подвал. Отдельная страница сравнения.
- **nanobot:** герой («Your open-source agent. Everywhere you work.») + 3 опоры → 4 пронумерованных сценария с
  живыми демо-клипами → последние версии → финальный призыв.
- **Agent Zero:** герой + видео установки → Launcher → статьи → стена провайдеров моделей → 6 сценариев использования →
  цитата → архитектура, контекст, RAG → плагины → контакты. Путает пунктами «Token/Wallet» в меню.
- **OpenHands:** минимальная главная: заголовок, 4 пункта (GUI, CLI, SDK, Enterprise), ссылки.
- **Alvin Bot:** герой → «оператор, а не чат-бот» → дорожки → память → возможности → скриншоты → «secure by default» →
  «live proof» → быстрый старт → changelog → рассылка. 4 темы оформления, частицы-лиса.
- **aidaemon:** тёмный «терминальный» герой со скриншотом → приложение → агенты кода → автоматизации → возможности →
  загрузка → быстрый старт.

## Слабые места, которых избегаем

- Расхождение фактов между страницами (Hermes: 5 vs 6 бэкендов, 6 vs 20+ каналов; OpenClaw: 29 vs 20+ каналов, версии
  Node; nanobot: сайт отстаёт от README) → у нас один файл данных для лендинга и доков, факты — из референса.
- Нет живого вида продукта (OpenClaw, Hermes) → показываем реальные диалоги в Telegram: карточку подтверждения, `/doctor`.
- Непроверяемые превосходные степени («the only agent with…») → только проверяемые утверждения со ссылкой.
- Сравнение, написанное в свою пользу (Alvin) → метод, дата, источники по каждой ячейке, честные минусы.
- Документация, пустая без JS (nanobot) → пререндер, у нас это есть по умолчанию.

## Что сейчас решает выбор агента (обзор рынка, 2026-12-02)

По обзорам для покупателей и разборам безопасности 2026 года (многие — от вендоров, цифры не проверены независимо):

- **Человек подтверждает рискованные действия, и это видно в аудите** — каждое действие связано с тем, кто его одобрил;
  нужен «рубильник». [cowork.ink](https://cowork.ink/blog/enterprise-ai-agent-platform-comparison/),
  [sim.chat](https://sim.chat.illinois.edu/library/best-ai-agent-platforms-for-enterprise-teams-2026)
- **Трассировка, стоимость и повтор каждого запуска; проверка изменений агента.**
  [orca.security](https://orca.security/resources/blog/best-ai-agent-runtime-tools-platforms/)
- **Роли, отдельная идентичность агента, данные на своём сервере** против облака.
  [neontri](https://neontri.com/blog/enterprise-ai-agents/), [domo](https://www.domo.com/learn/article/agentic-ai-platforms)
- **Безопасность самостоятельных агентов:** у OpenClaw в 2026 — повторяющиеся обходы подтверждений команд, внедрение
  инструкций через документы и почту, вредоносные скиллы, открытые в интернет экземпляры; песочница и `exec.ask`
  выключены по умолчанию; проект не считает себя границей между враждебными пользователями.
  [arXiv 2603.27517](https://arxiv.org/pdf/2603.27517), [knownsec](https://github.com/knownsec/openclaw-security/blob/main/docs/OpenClaw_Security_Analysis_2026.md),
  [bitdoze](https://www.bitdoze.com/openclaw-security-guide/), [Wikipedia](https://en.wikipedia.org/wiki/OpenClaw)
- **Стоимость и память:** у OpenClaw расход растёт от фоновых проходов (heartbeat), у Hermes — от фонового разбора;
  память Hermes — два маленьких файла, у OpenClaw — растущий каталог с ночной консолидацией.
  [felipefontoura](https://felipefontoura.com/articles/hermes-agent-vs-openclaw/), [mem0](https://mem0.ai/library/integrations/openclaw-vs-hermes-agent-memory-comparison)

Вывод для главной: сравнивать по подтверждению рискованных действий, изоляции исполнения, контролю расходов, лимитам,
работе команды, безопасности скиллов и MCP, проверке изменений поведения, аудиту, памяти, A2A и месту данных. Лицензия
(у всех MIT), установка, каналы и документация для ИИ — не показательны для выбора и остаются только на странице полного
сравнения.
