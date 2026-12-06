# CLAUDE.md

Официальный сайт агента Mercurius: лендинг + документация на Nuxt 4 + Tailwind + Docus. Весь контекст — в
**[BRIEF.md](BRIEF.md)**; здесь только правила работы и ссылки на пункты брифа.

## Навигация по брифу
- Начало сессии — BRIEF §0 (порядок, передача, открытые вопросы).
- Цель и критерий успеха — §1. Факты о Меркурии — только §2 (а он — из `references/mercurius`).
- Конкуренты и сравнение — §3. Лендинг — §4. Документация — §5. Сверка с Меркурием — §5.3.
- Стек, структура, развёртывание — §6. Репозитории, сервер, домен — §7.
- Решения и прогресс — §8 (новое сверху). Воронка сайта — §9. Состояние подключений — §10. Как писать тексты сайта — §11.1 (пополнять).

## Правила
1. **Один источник правды.** Факты, решения, ответы владельца — в BRIEF (§8 журнал), не сюда и не в чат.
2. **Ссылки в коде.** На бриф — `spec: BRIEF §N.M`; на Меркурий — `ref: references/mercurius/<путь>@<коммит>:L<от>-L<до>`
   (коммит — из `git submodule status`). Пункты брифа не перенумеровывать (BRIEF, вступление).
   На `ROADMAP.md` нигде не ссылаться — он временный. Если для аудита заводится `AUDIT.md`, на него тоже не ссылаться и удалить, когда все замечания закрыты.
3. **Тексты сайта — только из референса.** Возможность, которой нет в `references/mercurius`, на сайт не пишем.
   Страница документации хранит `source:` с коммитом референса (BRIEF §5.2).
4. **`references/` — только чтение.** Работаем только с сайтом: Меркурий не меняем и доработки ему не предлагаем
   (BRIEF §6.2). Сабмодуль лишь обновляем до новых коммитов по сверке (BRIEF §5.3); после — запись в §8.
5. **Сервер чужой наполовину.** На `178.63.70.237` трогаем только `/home/yaon/mercurius-docs` и свой контейнер;
   прокси — Nginx Proxy Manager (BRIEF §6.3). Ничего не перезапускать и не удалять у других проектов.
6. **Секреты не в git.** `.mcp.json` (пароль SSH) — в `.gitignore`, образец — `.mcp.json.example`.
7. **Проверка — вживую.** «Готово» = собрано, открыто в браузере (локально или на домене), скриншот/проверка
   страницы, а не «сборка прошла».
8. **Оформление — по `DESIGN.md`.** Он в корне `opencck/mercurius-ui` (здесь — `references/mercurius/clients/ui/DESIGN.md`,
   BRIEF §4.5). Цвета, шрифты, отступы, радиусы, компоненты берутся оттуда; меняется токен — сначала `DESIGN.md` в
   `mercurius-ui` (там же `npx @google/design.md lint DESIGN.md` без ошибок), затем `app/app.css`/`app/app.config.ts` здесь.
9. **Коммиты** — после законченного шага, по-русски, коротко. Push — когда появится удалённый репозиторий (BRIEF §7.1).

## Скиллы и MCP — когда какой

| Задача | Инструмент |
|---|---|
| Любая новая функция, блок, страница — до кода | `superpowers:brainstorming` → `superpowers:writing-plans` |
| Исполнение плана | `superpowers:executing-plans` / `superpowers:subagent-driven-development` |
| Ошибка, сломанная сборка | `superpowers:systematic-debugging` |
| Перед словами «готово» | `superpowers:verification-before-completion` |
| Ревью изменений | `superpowers:requesting-code-review`, `/code-review` |
| API Nuxt 4, composables, конфиг, модули, деплой | MCP `nuxt` (`search-documentation`, `get-module`, `get-deploy-provider`) — раньше памяти и веб-поиска |
| Компоненты Nuxt UI (на них построен Docus) | MCP `nuxt-ui` (включить: BRIEF §10) |
| Docus: конфиг, MDC-компоненты, i18n, `/mcp`, llms.txt | веб: docus.dev / `github.com/nuxt-content/docus` через `web-fetch` |
| Tailwind 4: тема, токены, тёмная тема | скилл `tailwind` |
| Токены и правила оформления | `DESIGN.md` в `mercurius-ui` (здесь — `references/mercurius/clients/ui/DESIGN.md`) + линтер `npx @google/design.md lint DESIGN.md` |
| Визуальное направление лендинга, вёрстка блоков | скиллы `frontend-design:frontend-design`, `frontend-design` |
| Макеты экранов до вёрстки | MCP `stitch` |
| Графики и таблица сравнения | скилл `dataviz` |
| Исследование конкурентов | `WebSearch`, агент `web-fetch`; живой просмотр и скриншоты — Claude in Chrome (скилл `anthropic-skills:chrome-browser`) |
| Проверка вёрстки на ширинах 320…1900+ в обеих темах | `node scripts/shoot.mjs <url> <папка>` (Chrome без расширения: скриншоты + поиск горизонтального переполнения) |
| Проверка сайта глазами, консоль | Claude in Chrome (когда расширение подключено) |
| Запуск dev-сервера | скилл `run` |
| Вопросы по коду и брифу Меркурия | `/graphify query` по `references/mercurius` (после сборки графа), затем его `BRIEF.md` → `brief/*.md` |
| Чтение PHP-кода Меркурия | скиллы `skill-opencck`, `skill-amphp` |
| Сервер: сборка, Docker, логи | MCP `ssh-mcp` |
| Перед выкладкой | скилл `security-review` (заголовки, секреты, зависимости) |
| Cookie, аналитика, политика ПДн | скилл `skill-compliance` |
| Вычистить невидимый Unicode из текстов сайта | `watermarks-remover:clean-user-facing-text` |
| Отчёт или страница для владельца вне сайта | инструмент Artifact |

Не нужны в этом проекте: Gmail, Google Docs, Claude Docs, `person-agent`, `my-writing-style` (сайт пишется от
имени проекта, а не владельца).
