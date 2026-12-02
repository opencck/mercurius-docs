// spec: BRIEF §4.5 — бренд: тёмный фон, бирюзовое свечение (primary), золото крыльев (secondary)
export default defineAppConfig({
  ui: {
    colors: {
      primary: 'mercury',
      secondary: 'gold',
      neutral: 'slate',
    },
  },
  docus: {
    colorMode: 'dark',
  },
  header: {
    title: 'Mercurius',
    logo: {
      light: '/logo.webp',
      dark: '/logo.webp',
      alt: 'Mercurius',
      favicon: '/favicon.png',
      class: 'h-8',
    },
  },
  socials: {
    github: 'https://github.com/opencck/mercurius',
  },
  github: {
    url: 'https://github.com/opencck/mercurius-docs',
    branch: 'master',
    rootDir: '',
  },
  search: {
    fts: true,
  },
})
