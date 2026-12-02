// spec: BRIEF §6.3 — поиск по документации для агентов по MCP: встроенные инструменты Docus
// (list-pages, get-page) не ищут по тексту, поэтому добавлен свой с индексом разделов в памяти.
import { z } from 'zod'
import { queryCollectionSearchSections } from '@nuxt/content/server'

type Section = { id: string, title: string, titles: string[], content: string, level: number }
type Indexed = Section & { locale: string, haystack: string, titleText: string }

const LOCALES: Record<string, string> = { 'en': 'docs_en', 'ru': 'docs_ru', 'zh-cn': 'docs_zh_cn' }

// Документация статична в пределах сборки — индекс строится один раз на процесс
let index: Promise<Indexed[]> | null = null

function buildIndex(event: Parameters<typeof queryCollectionSearchSections>[0]): Promise<Indexed[]> {
  return Promise.all(Object.entries(LOCALES).map(async ([locale, collection]) => {
    const sections = await queryCollectionSearchSections(event, collection as never) as Section[]
    return sections.map(section => ({
      ...section,
      locale,
      titleText: [...section.titles, section.title].join(' ').toLowerCase(),
      haystack: section.content.toLowerCase(),
    }))
  })).then(all => all.flat())
}

function count(text: string, term: string): number {
  let n = 0
  for (let i = text.indexOf(term); i !== -1; i = text.indexOf(term, i + term.length)) n++
  return n
}

function snippet(content: string, term: string, size = 280): string {
  const at = Math.max(0, content.toLowerCase().indexOf(term))
  const start = Math.max(0, at - size / 3)
  const text = content.slice(start, start + size).replace(/\s+/g, ' ').trim()
  return (start > 0 ? '…' : '') + text + (start + size < content.length ? '…' : '')
}

export default defineMcpTool({
  description: `Full-text search over the Mercurius documentation (English, Russian, Simplified Chinese).

WHEN TO USE: you need to find where a topic, command (e.g. "/doctor"), setting (e.g. "APP_URL") or concept is described.
Returns the best-matching page sections with a snippet; then call get-page with the section path (without the #anchor) for the full page.

WHEN NOT TO USE: you already know the exact page path — use get-page. To browse the structure — use list-pages.`,
  annotations: {
    readOnlyHint: true,
    destructiveHint: false,
    idempotentHint: true,
    openWorldHint: false,
  },
  inputSchema: {
    query: z.string().min(1).describe('Words to search for, e.g. "webhook APP_URL" or "память"'),
    locale: z.enum(['en', 'ru', 'zh-cn']).optional().describe('Search only one language; default — all'),
    limit: z.number().int().min(1).max(30).optional().describe('Maximum number of sections (default 10)'),
  },
  inputExamples: [
    { query: 'install docker compose', locale: 'en' },
    { query: 'подтверждения', locale: 'ru' },
  ],
  handler: async ({ query, locale, limit }) => {
    index ??= buildIndex(useEvent())
    const sections = await index
    const terms = query.toLowerCase().split(/\s+/).filter(Boolean)

    const results = sections
      .filter(section => !locale || section.locale === locale)
      .map(section => ({
        section,
        score: terms.reduce((sum, term) => sum + count(section.titleText, term) * 5 + count(section.haystack, term), 0),
        matched: terms.filter(term => section.titleText.includes(term) || section.haystack.includes(term)).length,
      }))
      .filter(r => r.score > 0)
      // Сначала разделы, где встретились все слова запроса, затем по числу вхождений
      .sort((a, b) => b.matched - a.matched || b.score - a.score)
      .slice(0, limit ?? 10)
      .map(({ section }) => ({
        path: section.id,
        locale: section.locale,
        title: [...section.titles, section.title].join(' › '),
        snippet: snippet(section.content, terms.find(term => section.haystack.includes(term)) ?? terms[0]!),
      }))

    return results.length ? results : { results: [], hint: 'Nothing found. Try other words or list-pages.' }
  },
})
