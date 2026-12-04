// spec: BRIEF §12.2.2, §12.3.12, §12.5.4, §12.7.3 — на главной нет переменных, внутренних команд, дат сверок,
// версий протоколов и меняющихся чисел. Исключение владельца (BRIEF §8, 2026-12-04): блок команд первого экрана m-hero.
// node scripts/copy-lint.mjs → код 0, если нарушений нет
import { readFileSync } from 'node:fs'

const files = ['content/en/index.md', 'content/ru/index.md', 'content/zh-CN/index.md', 'app/data/compare.ts']

const commands = 'doctor|usage|models|set|settings|memory|forget|dream|stop|new|effort|roles|permissions|jobs|projects|servers|secrets?|proposals|prompt|mcp|delegation|apikey|export|import|start'
const rules = [
  ['переменная окружения', /COMPOSE_PROFILES|(^|[^\w/])\.env\b|\b[A-Z][A-Z0-9]*_(TOKEN|KEY|API_KEY|MODELS|ID)\b/],
  ['внутренняя команда', new RegExp(`(^|[\\s"'(«\\[,])/(${commands})\\b`)],
  ['дата', /\b20\d\d-\d\d-\d\d\b/],
  ['версия протокола', /A2A\s*v?\d|v\d+\.\d+/i],
  ['меняющееся число', /\b\d+\s*(прав|permissions|项权限|проверочн|check tasks|检查任务)/i],
  ['служебная отметка', /Сверено|checkedAt|checkedLabel|核对于|Checked on/],
]

let failures = 0
for (const file of files) {
  const lines = readFileSync(file, 'utf8').split('\n')
  let inHero = false
  lines.forEach((line, i) => {
    if (/^::m-hero\b/.test(line)) inHero = true
    else if (inHero && /^::m-/.test(line)) inHero = false
    if (inHero) return
    // Комментарии в коде данных — для команды, не для посетителя
    if (file.endsWith('.ts') && /^\s*(\/\/|\*)/.test(line)) return
    for (const [name, re] of rules) {
      const m = line.match(re)
      if (m) {
        failures++
        const at = Math.max(0, m.index - 20)
        console.log(`${file}:${i + 1}: ${name} — …${line.slice(at, m.index + m[0].length + 30).trim()}…`)
      }
    }
  })
}

console.log(failures ? `\n${failures} нарушений` : 'нарушений нет')
process.exit(failures ? 1 : 0)
