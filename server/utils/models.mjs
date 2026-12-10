// spec: BRIEF §13.3.6 — модели для трёх уровней: только с вызовом инструментов (агент без них не работает) и с
// текстовым ответом. ref: references/mercurius/brief/models.md (идентификатор — провайдер:модель, openrouter:<id>)
export function pickModels(data) {
  return (data || [])
    .filter(m => (m.supported_parameters || []).includes('tools'))
    .filter(m => (m.architecture?.output_modalities || ['text']).includes('text'))
    .filter(m => Number(m.pricing?.prompt) >= 0 && Number(m.pricing?.completion) >= 0)
    // пакетные варианты (:batch) отвечают с задержкой — живому агенту не подходят
    .filter(m => !m.id.endsWith(':batch'))
    .map(m => ({
      id: `openrouter:${m.id}`,
      name: m.name,
      vendor: m.id.split('/')[0],
      free: Number(m.pricing.prompt) === 0 && Number(m.pricing.completion) === 0,
    }))
    .sort((a, b) => a.name.localeCompare(b.name))
}
