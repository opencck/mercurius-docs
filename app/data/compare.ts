// spec: BRIEF §12.3 — сравнение на главной: одни и те же категории и один уровень подробности для всех трёх; под каждой
// категорией — что это даёт пользователю. Без дат сверок, версий протоколов и меняющихся чисел (§12.2.2, §12.3.12).
// Факты и источники по каждой ячейке — research/compare-2026-12.md: Меркуриус — references/mercurius@92587886;
// Hermes Agent — разбор его кода @e96221fa (docs/notes Меркуриуса); OpenClaw — docs.openclaw.ai, прочитано 2026-12-04.
// «Не описано» — не нашли в документации, а не «нет» (§12.2.3). Полная версия — страница документации «Сравнение».
export type Lang = 'en' | 'ru' | 'zh'
type Text = Record<Lang, string>

export const products = ['Mercurius', 'OpenClaw', 'Hermes Agent'] as const

export type Row = { criterion: Text, benefit: Text, values: [Text, Text, Text] }

export const rows: Row[] = [
  {
    criterion: { en: 'Risky actions', ru: 'Рискованные действия', zh: '高风险操作' },
    benefit: {
      en: 'The agent will not push code, run a command on your server or publish a post without your yes.',
      ru: 'Агент не отправит код, не выполнит команду на сервере и не опубликует пост без вашего «да».',
      zh: '没有你的同意，智能体不会推送代码、在服务器上执行命令或发布帖子。',
    },
    values: [
      { en: 'Always wait for your confirmation: pushing code, commands on servers, uploads, requests that change something on the web, channel posts', ru: 'Всегда ждут вашего подтверждения: отправка кода, команды на серверах, выгрузка файлов, запросы, которые что-то меняют в интернете, посты в канал', zh: '始终等待你的确认：推送代码、服务器命令、上传文件、会修改网络内容的请求、频道发帖' },
      { en: 'Decided by settings; by default the agent does not ask', ru: 'Решают настройки; по умолчанию агент не спрашивает', zh: '由设置决定；默认不询问' },
      { en: 'By default an AI reviewer decides; a person is asked only in unclear cases', ru: 'По умолчанию решает ИИ-проверяющий; человека спрашивают только в неясных случаях', zh: '默认由 AI 审核决定；只有不明确时才问人' },
    ],
  },
  {
    criterion: { en: 'Where commands run', ru: 'Где выполняются команды', zh: '命令在哪里运行' },
    benefit: {
      en: 'If a command goes wrong or turns out harmful, it cannot touch your system or the agent’s data, and one heavy task cannot take over the server.',
      ru: 'Если команда ошибётся или окажется вредной, она не тронет вашу систему и данные агента, а тяжёлая задача не займёт весь сервер.',
      zh: '即使命令出错或有害，也碰不到你的系统和智能体的数据，繁重的任务也不会占满服务器。',
    },
    values: [
      { en: 'Always in a separate isolated environment without special privileges; each person has their own folder; own limits on processor, memory, processes and disk', ru: 'Всегда в отдельной изолированной среде без особых прав; у каждого человека своя папка; свои пределы процессора, памяти, процессов и диска', zh: '始终在独立的隔离环境中运行，没有特殊权限；每人有自己的文件夹；处理器、内存、进程和磁盘各有限额' },
      { en: 'Isolation is off by default; when on, resource limits are not described', ru: 'Изоляция по умолчанию выключена; пределы ресурсов при включении не описаны', zh: '隔离默认关闭；开启后的资源限额未见说明' },
      { en: 'On the machine itself by default; isolation is optional', ru: 'По умолчанию на самой машине; изоляция — по желанию', zh: '默认直接在本机运行；隔离为可选' },
    ],
  },
  {
    criterion: { en: 'What you see about spending', ru: 'Что видно о расходах', zh: '能看到哪些支出' },
    benefit: {
      en: 'You see not just how much was spent, but on which task and model — and how much is left.',
      ru: 'Видно не только сколько потрачено, но и на какую задачу и модель — и сколько осталось.',
      zh: '不仅能看到花了多少，还能看到花在哪个任务和模型上，以及还剩多少。',
    },
    values: [
      { en: 'Spending by model and by day, the most expensive tasks, cost of each task with helpers included, remaining balance of keys and subscriptions', ru: 'Расход по моделям и дням, самые дорогие задачи, стоимость каждой задачи вместе с помощниками, остатки ключей и подписок', zh: '按模型和日期的支出、最贵的任务、含助手在内的每个任务成本、密钥和订阅余额' },
      { en: 'Tokens and cost per session; a usage tab', ru: 'Токены и стоимость по сессиям; вкладка расхода', zh: '按会话的令牌和成本；用量页面' },
      { en: 'Cost of each model call, marked as exact or estimated; spending per session', ru: 'Стоимость каждого вызова модели с пометкой «точно» или «оценка»; расход по сессиям', zh: '每次模型调用的成本，标明精确或估算；按会话的支出' },
    ],
  },
  {
    criterion: { en: 'Limits on a task and on money', ru: 'Пределы на задачу и на деньги', zh: '任务和金额上限' },
    benefit: {
      en: 'A stuck task stops by itself, and the bill never goes past the ceiling you set.',
      ru: 'Зависшая задача останавливается сама, а счёт не выходит за потолок, который вы задали.',
      zh: '卡住的任务会自行停止，账单不会超过你设定的上限。',
    },
    values: [
      { en: 'Steps — yes · tokens — yes · task time — yes · tool time — yes · money for the agent — yes · money per person — yes', ru: 'Шаги — да · токены — да · время задачи — да · время инструмента — да · деньги на агента — да · деньги на человека — да', zh: '步数——有 · 令牌——有 · 任务时间——有 · 工具时间——有 · 智能体金额——有 · 每人金额——有' },
      { en: 'Steps — not described (stops on repeated calls) · tokens — not described · task time — yes · tool time — yes · money — not described', ru: 'Шаги — не описано (есть остановка на повторах) · токены — не описано · время задачи — да · время инструмента — да · деньги — не описано', zh: '步数——未说明（重复调用时停止） · 令牌——未说明 · 任务时间——有 · 工具时间——有 · 金额——未说明' },
      { en: 'Steps — yes · tokens — not described · task time — optional · tool time — not described · money — not described', ru: 'Шаги — да · токены — не описано · время задачи — по желанию · время инструмента — не описано · деньги — не описано', zh: '步数——有 · 令牌——未说明 · 任务时间——可选 · 工具时间——未说明 · 金额——未说明' },
    ],
  },
  {
    criterion: { en: 'Several people, one agent', ru: 'Несколько людей у одного агента', zh: '多人共用一个智能体' },
    benefit: {
      en: 'One agent for the whole team instead of one per person — and nobody sees what is not theirs.',
      ru: 'Один агент на команду, а не по агенту на каждого, — и никто не видит чужого.',
      zh: '整个团队共用一个智能体，而不是每人一个——并且谁也看不到别人的内容。',
    },
    values: [
      { en: 'Strangers wait for your decision; each person has their own projects, memory and conversations; a project can be a topic in a group chat', ru: 'Незнакомцы ждут вашего решения; у каждого свои проекты, память и разговоры; проект может быть темой в группе', zh: '陌生人需等你决定；每人有各自的项目、记忆和对话；项目可以是群组中的一个话题' },
      { en: 'Pairing and allowlists; the docs say this is not a boundary between people who do not trust each other', ru: 'Сопряжение и списки допуска; документация говорит, что это не граница между людьми, которые не доверяют друг другу', zh: '配对和允许列表；文档说明这不是互不信任者之间的边界' },
      { en: 'Allowlists and pairing; separate projects and memory per person not described', ru: 'Списки допуска и сопряжение; отдельные проекты и память на человека не описаны', zh: '允许列表和配对；每人独立的项目和记忆未见说明' },
    ],
  },
  {
    criterion: { en: 'Roles and permissions', ru: 'Роли и права', zh: '角色和权限' },
    benefit: {
      en: 'Each person gets only the abilities they need and works within their own limits, including money.',
      ru: 'Каждый получает только нужные возможности и работает в своих границах — в том числе по деньгам.',
      zh: '每个人只获得所需的能力，并在自己的边界内工作——包括金额。',
    },
    values: [
      { en: 'Ready-made and your own roles; tools, limits and a money ceiling per person; rights can be given for one project', ru: 'Готовые и свои роли; инструменты, лимиты и денежный потолок на человека; права можно выдать на один проект', zh: '预设角色和自定义角色；每人的工具、限额和金额上限；可只授予某个项目的权限' },
      { en: 'Roles with access scopes and tool policies per agent; money limits per person not described', ru: 'Роли с областями доступа и политики инструментов на агента; денежные пределы на человека не описаны', zh: '带访问范围的角色和按智能体的工具策略；每人金额上限未见说明' },
      { en: 'Permissions per person not described', ru: 'Права на человека не описаны', zh: '按人的权限未见说明' },
    ],
  },
  {
    criterion: { en: 'Skills', ru: 'Навыки (скиллы)', zh: '技能' },
    benefit: {
      en: 'The agent learns new techniques, but they reach its work only with your consent.',
      ru: 'Агент учится новым приёмам, но в работу они попадают только с вашего согласия.',
      zh: '智能体可以学习新方法，但只有经你同意才会用于工作。',
    },
    values: [
      { en: 'A catalogue with versions; every new or changed skill is turned on only after your approval; installs from GitHub or an archive', ru: 'Каталог с версиями; каждый новый или изменённый навык включается только после вашего одобрения; ставится из GitHub или архива', zh: '带版本的目录；每个新增或修改的技能经你批准后才启用；可从 GitHub 或压缩包安装' },
      { en: 'Public catalogue with automatic security scans; installation policy: allow, warn or block', ru: 'Публичный каталог с автоматическими проверками безопасности; политика установки: разрешить, предупредить или запретить', zh: '公共目录，带自动安全扫描；安装策略：允许、警告或阻止' },
      { en: 'Threat scanner with trust levels; unused skills are archived, changes can be rolled back', ru: 'Сканер угроз с уровнями доверия; неиспользуемые навыки архивируются, изменения откатываются', zh: '带信任等级的威胁扫描；未使用的技能会归档，修改可回滚' },
    ],
  },
  {
    criterion: { en: 'MCP: connecting outside tools', ru: 'MCP: подключение внешних инструментов', zh: 'MCP：接入外部工具' },
    benefit: {
      en: 'New services connect without a programmer, but get neither your keys nor access to the system behind your back.',
      ru: 'Новые сервисы подключаются без программиста, но не получают ваших ключей и доступа к системе в обход вас.',
      zh: '无需程序员即可接入新服务，但它们拿不到你的密钥，也无法绕过你访问系统。',
    },
    values: [
      { en: 'The agent installs a server itself; it runs in the isolated environment, only by a record you approved; keys are passed by name, not value', ru: 'Агент сам ставит сервер; тот работает в изолированной среде и только по одобренной вами записи; ключи передаются по имени, а не значением', zh: '智能体自行安装服务器；它在隔离环境中运行，且仅按你批准的配置运行；密钥按名称传递，而非明文' },
      { en: 'Servers are added in settings; a filter of allowed tools; sign-in to services', ru: 'Серверы добавляются в настройках; фильтр разрешённых инструментов; вход в сервисы', zh: '在设置中添加服务器；允许的工具过滤；服务登录' },
      { en: 'Servers are added in settings and run on the machine itself', ru: 'Серверы добавляются в настройках и работают на самой машине', zh: '在设置中添加服务器，直接在本机运行' },
    ],
  },
  {
    criterion: { en: 'How the agent changes its own behaviour', ru: 'Как агент меняет своё поведение', zh: '智能体如何改变自身行为' },
    benefit: {
      en: 'The agent gets better, but cannot quietly get worse.',
      ru: 'Агент становится лучше, но не может незаметно стать хуже.',
      zh: '智能体会变得更好，但不会悄悄变差。',
    },
    values: [
      { en: 'Proposes changes from its past work; each one runs on test tasks and a separate model checks the result; switched on only without regressions and with your approval; can be rolled back', ru: 'Предлагает изменения по прошлой работе; каждое прогоняется на проверочных задачах, а результат оценивает отдельная модель; включается только без ухудшений и с вашего одобрения; откатывается', zh: '根据以往工作提出修改；每项修改都在测试任务上运行，并由另一个模型评估结果；只有没有退步且经你批准才启用；可回滚' },
      { en: 'Edits the files of its own folder; checking before changes apply is not described', ru: 'Правит файлы своего каталога; проверка перед применением не описана', zh: '修改自身目录中的文件；应用前的检查未见说明' },
      { en: 'A background review updates memory and skills; no test run before changes apply', ru: 'Фоновый разбор дописывает память и навыки; проверочного прогона перед применением нет', zh: '后台复盘会更新记忆和技能；应用前没有测试运行' },
    ],
  },
  {
    criterion: { en: 'What you can check after a task', ru: 'Что можно проверить после задачи', zh: '任务完成后能核查什么' },
    benefit: {
      en: 'You can find out what the agent did, why, and what it cost.',
      ru: 'Можно разобраться, что сделал агент, почему и сколько это стоило.',
      zh: '可以弄清智能体做了什么、为什么这样做、花了多少钱。',
    },
    values: [
      { en: 'Every step with its time, tokens and cost; which models and tools; why the task stopped; a log of every command on your servers', ru: 'Каждый шаг со временем, токенами и стоимостью; какие модели и инструменты; почему задача остановилась; журнал каждой команды на серверах', zh: '每一步的时间、令牌和成本；用了哪些模型和工具；任务为何停止；服务器上每条命令的日志' },
      { en: 'A log of runs and tool calls without their content or cost; conversation history', ru: 'Журнал запусков и вызовов инструментов без содержимого и стоимости; история переписки', zh: '运行和工具调用日志，不含内容和成本；对话历史' },
      { en: 'Spending by call and session; a separate audit log not described', ru: 'Расход по вызовам и сессиям; отдельный журнал аудита не описан', zh: '按调用和会话的支出；独立的审计日志未见说明' },
    ],
  },
  {
    criterion: { en: 'Memory', ru: 'Память', zh: '记忆' },
    benefit: {
      en: 'The agent remembers what matters, separately for each person and project, and does not drag the irrelevant into its work.',
      ru: 'Агент помнит важное — отдельно для каждого человека и проекта — и не тащит в работу лишнее.',
      zh: '智能体记住重要的事——按人和项目分别记忆——不会把无关内容带进工作。',
    },
    values: [
      { en: 'Separate facts with source, trust and history; per person and per project; only facts relevant to the message reach the model; meaning search runs on your server; a nightly check finds duplicates and contradictions', ru: 'Отдельные факты с источником, доверием и историей; свои для человека и проекта; к модели попадают только факты, относящиеся к сообщению; поиск по смыслу работает на вашем сервере; ночная проверка находит копии и противоречия', zh: '独立的事实，带来源、可信度和历史；按人和项目区分；只有与消息相关的事实才交给模型；语义搜索在你的服务器上运行；夜间检查会找出重复和矛盾' },
      { en: 'Notes in files, searched by words and meaning; meaning search uses an outside provider by default, local is possible; nightly consolidation', ru: 'Заметки в файлах, поиск по словам и смыслу; для поиска по смыслу по умолчанию — внешний сервис, можно локально; ночная консолидация', zh: '文件中的笔记，可按词语和语义搜索；语义搜索默认使用外部服务，也可本地运行；夜间整理' },
      { en: 'Two small files always in the prompt and search through past conversations; structured facts only via plugins', ru: 'Два небольших файла всегда в подсказке модели и поиск по прошлым разговорам; структурированные факты — только через плагины', zh: '两个始终在提示词中的小文件，以及对过往对话的搜索；结构化事实只能通过插件实现' },
    ],
  },
  {
    criterion: { en: 'Agents working together', ru: 'Совместная работа агентов', zh: '智能体协作' },
    benefit: {
      en: 'You can build a team of specialised agents — on different servers and with different owners.',
      ru: 'Можно собрать команду специализированных агентов — на разных серверах и у разных владельцев.',
      zh: '可以组建专业智能体团队——分布在不同服务器、属于不同所有者。',
    },
    values: [
      { en: 'Hand a task to another agent and wait, or split it among several and collect the result; agents recognise each other by keys; the receiver follows its own owner’s rules; you can share your models with a spending limit', ru: 'Передать задачу другому агенту и дождаться ответа или раздать части нескольким и собрать итог; агенты узнают друг друга по ключам; принимающий работает по правилам своего владельца; свои модели можно отдать соседу с пределом расхода', zh: '把任务交给另一个智能体并等待结果，或分给多个智能体再汇总；智能体通过密钥互相识别；接收方遵守其所有者的规则；可在支出上限内把自己的模型共享给对方' },
      { en: 'Agents of one installation write to each other and start helpers; a plugin sends a task to an outside agent and gets the result', ru: 'Агенты одной установки пишут друг другу и запускают помощников; плагин отправляет задачу внешнему агенту и получает результат', zh: '同一安装中的智能体互相通信并启动助手；插件可把任务发给外部智能体并取回结果' },
      { en: 'A plugin for calling an outside agent and waiting for its answer', ru: 'Плагин для вызова внешнего агента с ожиданием ответа', zh: '用于调用外部智能体并等待回复的插件' },
    ],
  },
  {
    criterion: { en: 'Where your data lives', ru: 'Где ваши данные', zh: '你的数据在哪里' },
    benefit: {
      en: 'Moving or restoring the agent takes one archive, and your data stays on your server.',
      ru: 'Переезд и восстановление — одним архивом, а данные остаются на вашем сервере.',
      zh: '迁移和恢复只需一个归档，数据始终留在你的服务器上。',
    },
    values: [
      { en: 'On your server; the whole agent can be saved into one archive locked with your password and restored', ru: 'На вашем сервере; агента целиком можно сохранить в один архив, закрытый вашим паролем, и восстановить', zh: '在你的服务器上；可把整个智能体存入一个用你的密码保护的归档并恢复' },
      { en: 'On your computer or server; backup by command', ru: 'На вашем компьютере или сервере; резервная копия командой', zh: '在你的电脑或服务器上；用命令备份' },
      { en: 'On your machine or in a paid cloud', ru: 'На вашей машине или в платном облаке', zh: '在你的机器上或付费云端' },
    ],
  },
]

export function langOf(locale: string): Lang {
  if (locale.startsWith('ru')) return 'ru'
  if (locale.startsWith('zh')) return 'zh'
  return 'en'
}
