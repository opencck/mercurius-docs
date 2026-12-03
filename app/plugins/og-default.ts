// AUDIT / spec: BRIEF §7 (SEO) — картинка превью по умолчанию на языке страницы: Docus не даёт og:image страницам
// документации, и ссылка на них в Telegram и соцсетях показывалась без картинки. Главная задаёт ту же картинку сама.
export default defineNuxtPlugin(() => {
  const { locale } = useDocusI18n()
  const image = computed(() => {
    const lang = locale.value.startsWith('ru') ? 'ru' : locale.value.startsWith('zh') ? 'zh' : 'en'
    return `https://mercurius.opencck.org/images/og-${lang}.jpg`
  })
  useSeoMeta({
    ogImage: image,
    ogImageWidth: 1200,
    ogImageHeight: 630,
    twitterImage: image,
  })
})
