// spec: BRIEF §13.3.6 — каталог моделей для вкладки «Настройка»: сервер сайта берёт его у OpenRouter и держит 6 часов;
// браузер посетителя к OpenRouter не ходит. Каталог недоступен — снимок из сборки
import snapshot from '../data/models.json'
import { pickModels } from '../utils/models.mjs'

export default defineCachedEventHandler(async () => {
  try {
    const res = await $fetch<{ data: unknown[] }>('https://openrouter.ai/api/v1/models', { timeout: 8000 })
    const models = pickModels(res.data)
    return models.length ? models : snapshot
  }
  catch {
    return snapshot
  }
}, { maxAge: 6 * 3600, swr: true, name: 'openrouter-models' })
