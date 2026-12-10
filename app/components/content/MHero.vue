<script setup lang="ts">
// spec: BRIEF §4.1 п.1 — первый экран, вариант A «Баннер»: баннер — фон на всю ширину страницы на любой ширине
// 320–1920 и в обеих темах; DESIGN.md Layout — от 1200px сандалия слева, текст справа; уже — текст под сандалией
// spec: BRIEF §13.3 — блок установки: «Установка», «Сервисы» (галочки собирают команду), «Настройка» (три модели)
type Line = { cmd?: string, comment?: string }
type Service = { id: string, name: string, text?: string, default?: boolean }
type Level = { key: 'CHEAP' | 'MAIN' | 'STRONG', label: string, default: string }
type Tab = {
  label: string
  lines?: Line[]
  prompt?: string
  kind?: 'services' | 'models'
  services?: Service[]
  levels?: Level[]
  note?: string
  empty?: string
  tokensComment?: string
  search?: string
}
type Link = { label: string, to: string }
type Provider = { icon: string, name: string }
type StripItem = { icon?: string, label?: string, providers?: Provider[], more?: string, title?: string }
type Channel = { icon: string, name: string }

const props = defineProps<{
  install: Link
  github: Link
  tabs: Tab[]
  strip?: StripItem[]
  channels?: { label?: string, items: Channel[], more?: string }
  imageAlt?: string
  tabsLabel?: string
  copyLabel?: string
  copiedLabel?: string
}>()

// Баннер — фон через CSS, браузер находит его поздно; предзагрузка ускоряет первую отрисовку (Lighthouse: LCP)
useHead({
  link: [{ rel: 'preload', as: 'image', href: '/images/banner.webp', fetchpriority: 'high' }],
})

const active = ref(0)
const uid = useId()

// Модули поставки: сабмодуль, профиль compose и токен. Только те, что включаются профилем и сгенерированным токеном —
// без входа, своих id и чужих ключей (§13.3.2: «не показывай сервис, если его нельзя включить описанным способом»).
// web — веб-приложение, в .env.example включено по умолчанию, токена нет; его сабмодуль ставит bin/update.sh
// ref: references/mercurius/README.ru.md@f3140d38:L56-L80; references/mercurius/.env.example@f3140d38:L65-L71;
//      references/mercurius/.env.example@f3140d38:L249-L455; references/mercurius/bin/update.sh@f3140d38:L16-L29
const SERVICES: Record<string, { path: string, profile: string, token?: string }> = {
  'web': { path: 'services/web', profile: 'web' },
  'browser': { path: 'services/browser', profile: 'browser', token: 'BROWSER_TOKEN' },
  'media-docs': { path: 'services/media-docs', profile: 'media-docs', token: 'MEDIA_DOCS_TOKEN' },
  'media-video': { path: 'services/media-video', profile: 'media-video', token: 'MEDIA_VIDEO_TOKEN' },
  'whisper': { path: 'services/whisper', profile: 'whisper', token: 'WHISPER_TOKEN' },
  'llama': { path: 'services/llama', profile: 'llama', token: 'LLAMA_TOKEN' },
}

const picked = reactive<Record<string, boolean>>({})
for (const tab of props.tabs) {
  for (const s of tab.services ?? []) picked[s.id] = !!s.default
}

function serviceLines(tab: Tab): Line[] {
  const chosen = (tab.services ?? []).filter(s => picked[s.id] && SERVICES[s.id]).map(s => SERVICES[s.id]!)
  if (!chosen.length) return [{ comment: tab.empty }]
  // Профили и токены — одной командой sed: меньше строк, тот же результат
  const edits = [
    `-e "s/^COMPOSE_PROFILES=.*/COMPOSE_PROFILES=${chosen.map(s => s.profile).join(',')}/"`,
    ...chosen.filter(s => s.token).map(s => `-e "s/^${s.token}=.*/${s.token}=$(openssl rand -hex 24)/"`),
  ]
  return [
    { cmd: `git submodule update --init --depth 1 ${chosen.map(s => s.path).join(' ')}` },
    { cmd: `sed -i ${edits.join(' ')} .env`, comment: tab.tokensComment },
    { cmd: 'docker compose up -d --build' },
  ]
}

