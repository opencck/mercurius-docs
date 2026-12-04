<script setup lang="ts">
// spec: BRIEF §4.1 п.1 — первый экран, вариант A «Баннер»: баннер — фон на всю ширину страницы на любой ширине
// 320–1920 и в обеих темах; DESIGN.md Layout — от 1200px сандалия слева, текст справа; уже — текст под сандалией
type Line = { cmd: string, comment?: string }
type Tab = { label: string, lines: Line[], prompt?: string }
type Link = { label: string, to: string }
type Provider = { icon: string, name: string }
type StripItem = { icon?: string, label?: string, providers?: Provider[], more?: string, title?: string }

const props = defineProps<{
  install: Link
  github: Link
  tabs: Tab[]
  strip?: StripItem[]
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

// Копирование строки команды по клику (решение владельца 2026-12-04): подсказка у строки «нажмите, чтобы
// скопировать» → «скопировано». Копируется только команда — без приглашения и комментария
const copied = ref<string | null>(null)
let copiedTimer: ReturnType<typeof setTimeout> | undefined

async function copy(key: string, text: string) {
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
              <div
                v-for="(line, i) in tab.lines"
                :key="i"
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
            </div>
          </div>
          <span
            class="sr-only"
            aria-live="polite"
          >{{ copied ? (copiedLabel ?? 'Copied') : '' }}</span>
        </div>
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
}

.m-hero__pre {
  grid-area: 1 / 1;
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
