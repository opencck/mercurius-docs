// spec: BRIEF §4.2, §3.3 — сравнение только с OpenClaw и Hermes Agent (решение владельца), только проверенные факты
// с источниками и датой сверки; сырые данные — research/competitors.md. Меркурий — README @0fc19d22.
export type Lang = 'en' | 'ru' | 'zh'
type Text = Record<Lang, string>

export const checkedAt = '2026-12-02'

export const products = ['Mercurius', 'OpenClaw', 'Hermes Agent'] as const

export const sources: { label: string, href: string }[] = [
  { label: 'github.com/opencck/mercurius', href: 'https://github.com/opencck/mercurius' },
  { label: 'openclaw.ai', href: 'https://openclaw.ai/' },
  { label: 'docs.openclaw.ai', href: 'https://docs.openclaw.ai/' },
  { label: 'hermes-agent.nousresearch.com', href: 'https://hermes-agent.nousresearch.com/' },
  { label: 'hermes-agent.nousresearch.com/compare', href: 'https://hermes-agent.nousresearch.com/compare' },
  { label: 'Mercurius knowledge base on hermes-agent', href: 'https://github.com/opencck/mercurius/tree/master/docs/notes' },
]

export const rows: { criterion: Text, values: [Text, Text, Text] }[] = [
  {
    criterion: { en: 'License', ru: 'Лицензия', zh: '许可证' },
    values: [
      { en: 'MIT', ru: 'MIT', zh: 'MIT' },
      { en: 'MIT', ru: 'MIT', zh: 'MIT' },
      { en: 'MIT', ru: 'MIT', zh: 'MIT' },
    ],
  },
  {
    criterion: { en: 'Where it runs', ru: 'Где работает', zh: '运行位置' },
    values: [
      { en: 'Your server, Docker Compose', ru: 'Ваш сервер, Docker Compose', zh: '你的服务器，Docker Compose' },
      { en: 'Your computer: macOS, Windows, Linux; Docker and other guides', ru: 'Ваш компьютер: macOS, Windows, Linux; Docker и другие варианты', zh: '你的电脑：macOS、Windows、Linux；以及 Docker 等方式' },
      { en: 'Local, Docker, SSH, Modal, Daytona and more', ru: 'Локально, Docker, SSH, Modal, Daytona и другие', zh: '本地、Docker、SSH、Modal、Daytona 等' },
    ],
  },
  {
    criterion: { en: 'Hosted service', ru: 'Облачный сервис', zh: '托管服务' },
    values: [
      { en: 'None — self-hosted only', ru: 'Нет — только свой сервер', zh: '无，仅自行部署' },
      { en: 'None', ru: 'Нет', zh: '无' },
      { en: 'Paid Hermes Cloud', ru: 'Платный Hermes Cloud', zh: '付费的 Hermes Cloud' },
    ],
  },
  {
    criterion: { en: 'Install', ru: 'Установка', zh: '安装' },
    values: [
      { en: 'git clone, fill .env, docker compose up', ru: 'git clone, заполнить .env, docker compose up', zh: 'git clone，填写 .env，docker compose up' },
      { en: 'One command (curl | bash) or desktop app', ru: 'Одна команда (curl | bash) или приложение', zh: '一条命令（curl | bash）或桌面应用' },
      { en: 'One command (curl | bash) or desktop app', ru: 'Одна команда (curl | bash) или приложение', zh: '一条命令（curl | bash）或桌面应用' },
    ],
  },
  {
    criterion: { en: 'Chat channels', ru: 'Каналы связи', zh: '聊天渠道' },
    values: [
      { en: 'Telegram and a WebSocket API', ru: 'Telegram и WebSocket API', zh: 'Telegram 和 WebSocket API' },
      { en: '20+ apps, incl. Telegram, WhatsApp, Slack, Discord, Signal', ru: '20+ приложений: Telegram, WhatsApp, Slack, Discord, Signal и др.', zh: '20 多个应用，包括 Telegram、WhatsApp、Slack、Discord、Signal' },
      { en: '20+ platforms, incl. Telegram, Discord, Slack, WhatsApp, Signal', ru: '20+ платформ: Telegram, Discord, Slack, WhatsApp, Signal и др.', zh: '20 多个平台，包括 Telegram、Discord、Slack、WhatsApp、Signal' },
    ],
  },
  {
    criterion: { en: 'Owner approves irreversible actions', ru: 'Владелец подтверждает необратимые действия', zh: '不可逆操作需所有者确认' },
    values: [
      { en: 'Yes: a card for git push, ssh, uploads, non-GET HTTP, channel posts', ru: 'Да: карточка для git push, ssh, выгрузки, HTTP кроме GET, постов в канал', zh: '是：git push、ssh、上传、非 GET 的 HTTP、频道发帖均需确认卡片' },
      { en: 'Not stated on the site', ru: 'На сайте не указано', zh: '网站未说明' },
      { en: 'Not stated on the site', ru: 'На сайте не указано', zh: '网站未说明' },
    ],
  },
  {
    criterion: { en: 'Hard limits per task', ru: 'Жёсткие лимиты на задачу', zh: '每个任务的硬性限额' },
    values: [
      { en: '750 turns, 1M tokens, 8 h; optional daily and monthly money caps', ru: '750 ходов, 1 млн токенов, 8 ч; необязательные суточный и месячный денежные потолки', zh: '750 轮、100 万令牌、8 小时；可选的每日和每月金额上限' },
      { en: '48 h per model attempt; turns not limited in docs', ru: '48 ч на попытку модели; ходы в документации не ограничены', zh: '每次模型尝试 48 小时；文档未限制轮次' },
      { en: '500 iterations; optional time budget; tokens counted only', ru: '500 итераций; необязательный бюджет времени; токены только считаются', zh: '500 次迭代；可选时间预算；令牌只统计' },
    ],
  },
  {
    criterion: { en: 'Memory', ru: 'Память', zh: '记忆' },
    values: [
      { en: 'Eight layers: profile, projects, tasks, facts with versions, episodes, experience', ru: 'Восемь слоёв: профиль, проекты, задачи, факты с версиями, эпизоды, опыт', zh: '八层：档案、项目、任务、带版本的事实、情节、经验' },
      { en: 'USER.md, MEMORY.md, daily notes; hybrid vector search', ru: 'USER.md, MEMORY.md, дневные заметки; гибридный векторный поиск', zh: 'USER.md、MEMORY.md、每日笔记；混合向量搜索' },
      { en: 'MEMORY.md (2,200 chars), USER.md (1,375 chars), session search', ru: 'MEMORY.md (2200 симв.), USER.md (1375 симв.), поиск по сессиям', zh: 'MEMORY.md（2,200 字符）、USER.md（1,375 字符）、会话搜索' },
    ],
  },
  {
    criterion: { en: 'Nightly sleep', ru: 'Ночной сон памяти', zh: '夜间记忆整理' },
    values: [
      { en: 'Code finds pairs, a model judges the grey zone; dollar ceiling; report to owner', ru: 'Код находит пары, модель судит серую зону; потолок в долларах; отчёт владельцу', zh: '代码找出配对，模型评判灰色地带；美元上限；向所有者报告' },
      { en: 'On by default at 03:00; three phases, only deep writes MEMORY.md', ru: 'По умолчанию в 03:00; три фазы, MEMORY.md пишет только глубокая', zh: '默认 03:00 开启；三个阶段，只有深度阶段写入 MEMORY.md' },
      { en: 'Separate plugin; at most 6 changes a night', ru: 'Отдельный плагин; не больше 6 изменений за ночь', zh: '独立插件；每晚最多 6 项修改' },
    ],
  },
  {
    criterion: { en: 'Model categories', ru: 'Категории моделей', zh: '模型类别' },
    values: [
      { en: 'Cheap, main, strong text; search; vision; image, speech, video; sleep — only listed models are called', ru: 'Текст дешёвая, основная, сильная; поиск; зрение; картинки, речь, видео; сон — вызываются только модели из списков', zh: '经济、主力、强力文本；搜索；视觉；图像、语音、视频；睡眠——只调用列表内的模型' },
      { en: 'Primary with fallbacks; separate image model', ru: 'Основная с запасными; отдельная модель картинок', zh: '主模型及备用模型；单独的图像模型' },
      { en: 'Main with fallbacks; auxiliary models per side task', ru: 'Основная с запасными; вспомогательные под побочные задачи', zh: '主模型及备用模型；辅助任务用辅助模型' },
    ],
  },
  {
    criterion: { en: 'Roles and rights', ru: 'Роли и права', zh: '角色与权限' },
    values: [
      { en: 'Custom roles with rights; per-person projects, memory, limits and money cap', ru: 'Свои роли с правами; у каждого свои проекты, память, лимиты и денежный потолок', zh: '自定义角色和权限；每人有自己的项目、记忆、限额和金额上限' },
      { en: 'Operator scopes and named roles for a trusted team', ru: 'Области операторов и именованные роли для доверенной команды', zh: '面向受信任团队的操作员权限范围和命名角色' },
      { en: 'Allowlists and pairing; agents separated by profiles', ru: 'Списки допуска и сопряжение; агенты разделены профилями', zh: '白名单和配对；按配置文件分隔智能体' },
    ],
  },
  {
    criterion: { en: 'Agent-to-agent (A2A)', ru: 'Связь агентов (A2A)', zh: '智能体互联（A2A）' },
    values: [
      { en: 'A2A v1.0: delegate, call and wait, fan out to 2–6 peers, cancel; P-256 keys', ru: 'A2A v1.0: отдать, вызвать и ждать, раздать 2–6 соседям, отменить; ключи P-256', zh: 'A2A v1.0：委派、调用并等待、分派给 2–6 个对等方、取消；P-256 密钥' },
      { en: 'A2A 1.0 plugin: send and get; cancel refused', ru: 'Плагин A2A 1.0: отправить и получить; отмена отклоняется', zh: 'A2A 1.0 插件：发送和获取；拒绝取消' },
      { en: 'A2A plugin: blocking call, fan-out by capability', ru: 'Плагин A2A: блокирующий вызов, раздача по возможности', zh: 'A2A 插件：阻塞调用，按能力分派' },
    ],
  },
  {
    criterion: { en: 'Self-improvement', ru: 'Самоулучшение', zh: '自我改进' },
    values: [
      { en: 'Proposals pass an evaluation set and the owner’s card; can be rolled back', ru: 'Предложения проходят проверочные задачи и карточку владельца; откат', zh: '改进提议需通过评测任务集和所有者确认，可回滚' },
      { en: 'Not stated on the site', ru: 'На сайте не указано', zh: '网站未说明' },
      { en: 'Learning loop: skills and memory improve with use', ru: 'Цикл обучения: скиллы и память улучшаются в работе', zh: '学习循环：技能和记忆随使用改进' },
    ],
  },
  {
    criterion: { en: 'Docs for AI assistants', ru: 'Документация для ИИ-ассистентов', zh: '面向 AI 助手的文档' },
    values: [
      { en: 'llms.txt and an MCP server with search', ru: 'llms.txt и MCP-сервер с поиском', zh: 'llms.txt 和带搜索的 MCP 服务器' },
      { en: 'llms.txt, Markdown of every page', ru: 'llms.txt, Markdown любой страницы', zh: 'llms.txt，每页提供 Markdown' },
      { en: 'llms.txt and llms-full.txt', ru: 'llms.txt и llms-full.txt', zh: 'llms.txt 和 llms-full.txt' },
    ],
  },
]

export function langOf(locale: string): Lang {
  if (locale.startsWith('ru')) return 'ru'
  if (locale.startsWith('zh')) return 'zh'
  return 'en'
}