// Три уровня моделей: /set LLM_<УРОВЕНЬ>_MODELS провайдер:модель — по одной команде в сообщении (/set берёт первую
// строку). ref: references/mercurius/src/App/Settings/SettingsCatalog.php@f3140d38:L71-L140;
// references/mercurius/src/App/Agent/Model/ModelLists.php@f3140d38:L26 (списки меняются сразу)
const chosenModel = reactive<Record<string, string>>({})
for (const tab of props.tabs) {
  for (const l of tab.levels ?? []) chosenModel[l.key] = l.default
}

type Model = { id: string, name: string, vendor: string, free: boolean }
const hasModels = props.tabs.some(t => t.kind === 'models')
const { data: catalog } = useFetch<Model[]>('/api/models', { server: false, lazy: true, immediate: hasModels, default: () => [] })

function modelItems(tab: Tab) {
  const list = catalog.value?.length
    ? catalog.value
    : (tab.levels ?? []).map(l => ({ id: l.default, name: l.default.replace(/^openrouter:/, ''), vendor: '', free: l.default.endsWith(':free') }))
  // В списке — то же, что в команде (имя модели без «openrouter:»): один вид у кнопки, списка и строки
  return list.map(m => ({ label: short(m.id), name: m.name, value: m.id }))
}

function short(id: string) {
  return id.replace(/^openrouter:/, '')
}

// Провайдер пишется в строке обычным текстом перед выбором: видно то же, что копируется
function prefix(id?: string) {
  return id?.startsWith('openrouter:') ? 'openrouter:' : ''
}

// Выпадающий список — в стиле терминала: тот же моноширинный шрифт, фон блока кода и подсветка строки, что у команд
const pickUi = {
  base: 'm-hero__pick-btn',
  // имя модели — в той же строке, что и команда; длинная строка прокручивается вбок, как остальные
  value: 'inline whitespace-pre',
  trailing: 'hidden',
  content: 'm-hero__pick-menu min-w-72 max-w-[min(420pt,92vw)]',
  input: 'font-mono',
  item: 'font-mono text-[9.75pt] data-highlighted:before:bg-(--m-accent)/10',
  empty: 'font-mono',
}

function modelCmd(key: string) {
  return `/set LLM_${key}_MODELS ${chosenModel[key]}`
}

function modelLines(tab: Tab): Line[] {
  return (tab.levels ?? []).map(l => ({ cmd: modelCmd(l.key) }))
}

function linesOf(tab: Tab): Line[] {
  if (tab.kind === 'services') return serviceLines(tab)
  if (tab.kind === 'models') return modelLines(tab)
  return tab.lines ?? []
}

// Копирование строки команды по клику (решение владельца 2026-12-04): подсказка у строки «нажмите, чтобы
// скопировать» → «скопировано». Копируется только команда — без приглашения и комментария
const copied = ref<string | null>(null)
let copiedTimer: ReturnType<typeof setTimeout> | undefined

async function copy(key: string, text?: string) {
  if (!text) return
  try {
    await navigator.clipboard.writeText(text)
  }
  catch {
    const area = document.createElement('textarea')
    area.value = text
    area.setAttribute('readonly', '')
    area.style.position = 'fixed'
    area.style.opacity = '0'
    document.body.appendChild(area)
    area.select()
    document.execCommand('copy')
    area.remove()
  }
  copied.value = key
  clearTimeout(copiedTimer)
  copiedTimer = setTimeout(() => (copied.value = null), 1800)
}

onBeforeUnmount(() => clearTimeout(copiedTimer))
</script>

