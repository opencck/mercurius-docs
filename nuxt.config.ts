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

  docus: {
    // ИИ-чат Docus требует ключ AI Gateway; не используем — агенты ходят в /mcp напрямую (BRIEF §6.3)
    assistant: { enabled: false },
  },

  // spec: BRIEF §6.3 — страницы пререндерятся, Node-сервер нужен только ради /mcp
  nitro: {
    preset: 'node-server',
    prerender: {
      crawlLinks: true,
      routes: ['/'],
    },
  },

  compatibilityDate: '2026-12-01',
})
