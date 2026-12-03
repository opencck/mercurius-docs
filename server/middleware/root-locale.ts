// AUDIT / spec: BRIEF §4.4 — корень сайта: серверный редирект на язык браузера вместо meta refresh (решение владельца
// 2026-12-03). Код 302 и Vary: Accept-Language — 301 браузер запомнил бы для «/» навсегда без учёта языка.
const SUPPORTED: Array<[string, string]> = [['ru', '/ru'], ['zh', '/zh-cn'], ['en', '/en']]

export default defineEventHandler((event) => {
  if (event.path !== '/' && event.path !== '') return
  const header = getRequestHeader(event, 'accept-language') || ''
  // Языки по убыванию веса q: «ru-RU,ru;q=0.9,en;q=0.8» → ru, ru, en
  const langs = header.split(',')
    .map((part) => {
      const [tag, ...params] = part.trim().split(';')
      const q = Number(params.find(p => p.trim().startsWith('q='))?.split('=')[1] ?? 1)
      return { tag: (tag || '').toLowerCase(), q: Number.isNaN(q) ? 0 : q }
    })
    .filter(l => l.tag && l.q > 0)
    .sort((a, b) => b.q - a.q)
  const target = langs.map(l => SUPPORTED.find(([code]) => l.tag.startsWith(code))?.[1]).find(Boolean) || '/en'
  setResponseHeader(event, 'Vary', 'Accept-Language')
  setResponseHeader(event, 'Cache-Control', 'no-store')
  return sendRedirect(event, target, 302)
})
