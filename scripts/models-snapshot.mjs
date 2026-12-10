// spec: BRIEF §13.3.6 — снимок каталога OpenRouter для вкладки «Настройка» на случай, когда каталог недоступен.
// Обновить: node scripts/models-snapshot.mjs (живой каталог сервер берёт сам — server/api/models.get.ts)
import { writeFileSync } from 'node:fs'
import { pickModels } from '../server/utils/models.mjs'

const res = await fetch('https://openrouter.ai/api/v1/models')
const { data } = await res.json()
const models = pickModels(data)
writeFileSync(new URL('../server/data/models.json', import.meta.url), JSON.stringify(models) + '\n')
console.log('models', models.length, 'free', models.filter(m => m.free).length)