<template>
  <section class="m-hero">
    <span
      v-if="imageAlt"
      class="sr-only"
    >{{ imageAlt }}</span>
    <div class="m-hero__inner m-wrap">
      <div class="m-hero__copy">
        <h1 class="m-hero__title">
          <slot
            name="title"
            mdc-unwrap="p"
          />
        </h1>
        <p class="m-hero__lead">
          <slot
            name="description"
            mdc-unwrap="p"
          />
        </p>
        <div class="m-btns">
          <NuxtLink
            :to="install.to"
            class="m-btn m-btn--primary"
          >
            {{ install.label }}
          </NuxtLink>
          <a
            :href="github.to"
            class="m-btn m-btn--ghost"
            target="_blank"
            rel="noopener"
          >
            <UIcon
              name="i-simple-icons-github"
              class="m-hero__gh"
            />
            {{ github.label }}
          </a>
        </div>

        <div class="m-hero__term">
          <div
            class="m-hero__tabs"
            role="tablist"
            :aria-label="tabsLabel"
          >
            <button
              v-for="(tab, i) in tabs"
              :id="`${uid}-tab-${i}`"
              :key="tab.label"
              type="button"
              role="tab"
              class="m-hero__tab"
              :aria-selected="i === active"
              :aria-controls="`${uid}-panel-${i}`"
              @click="active = i"
            >
              {{ tab.label }}
            </button>
          </div>
          <!-- Все вкладки лежат в одной ячейке сетки, видна активная: высота блока — по самой высокой вкладке
               на любой ширине, и при переключении первый экран не прыгает (решение владельца 2026-12-04) -->
          <div class="m-hero__panels">
            <div
              v-for="(tab, t) in tabs"
              :id="`${uid}-panel-${t}`"
              :key="tab.label"
              class="m-code m-hero__pre"
              :class="{ 'is-active': t === active }"
              role="tabpanel"
              :aria-labelledby="`${uid}-tab-${t}`"
              :inert="t !== active"
            >
              <!-- Сервисы: переключатели в строку собирают команду ниже; подробности — во всплывающей подсказке -->
              <fieldset
                v-if="tab.kind === 'services'"
                class="m-hero__chips"
              >
                <legend class="sr-only">
                  {{ tab.note }}
                </legend>
                <label
                  v-for="svc in tab.services"
                  :key="svc.id"
                  class="m-hero__chip"
                  :title="svc.text"
                >
                  <input
                    v-model="picked[svc.id]"
                    type="checkbox"
                    class="m-hero__chip-box"
                  >
                  <UIcon
                    :name="picked[svc.id] ? 'i-lucide-check' : 'i-lucide-plus'"
                    class="m-hero__chip-icon"
                  />{{ svc.name }}
                </label>
              </fieldset>

              <div
                v-if="tab.kind === 'models' && tab.note"
                class="m-hero__line m-hero__line--note"
              >
                <span class="m-comment">{{ `# ${tab.note}` }}</span>
              </div>
              <!-- Настройка: модель выбирается прямо в строке /set — без отдельной формы над командами -->
              <template v-if="tab.kind === 'models'">
                <div
                  v-for="(lvl, i) in tab.levels"
                  :key="lvl.key"
                  class="m-hero__line"
                  :class="{ 'is-copied': copied === `${t}-${i}` }"
                  role="button"
                  tabindex="0"
                  :aria-label="`${copyLabel ?? 'Copy'}: ${modelCmd(lvl.key)}`"
                  @click="copy(`${t}-${i}`, modelCmd(lvl.key))"
                  @keydown.enter.self.prevent="copy(`${t}-${i}`, modelCmd(lvl.key))"
                  @keydown.space.self.prevent="copy(`${t}-${i}`, modelCmd(lvl.key))"
                >
                  <span class="m-prompt">{{ `${tab.prompt ?? '$'} ` }}</span>{{ `/set LLM_${lvl.key}_MODELS ${prefix(chosenModel[lvl.key])}` }}<span
                    class="m-hero__pick"
                    @click.stop
                    @keydown.stop
                  ><USelectMenu
                    v-model="chosenModel[lvl.key]"
                    :items="modelItems(tab)"
                    value-key="value"
                    :filter-fields="['label', 'name']"
                    :search-input="{ placeholder: tab.search }"
                    :aria-label="lvl.label"
                    virtualize
                    variant="none"
                    size="xs"
                    :ui="pickUi"
                  /></span>
                  <span
                    class="m-hero__tip"
                    aria-hidden="true"
                  >
                    <UIcon
                      :name="copied === `${t}-${i}` ? 'i-lucide-check' : 'i-lucide-copy'"
                      class="m-hero__tip-icon"
                    />
                    {{ copied === `${t}-${i}` ? (copiedLabel ?? 'Copied') : (copyLabel ?? 'Copy') }}
                  </span>
                </div>
              </template>
              <template
                v-for="(line, i) in (tab.kind === 'models' ? [] : linesOf(tab))"
                :key="`${t}-${i}-${line.cmd ?? line.comment}`"
              >
                <div
                  v-if="!line.cmd"
                  class="m-hero__line m-hero__line--note"
                >
                  <span class="m-comment">{{ `# ${line.comment}` }}</span>
                </div>
                <div
                  v-else
                  class="m-hero__line"
                  :class="{ 'is-copied': copied === `${t}-${i}` }"
                  role="button"
                  tabindex="0"
                  :aria-label="`${copyLabel ?? 'Copy'}: ${line.cmd}`"
                  @click="copy(`${t}-${i}`, line.cmd)"
                  @keydown.enter.prevent="copy(`${t}-${i}`, line.cmd)"
                  @keydown.space.prevent="copy(`${t}-${i}`, line.cmd)"
                >
                  <span class="m-prompt">{{ `${tab.prompt ?? '$'} ` }}</span>{{ line.cmd }}<span
                    v-if="line.comment"
                    class="m-comment"
                  >{{ `  # ${line.comment}` }}</span>
                  <span
                    class="m-hero__tip"
                    aria-hidden="true"
                  >
                    <UIcon
                      :name="copied === `${t}-${i}` ? 'i-lucide-check' : 'i-lucide-copy'"
                      class="m-hero__tip-icon"
                    />
                    {{ copied === `${t}-${i}` ? (copiedLabel ?? 'Copied') : (copyLabel ?? 'Copy') }}
                  </span>
                </div>
              </template>
            </div>
          </div>
          <span
            class="sr-only"
            aria-live="polite"
          >{{ copied ? (copiedLabel ?? 'Copied') : '' }}</span>
        </div>
        <!-- spec: BRIEF §13.2.1 — Telegram и Slack как примеры каналов, плюс свои приложения через API -->
        <p
          v-if="channels"
          class="m-hero__channels"
        >
          <span
            v-if="channels.label"
            class="m-hero__channels-label"
          >{{ channels.label }}</span>
          <span
            v-for="ch in channels.items"
            :key="ch.name"
            class="m-hero__channel"
          >
            <UIcon
              :name="ch.icon"
              class="m-hero__channel-icon"
            />{{ ch.name }}
          </span>
          <span
            v-if="channels.more"
            class="m-hero__channel m-hero__channel--more"
          >{{ channels.more }}</span>
        </p>
      </div>
    </div>

    <!-- spec: BRIEF §8 (решение владельца) — коротко под первым экраном: MIT, мультиязычность, значки провайдеров, MCP -->
    <ul
      v-if="strip?.length"
      class="m-hero__strip m-wrap"
    >
      <li
        v-for="(item, i) in strip"
        :key="i"
        class="m-hero__item"
      >
        <template v-if="item.providers">
          <span
            class="m-hero__providers"
            role="img"
            :aria-label="item.title"
          >
            <UIcon
              v-for="provider in item.providers"
              :key="provider.name"
              :name="provider.icon"
              class="m-hero__provider"
              :title="provider.name"
            />
            <span
              v-if="item.more"
              class="m-hero__more"
              aria-hidden="true"
            >{{ item.more }}</span>
          </span>
        </template>
        <template v-else>
          <UIcon
            v-if="item.icon"
            :name="item.icon"
            class="m-hero__item-icon"
          />
          <span>{{ item.label }}</span>
        </template>
      </li>
    </ul>
  </section>
