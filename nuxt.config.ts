// spec: BRIEF §6.1 — Nuxt 4 + Docus (Nuxt UI, Nuxt Content, Tailwind 4)
export default defineNuxtConfig({
  extends: ['docus'],

  modules: ['@nuxtjs/i18n'],

  // spec: BRIEF §4.4 — en основной, ru, zh-CN; Docus ставит стратегию prefix: /en, /ru, /zh-cn
  i18n: {
    defaultLocale: 'en',
    locales: [
      { code: 'en', name: 'English', language: 'en-US' },
      { code: 'ru', name: 'Русский', language: 'ru-RU' },
      { code: 'zh-CN', name: '简体中文', language: 'zh-CN' },
    ],
  },

  // spec: DESIGN.md Colors — тёмная тема по умолчанию, светлая через переключатель
  colorMode: {
    preference: 'dark',
    fallback: 'dark',
  },

  // spec: BRIEF §7 (SEO) — фавикон в нескольких размерах, иконка для iOS, манифест и цвет темы
  app: {
    head: {
      link: [
        { rel: 'icon', type: 'image/x-icon', href: '/favicon.ico', sizes: '16x16 32x32 48x48' },
        { rel: 'icon', type: 'image/png', href: '/favicon-32.png', sizes: '32x32' },
        { rel: 'apple-touch-icon', href: '/apple-touch-icon.png', sizes: '180x180' },
        { rel: 'manifest', href: '/site.webmanifest' },
      ],
      meta: [
        { name: 'theme-color', content: '#070d18' },
      ],
    },
  },

  site: {
    url: 'https://mercurius.opencck.org',
    name: 'Mercurius',
  },

  // spec: BRIEF §5.1 — /llms.txt и /llms-full.txt для ИИ-ассистентов
  llms: {
    domain: 'https://mercurius.opencck.org',
    title: 'Mercurius',
    description: 'Mercurius is an open-source autonomous personal agent: you run it on your own server with Docker Compose and talk to it through a Telegram bot.',
    full: {
      title: 'Mercurius — full documentation',
      description: 'Complete documentation of Mercurius, an open-source self-hosted autonomous agent.',
    },
  },

  // spec: BRIEF §6.3 — MCP-эндпоинт /mcp: list-pages, get-page (Docus) и search-docs (server/mcp/tools)
  mcp: {
    name: 'Mercurius documentation',
  },

  // Lighthouse SEO: нестандартная строка Content-Signal в robots.txt считалась ошибкой; ИИ-ботам чтение по-прежнему открыто
  agentDiscovery: {
    robots: { aiPolicy: true, contentSignal: false },
  },

  docus: {
    // ИИ-чат Docus требует ключ AI Gateway; не используем — агенты ходят в /mcp напрямую (BRIEF §6.3)
    assistant: { enabled: false },
  },

  // spec: BRIEF §6.3 — страницы пререндерятся, Node-сервер нужен только ради /mcp
  // AUDIT: кеш статики из public/ (её отдавали без Cache-Control) и заголовки безопасности на все ответы
  routeRules: {
    '/': { prerender: false },
    '/**': {
      headers: {
        'Strict-Transport-Security': 'max-age=31536000',
        'X-Content-Type-Options': 'nosniff',
        'Referrer-Policy': 'strict-origin-when-cross-origin',
        'X-Frame-Options': 'SAMEORIGIN',
        'Permissions-Policy': 'camera=(), microphone=(), geolocation=()',
      },
    },
    // PSI: сдвиг вёрстки 0,06–0,11 на русских страницах из-за подмены шрифта — кириллица Onest грузится заранее.
    // Для en/zh-cn модуль шрифтов выбирает не тот файл (тоже кириллицу), а сдвига там и так нет (0,001–0,002)
    '/ru/**': { fonts: { preload: { Onest: { subsets: ['cyrillic'], weights: [400], styles: ['normal'] } } } },
    '/images/**': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    // Звёздочка в середине имени маршрутные правила Nitro не понимают — файлы перечислены явно
    '/logo.webp': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/logo-96.webp': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/favicon.ico': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/favicon.png': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/favicon-32.png': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/icon-192.png': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/icon-512.png': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/apple-touch-icon.png': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
    '/site.webmanifest': { headers: { 'Cache-Control': 'public, max-age=604800, stale-while-revalidate=86400' } },
  },

  nitro: {
    preset: 'node-server',
    // Lighthouse: CSS (295 КБ) и JS отдавались без сжатия — Nitro отдаёт заранее сжатые .br/.gz статических файлов
    compressPublicAssets: { brotli: true, gzip: true },
    prerender: {
      crawlLinks: true,
      // Корень не пререндерится: его обрабатывает server/middleware/root-locale.ts (редирект по языку браузера)
      routes: ['/en', '/ru', '/zh-cn'],
      ignore: ['/'],
    },
  },

  compatibilityDate: '2026-12-01',
})
