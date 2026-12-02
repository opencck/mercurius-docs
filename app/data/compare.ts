// spec: BRIEF §4.2, §3.3 — сравнение на главной: только OpenClaw и Hermes Agent (решение владельца) и только критерии,
// которые сейчас решают выбор агента: контроль рискованных действий, изоляция, расходы, команда, скиллы, изменения
// поведения, аудит, память, A2A, данные (решение владельца 2026-12-02 — убрать непоказательное: лицензию, установку,
// каналы). Факты: Меркуриус — бриф @0fc19d22; Hermes — код @e96221fa (конспекты Меркуриуса); OpenClaw — docs.openclaw.ai.
// Полная таблица со всеми темами — страница документации «Сравнение».
export type Lang = 'en' | 'ru' | 'zh'
type Text = Record<Lang, string>

export const checkedAt = '2026-12-02'

export const products = ['Mercurius', 'OpenClaw', 'Hermes Agent'] as const

export const sources: { label: string, href: string }[] = [
  { label: 'github.com/opencck/mercurius', href: 'https://github.com/opencck/mercurius' },
  { label: 'docs.openclaw.ai', href: 'https://docs.openclaw.ai/' },
  { label: 'hermes-agent.nousresearch.com', href: 'https://hermes-agent.nousresearch.com/docs/' },
  { label: 'Mercurius knowledge base on hermes-agent', href: 'https://github.com/opencck/mercurius/tree/master/docs/notes' },
]