</template>

<style scoped>
/* Первый экран всегда тёмный, как баннер: свои значения ролей цвета в обеих темах (DESIGN.md Colors, dark) */
.m-hero {
  --ui-text-highlighted: #e8f1f7;
  --ui-text: #c3cfdb;
  --ui-text-muted: #8796a8;
  --ui-border: #22324a;
  --ui-border-accented: #3a4a60;
  --ui-bg: #070d18;
  --ui-bg-elevated: #0f1a2b;
  --m-accent: #2fd0ef;
  --m-on-accent: #04121c;
  --m-code-bg: rgb(7 13 24 / 0.78);

  /* Ширина картинки баннера: на телефонах не уже 360pt (480px), чтобы сандалия была крупной; пропорция 1920 × 1072 */
  --m-hero-art-w: max(100%, 360pt);
  --m-hero-ratio: 0.5583;

  position: relative;
  isolation: isolate;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  background-color: #070d18;
  color: var(--ui-text);
}

/* Баннер — на всю ширину. Рамка, нарисованная по краю картинки, уходит за край за счёт небольшого увеличения */
.m-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: -1;
  background-image:
    linear-gradient(to bottom, transparent 55%, #070d18 92%),
    url('/images/banner.webp');
  background-repeat: no-repeat;
  background-size: var(--m-hero-art-w) calc(var(--m-hero-art-w) * var(--m-hero-ratio)), var(--m-hero-art-w) auto;
  background-position: left top, left top;
  transform: scale(1.06);
  transform-origin: 30% 0;
}

