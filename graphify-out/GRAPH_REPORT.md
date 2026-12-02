# Graph Report - mercurius-site  (2026-12-02)

## Corpus Check
- 1487 files · ~1,369,164 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 75 file(s) not represented in the graph (top: (none) 34, .scss 28, .example 5)

## Summary
- 55 nodes · 52 edges · 10 communities
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `5e82c176`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ROADMAP — сайт Mercurius (временный файл)
- BRIEF — сайт Mercurius (mercurius-site)
- 4. Лендинг
- Конкуренты: сайты и документация (сверено 2026-12-02)
- 0. Старт сессии
- 1. Цель
- 2. Факты о Меркурии (говорить только это)
- 3. Конкуренты и сравнение
- 5. Документация
- 6. Техника

## God Nodes (most connected - your core abstractions)
1. `BRIEF — сайт Mercurius (mercurius-site)` - 12 edges
2. `ROADMAP — сайт Mercurius (временный файл)` - 11 edges
3. `4. Лендинг` - 6 edges
4. `0. Старт сессии` - 4 edges
5. `1. Цель` - 4 edges
6. `2. Факты о Меркурии (говорить только это)` - 4 edges
7. `3. Конкуренты и сравнение` - 4 edges
8. `5. Документация` - 4 edges
9. `6. Техника` - 4 edges
10. `Конкуренты: сайты и документация (сверено 2026-12-02)` - 4 edges

## Surprising Connections (you probably didn't know these)
- None detected - all connections are within the same source files.

## Communities (10 total, 0 thin omitted)

### Community 0 - "ROADMAP — сайт Mercurius (временный файл)"
Cohesion: 0.17
Nodes (11): ROADMAP — сайт Mercurius (временный файл), Последний пункт, Этап 0. Основа, Этап 1. Исследование конкурентов (до любой вёрстки), Этап 2. Контент из референса, Этап 3. Дизайн, Этап 4. Каркас сайта, Этап 5. Лендинг (+3 more)

### Community 1 - "BRIEF — сайт Mercurius (mercurius-site)"
Cohesion: 0.25
Nodes (7): 10. Инструменты, 7.1 Репозитории, 7.2 Сервер и домен, 7. Аккаунты и ресурсы (без секретов), 8. Журнал (новое сверху), 9. Воронка сайта и метрики, BRIEF — сайт Mercurius (mercurius-site)

### Community 2 - "4. Лендинг"
Cohesion: 0.33
Nodes (6): 4.1 Блоки главной (после §3.3; согласовать с владельцем), 4.2 Сравнение, 4.3 Тексты, 4.4 Языки, 4.5 Бренд и стиль, 4. Лендинг

### Community 3 - "Конкуренты: сайты и документация (сверено 2026-12-02)"
Cohesion: 0.40
Nodes (4): Конкуренты: сайты и документация (сверено 2026-12-02), Сводная таблица, Слабые места, которых избегаем, Структура лендингов (порядок блоков)

### Community 4 - "0. Старт сессии"
Cohesion: 0.50
Nodes (4): 0.1 Порядок, 0.2 Передача (новое сверху), 0.3 Открытые вопросы (по важности), 0. Старт сессии

### Community 5 - "1. Цель"
Cohesion: 0.50
Nodes (4): 1.1 Что делаем, 1.2 Для кого, 1.3 Критерий успеха, 1. Цель

### Community 6 - "2. Факты о Меркурии (говорить только это)"
Cohesion: 0.50
Nodes (4): 2.1 Что это, 2.2 Возможности (по README Меркурия), 2.3 Чем отличается (тезисы для лендинга — проверить исследованием §3), 2. Факты о Меркурии (говорить только это)

### Community 7 - "3. Конкуренты и сравнение"
Cohesion: 0.50
Nodes (4): 3.1 Кого изучаем (кандидаты, уточнить на этапе исследования), 3.2 Что смотрим у каждого, 3.3 Итог исследования, 3. Конкуренты и сравнение

### Community 8 - "5. Документация"
Cohesion: 0.50
Nodes (4): 5.1 Движок, 5.2 Разделы (черновик), 5.3 Сверка с Меркурием, 5. Документация

### Community 9 - "6. Техника"
Cohesion: 0.50
Nodes (4): 6.1 Стек, 6.2 Структура и ссылки в коде, 6.3 Развёртывание, 6. Техника

## Knowledge Gaps
- **41 isolated node(s):** `0.1 Порядок`, `0.2 Передача (новое сверху)`, `0.3 Открытые вопросы (по важности)`, `1.1 Что делаем`, `1.2 Для кого` (+36 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 44 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `BRIEF — сайт Mercurius (mercurius-site)` connect `BRIEF — сайт Mercurius (mercurius-site)` to `4. Лендинг`, `0. Старт сессии`, `1. Цель`, `2. Факты о Меркурии (говорить только это)`, `3. Конкуренты и сравнение`, `5. Документация`, `6. Техника`?**
  _High betweenness centrality (0.428) - this node is a cross-community bridge._
- **Why does `4. Лендинг` connect `4. Лендинг` to `BRIEF — сайт Mercurius (mercurius-site)`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **Why does `0. Старт сессии` connect `0. Старт сессии` to `BRIEF — сайт Mercurius (mercurius-site)`?**
  _High betweenness centrality (0.073) - this node is a cross-community bridge._
- **What connects `0.1 Порядок`, `0.2 Передача (новое сверху)`, `0.3 Открытые вопросы (по важности)` to the rest of the system?**
  _41 weakly-connected nodes found - possible documentation gaps or missing edges._