export const rows: { criterion: Text, values: [Text, Text, Text] }[] = [
  {
    criterion: { en: 'Irreversible actions', ru: 'Необратимые действия', zh: '不可逆操作' },
    values: [
      { en: 'Always wait for the owner’s card: git push, ssh, uploads, non-GET HTTP, channel posts, requests with a secret', ru: 'Всегда ждут карточки владельца: git push, ssh, выгрузка, HTTP кроме GET, посты в канал, запросы с секретом', zh: '始终等待所有者的确认卡片：git push、ssh、上传、非 GET 的 HTTP、频道发帖、携带密钥的请求' },
      { en: 'Decided by the exec policy; by default it does not ask (ask: off)', ru: 'Решает политика команд; по умолчанию не спрашивает (ask: off)', zh: '由执行策略决定；默认不询问（ask: off）' },
      { en: 'An AI reviewer approves by default; a person only on escalation', ru: 'По умолчанию одобряет ИИ-проверяющий; человек — только при эскалации', zh: '默认由 AI 审核批准；只有升级时才问人' },
    ],
  },
  {
    criterion: { en: 'Where commands run', ru: 'Где исполняются команды', zh: '命令在哪里运行' },
    values: [
      { en: 'Always in a sandbox container with limits on CPU, memory, processes and disk', ru: 'Всегда в контейнере-песочнице с лимитами на CPU, память, процессы и диск', zh: '始终在有 CPU、内存、进程和磁盘限额的沙箱容器中' },
      { en: 'Sandbox is off by default — on the gateway host', ru: 'Песочница по умолчанию выключена — на хосте шлюза', zh: '沙箱默认关闭——在网关主机上运行' },
      { en: 'On the host by default (local backend); Docker and others are optional', ru: 'По умолчанию на хосте (бэкенд local); Docker и другие — по желанию', zh: '默认在主机上（local 后端）；Docker 等为可选' },
    ],
  },
  {
    criterion: { en: 'Spending control', ru: 'Контроль расходов', zh: '支出控制' },
    values: [
      { en: 'Hard caps in code: tokens per run, money per day and month for the agent, money per day for each person', ru: 'Жёсткие потолки в коде: токены на запуск, деньги в сутки и в месяц на агента, деньги в сутки на каждого человека', zh: '代码强制的硬上限：每次运行的令牌、智能体每日和每月金额、每人每日金额' },
      { en: 'Usage is reported; no spend cap described', ru: 'Расход показывается; потолок не описан', zh: '报告用量；未说明支出上限' },
      { en: 'Spend is counted per task; not capped', ru: 'Расход считается по задачам; не ограничивается', zh: '按任务统计支出；不设上限' },
    ],
  },
  {
    criterion: { en: 'Limits per task', ru: 'Лимиты на задачу', zh: '每个任务的限额' },
    values: [
      { en: '750 turns, 1M tokens, 8 h per run, 120 s per tool call; one last call to sum up', ru: '750 ходов, 1 млн токенов, 8 ч на запуск, 120 с на инструмент; последний вызов — для итога', zh: '每次运行 750 轮、100 万令牌、8 小时，每次工具调用 120 秒；最后一次调用用于总结' },
      { en: '48 h per model attempt; no turn limit described', ru: '48 ч на попытку модели; лимит ходов не описан', zh: '每次模型尝试 48 小时；未说明轮次上限' },
      { en: '500 iterations; optional time budget; tokens not limited', ru: '500 итераций; необязательный бюджет времени; токены не ограничены', zh: '500 次迭代；可选时间预算；令牌不受限' },
    ],
  },
  {
    criterion: { en: 'A team on one agent', ru: 'Команда на одном агенте', zh: '团队共用一个智能体' },
    values: [
      { en: 'Roles with 11 rights; each person gets own projects, memory, tools, limits and money cap', ru: 'Роли с 11 правами; у каждого свои проекты, память, инструменты, лимиты и денежный потолок', zh: '角色拥有 11 种权限；每人都有自己的项目、记忆、工具、限额和金额上限' },
      { en: 'A trusted team only: “not a boundary for mutually adversarial users”', ru: 'Только доверенная команда: «не граница для взаимно враждебных пользователей»', zh: '仅限受信任团队：“不是互相敌对用户之间的边界”' },
      { en: 'Allowlists and pairing; no per-person rights, projects or limits', ru: 'Списки допуска и сопряжение; нет прав, проектов и лимитов на человека', zh: '白名单和配对；没有按人的权限、项目或限额' },
    ],
  },
  {
    criterion: { en: 'Skills and MCP servers', ru: 'Скиллы и MCP-серверы', zh: '技能与 MCP 服务器' },
    values: [
      { en: 'The owner approves each skill and each MCP entry; skills are checked on every write and read; MCP runs in the sandbox, secrets by name', ru: 'Владелец одобряет каждый скилл и каждую запись MCP; скиллы проверяются при каждой записи и чтении; MCP — в песочнице, секреты по имени', zh: '所有者批准每个技能和每条 MCP 记录；每次写入和读取都检查技能；MCP 在沙箱中运行，密钥按名称引用' },
      { en: 'Public ClawHub registry with moderation and scans; installs gated by a setting', ru: 'Публичный каталог ClawHub с модерацией и проверками; установка — по настройке', zh: '公开的 ClawHub 注册表，有审核和扫描；安装由设置控制' },
      { en: 'A pattern scanner with trust levels; MCP processes run on the host', ru: 'Сканер по шаблонам с уровнями доверия; процессы MCP — на хосте', zh: '按模式扫描并分信任级别；MCP 进程在主机上运行' },
    ],
  },
  {
    criterion: { en: 'Changes to its own behaviour', ru: 'Изменение собственного поведения', zh: '修改自身行为' },
    values: [
      { en: 'A proposal runs 22 test tasks with a judge model, goes live only without regressions and can be rolled back', ru: 'Предложение проходит 22 проверочные задачи с моделью-судьёй, включается только без ухудшений и откатывается', zh: '提议需通过 22 个评测任务并由评审模型判定，无退化才上线，并可回滚' },
      { en: 'The agent edits its own workspace files (AGENTS.md, SOUL.md); no review gate described', ru: 'Агент правит файлы своего каталога (AGENTS.md, SOUL.md); проверка правок не описана', zh: '智能体编辑自己工作区的文件（AGENTS.md、SOUL.md）；未说明审核环节' },
      { en: 'Background review edits memory and skills; no test gate', ru: 'Фоновый разбор правит память и скиллы; без проверочного прогона', zh: '后台复盘修改记忆和技能；没有评测关卡' },
    ],
  },
  {
    criterion: { en: 'Audit and cost of each task', ru: 'Аудит и стоимость каждой задачи', zh: '每个任务的审计与成本' },
    values: [
      { en: 'Every run: model, tools, spend and a named stop reason; an SSH log per command; weekly trace review', ru: 'Каждый запуск: модель, инструменты, расход и названная причина остановки; журнал SSH по каждой команде; еженедельный разбор трасс', zh: '每次运行：模型、工具、支出和明确的停止原因；每条 SSH 命令都有日志；每周轨迹复盘' },
      { en: 'Metadata ledger of runs and tools for 30 days, without content', ru: 'Журнал метаданных запусков и инструментов на 30 дней, без содержимого', zh: '运行和工具的元数据账本，保留 30 天，不含内容' },
      { en: 'Spend per task; audit not described', ru: 'Расход по задачам; аудит не описан', zh: '按任务统计支出；未说明审计' },
    ],
  },
  {
    criterion: { en: 'Memory', ru: 'Память', zh: '记忆' },
    values: [
      { en: 'Facts with origin, trust and versions; edits to what is always in context need the owner; nightly sleep with a dollar ceiling', ru: 'Факты с происхождением, доверием и версиями; правки того, что всегда в контексте, — через владельца; ночной сон с потолком в долларах', zh: '带来源、可信度和版本的事实；修改始终在上下文中的内容需经所有者；夜间睡眠有美元上限' },
      { en: 'Daily notes and MEMORY.md; nightly dreaming on by default; forget without confirmation', ru: 'Дневные заметки и MEMORY.md; ночной dreaming включён по умолчанию; забывание без подтверждения', zh: '每日笔记和 MEMORY.md；夜间 dreaming 默认开启；遗忘无需确认' },
      { en: 'Two small files: 2,200 and 1,375 characters; structured facts through plugins', ru: 'Два небольших файла: 2200 и 1375 символов; структурированные факты — через плагины', zh: '两个小文件：2,200 和 1,375 字符；结构化事实通过插件实现' },
    ],
  },
  {
    criterion: { en: 'Agent-to-agent (A2A)', ru: 'Связь агентов (A2A)', zh: '智能体互联（A2A）' },
    values: [
      { en: 'A2A v1.0: delegate, call and wait, fan out to 2–6 peers, cancel; P-256 keys; the receiver stays under its owner', ru: 'A2A v1.0: отдать, вызвать и ждать, раздать 2–6 соседям, отменить; ключи P-256; принимающий остаётся под своим владельцем', zh: 'A2A v1.0：委派、调用并等待、分派给 2–6 个对等方、取消；P-256 密钥；接收方仍受其所有者管理' },
      { en: 'A2A 1.0 plugin: send and get; cancel is refused', ru: 'Плагин A2A 1.0: отправить и получить; отмена отклоняется', zh: 'A2A 1.0 插件：发送和获取；拒绝取消' },
      { en: 'A2A plugin: a blocking call and fan-out by capability', ru: 'Плагин A2A: блокирующий вызов и раздача по возможности', zh: 'A2A 插件：阻塞调用和按能力分派' },
    ],
  },
  {
    criterion: { en: 'Where your data lives', ru: 'Где ваши данные', zh: '数据存放在哪里' },
    values: [
      { en: 'Only on your server; export the whole agent into an archive sealed with your password', ru: 'Только на вашем сервере; агента целиком можно выгрузить в архив, запечатанный вашим паролем', zh: '只在你的服务器上；可把整个智能体导出为用你的密码加密的归档' },
      { en: 'Your computer or server; no hosted tier', ru: 'Ваш компьютер или сервер; облачного тарифа нет', zh: '你的电脑或服务器；没有托管方案' },
      { en: 'Your machine, or the paid Hermes Cloud', ru: 'Ваша машина или платный Hermes Cloud', zh: '你的机器，或付费的 Hermes Cloud' },
    ],
  },
]

export function langOf(locale: string): Lang {
  if (locale.startsWith('ru')) return 'ru'
  if (locale.startsWith('zh')) return 'zh'
  return 'en'
}
