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