.m-hero__inner {
  width: 100%;
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  /* Текст начинается под сандалией: она кончается примерно на 82% высоты картинки */
  padding-top: calc(var(--m-hero-art-w) * var(--m-hero-ratio) * 0.82);
  padding-bottom: 30pt;
}

.m-hero__copy {
  display: flex;
  flex-direction: column;
  gap: clamp(15pt, 1.2vw + 10pt, 21pt);
  min-width: 0;
}

.m-hero__title {
  margin: 0;
  font-family: var(--font-display);
  font-weight: 600;
  font-size: clamp(22.5pt, 2.2vw + 14pt, 45pt);
  line-height: 1.06;
  letter-spacing: -0.015em;
  color: var(--ui-text-highlighted);
  text-wrap: balance;
}

.m-hero__lead {
  margin: 0;
  font-size: clamp(12pt, 0.35vw + 10.75pt, 15pt);
  line-height: 1.55;
  color: var(--ui-text);
  max-width: 34em;
}

.m-hero :deep(.m-btn--primary:hover) {
  background: var(--ui-color-primary-200);
}

.m-hero__gh {
  width: 13.5pt;
  height: 13.5pt;
}

.m-hero__term {
  border: 0.75pt solid var(--ui-border);
  border-radius: 10.5pt;
  overflow: hidden;
  width: 100%;
  max-width: 420pt;
  box-sizing: border-box;
  background: var(--m-code-bg);
}

.m-hero__tabs {
  display: flex;
  gap: 3pt;
  /* Вкладки в одну строку; если не помещаются (телефон) — строка прокручивается вбок */
  overflow-x: auto;
  scrollbar-width: none;
  padding: 6pt 7.5pt 0;
  border-bottom: 0.75pt solid var(--ui-border);
}

.m-hero__tabs::-webkit-scrollbar {
  display: none;
}

.m-hero__tab {
  flex: none;
  white-space: nowrap;
  min-height: 27pt;
  padding: 0 10.5pt;
  border: 0;
  border-radius: 4.5pt 4.5pt 0 0;
  background: transparent;
  color: var(--ui-text-muted);
  font: 500 9.75pt var(--font-sans);
  cursor: pointer;
}

.m-hero__tab[aria-selected='true'] {
  background: var(--ui-bg-elevated);
  color: var(--ui-text-highlighted);
}

.m-hero__tab:focus-visible {
  outline: 1.5pt solid var(--m-accent);
  outline-offset: -1.5pt;
}

.m-hero__panels {
  display: grid;
  min-width: 0;
}

/* Каждая команда — в одну строку, длинные прокручиваются вбок: блок не растягивает первый экран вниз
   (замечание владельца 2026-12-10) */
.m-hero__pre {
  grid-area: 1 / 1;
  min-width: 0;
  white-space: pre;
  overflow-wrap: normal;
  overflow-x: auto;
  scrollbar-width: thin;
  scrollbar-color: var(--ui-border-accented) transparent;
  background: transparent;
  /* Строки подсвечиваются на всю ширину: поля блока по бокам отдаём строкам */
  padding-inline: 0;
}

.m-hero__pre:not(.is-active) {
  visibility: hidden;
}

/* Строка команды: наведение подсвечивает её и показывает подсказку о копировании; клик копирует команду */
.m-hero__line {
  position: relative;
  padding-inline: 13.5pt;
  border-radius: 0;
  cursor: pointer;
  transition: background-color 120ms ease-out;
}

