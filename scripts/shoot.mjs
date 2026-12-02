// spec: BRIEF §8 — проверка вёрстки: скриншоты и горизонтальное переполнение по ширинам и темам.
// npm run build && PORT=3315 node .output/server/index.mjs &; node scripts/shoot.mjs http://localhost:3315/en /tmp/shots [ширины] [темы] [full]
import puppeteer from 'puppeteer-core'
import { mkdirSync } from 'node:fs'

const [url, out, widthsArg, themesArg, fullArg] = process.argv.slice(2)
const widths = (widthsArg || '320,480,720,740,960,980,1024,1280,1440,1600,1900,2560').split(',').map(Number)
const themes = (themesArg || 'dark,light').split(',')
const full = fullArg === 'full'
mkdirSync(out, { recursive: true })

const browser = await puppeteer.launch({
  executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
  headless: true,
  args: ['--no-first-run', '--no-default-browser-check'],
})

for (const theme of themes) {
  for (const w of widths) {
    const page = await browser.newPage()
    await page.setViewport({ width: w, height: 900, deviceScaleFactor: 1 })
    await page.evaluateOnNewDocument((t) => {
      localStorage.setItem('nuxt-color-mode', t)
      matchMedia = ((orig) => q => q.includes('reduced-motion') ? { matches: true, addEventListener() {}, removeEventListener() {} } : orig(q))(matchMedia)
    }, theme)
    await page.goto(url, { waitUntil: 'networkidle2', timeout: 60000 })
    await new Promise(r => setTimeout(r, 400))
    const report = await page.evaluate(() => {
      const vw = document.documentElement.clientWidth
      const overflow = document.documentElement.scrollWidth - vw
      const offenders = []
      for (const el of document.querySelectorAll('body *')) {
        const r = el.getBoundingClientRect()
        if (r.width === 0) continue
        let p = el.parentElement, clipped = false
        while (p && p !== document.body) {
          const s = getComputedStyle(p)
          if (s.overflowX !== 'visible') { clipped = true; break }
          p = p.parentElement
        }
        if (!clipped && (r.right > vw + 1 || r.left < -1)) offenders.push(`${el.tagName.toLowerCase()}.${[...el.classList].slice(0, 2).join('.')} [${Math.round(r.left)}..${Math.round(r.right)}]`)
      }
      return { vw, overflow, offenders: [...new Set(offenders)].slice(0, 6), dark: document.documentElement.classList.contains('dark'), height: document.documentElement.scrollHeight }
    })
    console.log(theme, w, JSON.stringify(report))
    await page.screenshot({ path: `${out}/${theme}-${w}.png`, fullPage: full })
    await page.close()
  }
}
await browser.close()
