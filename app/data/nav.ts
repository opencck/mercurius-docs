// spec: BRIEF §8 (2026-12-05) — в шапке выпадающее меню по сайту: разделы главной и документации
// Якоря совпадают с id блоков главной (app/components/content/M*.vue)

type Locale = 'ru' | 'en' | 'zh-CN'
type Section = { id: string, icon: string, label: string, description: string }

export const navLabels: Record<Locale, { product: string, docs: string, compare: string, menu: string }> = {
  'ru': { product: 'Меркуриус', docs: 'Документация', compare: 'Сравнение', menu: 'Разделы главной' },
  'en': { product: 'Mercurius', docs: 'Docs', compare: 'Comparison', menu: 'On the home page' },
  'zh-CN': { product: 'Mercurius', docs: '文档', compare: '对比', menu: '首页板块' },
}

const icons = {
  audience: 'i-lucide-users',
  features: 'i-lucide-sparkles',
  memory: 'i-lucide-brain',
  approvals: 'i-lucide-shield-check',
  how: 'i-lucide-route',
  models: 'i-lucide-cpu',
  modules: 'i-lucide-blocks',
  start: 'i-lucide-rocket',
}

const text: Record<Locale, Record<keyof typeof icons, [string, string]>> = {
  'ru': {
    audience: ['Для кого', 'Задачи для бизнеса, маркетинга, дизайна, разработки и дома'],
    features: ['Возможности', 'Что Меркуриус делает сам'],
    memory: ['Память', 'Как он помнит вас и ваши дела'],
    approvals: ['Подтверждения', 'Важные шаги — только с вашего согласия'],
    how: ['Как это работает', 'Путь поручения от сообщения до результата'],
    models: ['Модели ИИ', 'По ключу или по вашей подписке'],
    modules: ['Модули', 'Что работает сразу и что подключается'],
    start: ['Начать', 'Что нужно для запуска'],
  },
  'en': {
    audience: ['Who it is for', 'Tasks for business, marketing, design, development and home'],
    features: ['Features', 'What Mercurius does on its own'],
    memory: ['Memory', 'How it remembers you and your work'],
    approvals: ['Approvals', 'Important steps only with your consent'],
    how: ['How it works', 'From your message to the result'],
    models: ['AI models', 'With a key or your subscription'],
    modules: ['Modules', 'What works at once and what you add'],
    start: ['Get started', 'What you need to launch'],
  },
  'zh-CN': {
    audience: ['适合谁', '商务、营销、设计、开发和生活中的任务'],
    features: ['功能', 'Mercurius 能自己完成什么'],
    memory: ['记忆', '它如何记住你和你的事务'],
    approvals: ['确认', '重要步骤须经你同意'],
    how: ['工作方式', '从一条消息到结果'],
    models: ['AI 模型', '用密钥或你的订阅'],
    modules: ['模块', '哪些即刻可用，哪些按需接入'],
    start: ['开始使用', '启动需要准备什么'],
  },
}

const ids: Record<keyof typeof icons, string> = {
  audience: 'audience',
  features: 'features',
  memory: 'memory',
  approvals: 'approvals',
  how: 'how-it-works',
  models: 'models',
  modules: 'modules',
  start: 'start',
}

function norm(locale: string): Locale {
  const l = (locale || '').toLowerCase()
  return l.startsWith('zh') ? 'zh-CN' : l === 'ru' ? 'ru' : 'en'
}

export function homeSections(locale: string): Section[] {
  const t = text[norm(locale)]
  return (Object.keys(icons) as (keyof typeof icons)[]).map(k => ({
    id: ids[k],
    icon: icons[k],
    label: t[k][0],
    description: t[k][1],
  }))
}

export function labelsFor(locale: string) {
  return navLabels[norm(locale)]
}

export const MERCURIUS_REPO = 'https://github.com/opencck/mercurius'