.m-hero__line:hover,
.m-hero__line:focus-visible,
.m-hero__line.is-copied {
  background: rgb(47 208 239 / 0.08);
}

.m-hero__line:focus-visible {
  outline: 1.5pt solid var(--m-accent);
  outline-offset: -1.5pt;
}

/* Подсказка — над строкой у правого края: не закрывает саму команду и её комментарий */
.m-hero__tip {
  position: absolute;
  z-index: 1;
  bottom: 100%;
  right: 7.5pt;
  display: inline-flex;
  align-items: center;
  gap: 4.5pt;
  padding: 1.5pt 7.5pt;
  border: 0.75pt solid var(--ui-border-accented);
  border-radius: 999px;
  background: var(--ui-bg-elevated);
  color: var(--ui-text-highlighted);
  font: 500 8.25pt/1.5 var(--font-sans);
  white-space: nowrap;
  pointer-events: none;
  user-select: none;
  box-shadow: 0 3pt 9pt rgb(0 0 0 / 0.35);
  opacity: 0;
  transform: translateY(3pt);
  transition: opacity 120ms ease-out, transform 120ms ease-out;
}

.m-hero__tip-icon {
  width: 10.5pt;
  height: 10.5pt;
  color: var(--m-accent);
}

/* Блок прокручивается вбок и обрезает всё, что над ним: у первой строки подсказка — под строкой */
.m-hero__pre > .m-hero__line:first-of-type .m-hero__tip {
  bottom: auto;
  top: 100%;
}

.m-hero__line:hover .m-hero__tip,
.m-hero__line:focus-visible .m-hero__tip,
.m-hero__line.is-copied .m-hero__tip {
  opacity: 1;
  transform: translateY(1.5pt);
}

.m-hero__line.is-copied .m-hero__tip {
  border-color: var(--m-accent);
}

@media (prefers-reduced-motion: reduce) {
  .m-hero__tip,
  .m-hero__line {
    transition: none;
  }
}

/* spec: BRIEF §13.2.1 — каналы связи под описанием: значки-примеры, а не закрытый список */
.m-hero__channels {
  margin: 0;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 6pt 9pt;
  font-size: 10.5pt;
  color: var(--ui-text-muted);
}

.m-hero__channel {
  display: inline-flex;
  align-items: center;
  gap: 4.5pt;
  padding: 3pt 9pt;
  border: 0.75pt solid var(--ui-border-accented);
  border-radius: 999px;
  color: var(--ui-text-highlighted);
  font-weight: 500;
}

.m-hero__channel--more {
  color: var(--ui-text);
  border-style: dashed;
}

.m-hero__channel-icon {
  width: 12pt;
  height: 12pt;
}

/* Сервисы — переключатели в одну строку, в стиле терминала: моноширинный шрифт, как у команд ниже */
.m-hero__chips {
  margin: 0;
  padding: 3pt 13.5pt 6pt;
  border: 0;
  display: flex;
  flex-wrap: wrap;
  gap: 6pt;
}

.m-hero__chip {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 4.5pt;
  padding: 2.25pt 9pt 2.25pt 7.5pt;
  border: 0.75pt solid var(--ui-border-accented);
  border-radius: 999px;
  font: 400 9.75pt/1.5 var(--font-mono);
  color: var(--ui-text-muted);
  cursor: pointer;
  user-select: none;
  transition: border-color 120ms ease-out, color 120ms ease-out, background-color 120ms ease-out;
}

.m-hero__chip:has(:checked) {
  border-color: var(--m-accent);
  color: var(--ui-text-highlighted);
  background: rgb(47 208 239 / 0.08);
}

.m-hero__chip:hover {
  border-color: var(--m-accent);
}

.m-hero__chip:has(:focus-visible) {
  outline: 1.5pt solid var(--m-accent);
  outline-offset: 1.5pt;
}

/* Сам флажок невидим, но остаётся в доступе с клавиатуры и для экранного диктора */
.m-hero__chip-box {
  position: absolute;
  inset: 0;
  opacity: 0;
  margin: 0;
  cursor: pointer;
}

.m-hero__chip-icon {
  width: 10.5pt;
  height: 10.5pt;
  color: var(--m-accent);
}

