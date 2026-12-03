// spec: BRIEF §7 (SEO) — картинки превью ссылок (Open Graph) 1200×630 для трёх языков: баннер, ведущая фраза, адрес.
// node scripts/og.mjs — пишет public/images/og-{en,ru,zh}.jpg; фразы — те же, что в первом экране главной
import puppeteer from 'puppeteer-core'
import { readFileSync } from 'node:fs'
import { fileURLToPath } from 'node:url'

const root = fileURLToPath(new URL('..', import.meta.url))
const banner = `data:image/webp;base64,${readFileSync(`${root}public/images/banner.webp`).toString('base64')}`
const logo = `data:image/webp;base64,${readFileSync(`${root}public/logo.webp`).toString('base64')}`

const texts = {
  en: { title: 'Autonomous.<br>Not unsupervised.', sub: 'Open-source AI agent on your own server, working through Telegram' },
  ru: { title: 'Автономный.<br>Но не бесконтрольный.', sub: 'Опенсорсный ИИ-агент на вашем сервере, работает через Telegram' },
  zh: { title: '自主，<br>但不失控。', sub: '运行在你自己服务器上的开源 AI 智能体，通过 Telegram 工作' },
}

const page = (t, lang) => `<!doctype html><html lang="${lang}"><head><meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@600&family=Onest:wght@400;600&display=swap" rel="stylesheet">
<style>
  body { margin: 0; width: 1200px; height: 630px; overflow: hidden; background: #070d18; font-family: Onest, 'PingFang SC', sans-serif; }
  .bg { position: absolute; inset: 0; background: url(${banner}) left center / cover no-repeat; transform: scale(1.06); transform-origin: 25% 50%; }
  .copy { position: absolute; left: 600px; right: 56px; top: 0; bottom: 0; display: flex; flex-direction: column; justify-content: center; gap: 24px; color: #e8f1f7; }
  h1 { margin: 0; font: 600 ${lang === 'ru' ? 50 : 56}px/1.08 Unbounded, 'PingFang SC', sans-serif; letter-spacing: -0.015em; }
  p { margin: 0; font-size: 24px; line-height: 1.4; color: #c3cfdb; }
  .brand { position: absolute; left: 600px; bottom: 44px; display: flex; align-items: center; gap: 12px; font: 600 22px Onest, sans-serif; color: #2fd0ef; }
  .brand img { width: 36px; height: 36px; border-radius: 9px; }
</style></head><body>
<div class="bg"></div>
<div class="copy"><h1>${t.title}</h1><p>${t.sub}</p></div>
<div class="brand"><img src="${logo}" alt="">mercurius.opencck.org</div>
</body></html>`

const browser = await puppeteer.launch({ executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome', headless: true })
for (const [lang, t] of Object.entries(texts)) {
  const p = await browser.newPage()
  await p.setViewport({ width: 1200, height: 630 })
  await p.setContent(page(t, lang), { waitUntil: 'networkidle0' })
  await p.evaluate(() => document.fonts.ready)
  await p.screenshot({ path: `${root}public/images/og-${lang}.jpg`, type: 'jpeg', quality: 86 })
  await p.close()
  console.log(`public/images/og-${lang}.jpg`)
}
await browser.close()