/* Модель в строке /set: выглядит как часть команды — подчёркнутое имя модели со стрелкой */
.m-hero__pick {
  display: inline;
}

.m-hero__pick :deep(.m-hero__pick-btn) {
  display: inline;
  text-align: left;
  max-width: 100%;
  padding: 0 2pt;
  gap: 3pt;
  font: inherit;
  color: var(--m-accent);
  text-decoration: underline dotted;
  text-underline-offset: 3pt;
  vertical-align: baseline;
  border-radius: 3pt;
  min-height: 0;
  cursor: pointer;
}

.m-hero__pick :deep(.m-hero__pick-btn)::after {
  content: '▾';
  text-decoration: none;
}

.m-hero__pick :deep(.m-hero__pick-btn:focus-visible) {
  outline: 1.5pt solid var(--m-accent);
}

@media (prefers-reduced-motion: reduce) {
  .m-hero__chip {
    transition: none;
  }
}

.m-hero__line--note {
  cursor: default;
}

.m-hero__line--note:hover {
  background: transparent;
}

.m-hero__strip {
  list-style: none;
  margin: 0 auto;
  width: 100%;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 9pt 0;
  padding-block: 13.5pt 18pt;
  border-top: 0.75pt solid rgb(58 74 96 / 0.5);
  font-size: 10.5pt;
  font-weight: 500;
  color: var(--ui-text);
}

.m-hero__item {
  display: inline-flex;
  align-items: center;
  gap: 6pt;
  padding-inline: 15pt;
  border-left: 0.75pt solid rgb(58 74 96 / 0.7);
  min-height: 18pt;
}

.m-hero__item:first-child {
  padding-left: 0;
  border-left: 0;
}

.m-hero__item-icon {
  width: 13.5pt;
  height: 13.5pt;
  color: var(--m-accent);
}

.m-hero__providers {
  display: inline-flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 7.5pt 10.5pt;
}

/* Значки провайдеров — монохромные, цвета второстепенного текста; не спорят с бирюзовыми акцентами */
.m-hero__provider {
  width: 13.5pt;
  height: 13.5pt;
  color: var(--ui-text-muted);
  transition: color 120ms ease-out;
}

.m-hero__provider:hover {
  color: var(--ui-text-highlighted);
}

.m-hero__more {
  font-size: 9.75pt;
  color: var(--ui-text-muted);
}

/* Один момент движения: текст и команды поднимаются при загрузке (DESIGN.md Motion, hero-sequence) */
.m-hero__copy > * {
  animation: m-rise 600ms cubic-bezier(0.2, 0.8, 0.2, 1) 150ms both;
}
.m-hero__copy > *:nth-child(2) { animation-delay: 220ms; }
.m-hero__copy > *:nth-child(3) { animation-delay: 290ms; }
.m-hero__copy > *:nth-child(4) { animation-delay: 360ms; }
.m-hero__copy > *:nth-child(5) { animation-delay: 430ms; }

@keyframes m-rise {
  from {
    opacity: 0;
    transform: translateY(9pt);
  }
}

/* От 1200px: баннер покрывает весь блок по ширине, высота блока — по пропорции баннера, но не выше окна;
   сандалия занимает левую половину, текст — правую */
@media (min-width: 1200px) {
  .m-hero {
    min-height: min(calc(100vw * 0.5583), calc(100svh - 48pt));
  }
  .m-hero::before {
    background-image: url('/images/banner.webp');
    background-size: cover;
    background-position: left center;
    transform-origin: 30% 50%;
  }
  .m-hero__inner {
    flex: 1;
    grid-template-columns: 50% minmax(0, 1fr);
    align-items: center;
    padding-block: 30pt;
  }
  .m-hero__copy {
    grid-column: 2;
  }
}

/* Уже 740px провайдеры занимают свою строку целиком, остальное — парами по строкам */
@media (max-width: 739px) {
  .m-hero__item:has(.m-hero__providers) {
    order: 1;
    flex-basis: 100%;
    padding-left: 0;
    border-left: 0;
  }
}

@media (max-width: 479px) {
  .m-btn {
    flex: 1 1 100%;
    justify-content: center;
  }
}
</style>
