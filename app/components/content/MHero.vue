<script setup lang="ts">
// spec: BRIEF §4.1 п.1 — первый экран, вариант A «Баннер»; DESIGN.md Layout — тёмная: баннер на весь фон,
// светлая: тот же образ в скруглённой панели слева; уже 980px — картинка сверху
type Line = { cmd: string, comment?: string }
type Tab = { label: string, lines: Line[] }
type Link = { label: string, to: string }

const props = defineProps<{
  install: Link
  github: Link
  tabs: Tab[]
  facts?: string[]
  imageAlt?: string
  tabsLabel?: string
}>()

const active = ref(0)
const current = computed(() => props.tabs[active.value] ?? props.tabs[0])
</script>

<template>
  <section class="m-hero">
    <div class="m-hero__inner m-wrap">
      <figure class="m-hero__art">
        <img
          src="/images/banner.webp"
          :alt="imageAlt ?? ''"
          width="1920"
          height="1072"
          fetchpriority="high"
        >
      </figure>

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
              :key="tab.label"
              type="button"
              role="tab"
              class="m-hero__tab"
              :aria-selected="i === active"
              @click="active = i"
            >
              {{ tab.label }}
            </button>
          </div>
          <pre
            class="m-code m-hero__pre"
            role="tabpanel"
          ><template
            v-for="(line, i) in current?.lines"
            :key="i"
          ><span class="m-prompt">$ </span>{{ line.cmd }}<span
            v-if="line.comment"
            class="m-comment"
          >  # {{ line.comment }}</span>{{ '\n' }}</template></pre>
        </div>
      </div>
    </div>

    <ul
      v-if="facts?.length"
      class="m-hero__facts m-wrap"
    >
      <li
        v-for="fact in facts"
        :key="fact"
      >
        {{ fact }}
      </li>
    </ul>
  </section>
</template>

<style scoped>
.m-hero {
  position: relative;
  display: flex;
  flex-direction: column;
}

.m-hero__inner {
  width: 100%;
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 42pt;
  align-items: center;
  padding-block: 36pt 42pt;
}

.m-hero__art {
  margin: 0;
  min-width: 0;
  overflow: hidden;
  border-radius: 16.5pt;
}

/* В баннере нарисована рамка по краям — немного увеличиваем, чтобы она ушла за край */
.m-hero__art img {
  display: block;
  width: 100%;
  height: 420pt;
  object-fit: cover;
  object-position: 12% center;
  transform: scale(1.08);
  transform-origin: 30% 50%;
}

.m-hero__copy {
  display: flex;
  flex-direction: column;
  gap: 21pt;
  min-width: 0;
}

.m-hero__title {
  margin: 0;
  font-family: var(--font-display);
  font-weight: 600;
  font-size: clamp(22.5pt, 2.4vw + 12pt, 45pt);
  line-height: 1.06;
  letter-spacing: -0.015em;
  color: var(--ui-text-highlighted);
  text-wrap: balance;
}

.m-hero__lead {
  margin: 0;
  font-size: clamp(12pt, 0.4vw + 10.5pt, 15pt);
  line-height: 1.55;
  color: var(--ui-text);
  max-width: 34em;
}

.m-hero__gh {
  width: 13.5pt;
  height: 13.5pt;
}

.m-hero__term {
  border: 0.75pt solid var(--ui-border);
  border-radius: 10.5pt;
  overflow: hidden;
  max-width: 420pt;
  background: var(--m-code-bg);
}

.m-hero__tabs {
  display: flex;
  gap: 3pt;
  padding: 6pt 7.5pt 0;
  border-bottom: 0.75pt solid var(--ui-border);
}

.m-hero__tab {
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

.m-hero__pre {
  background: transparent;
  min-height: 63pt;
}

.m-hero__facts {
  list-style: none;
  margin: 0 auto;
  width: 100%;
  display: flex;
  flex-wrap: wrap;
  gap: 7.5pt 30pt;
  padding-block: 15pt 21pt;
  border-top: 0.75pt solid var(--ui-border);
  font-size: 10.5pt;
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

/* Тёмная тема: баннер — фон всего первого экрана, сандалия слева, текст в пустой правой части */
.dark .m-hero {
  min-height: min(675pt, calc(100svh - 48pt));
  overflow: hidden;
  isolation: isolate;
}
.dark .m-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: -1;
  background-image: url('/images/banner.webp');
  background-size: cover;
  background-position: left center;
  transform: scale(1.08);
  transform-origin: 30% 50%;
}
.dark .m-hero__inner {
  flex: 1;
  grid-template-columns: 47% minmax(0, 1fr);
}
.dark .m-hero__art {
  visibility: hidden;
}
.dark .m-hero__art img {
  height: 300pt;
}
.dark .m-hero__term {
  background: rgb(7 13 24 / 0.78);
}
.dark .m-hero__facts {
  border-top-color: rgb(58 74 96 / 0.5);
}

/* 980–1279px и от 1600px картинка сохраняет пропорции, а её края растворяются в фоне: второй слой — градиент
   того же размера и положения, что и баннер */
@media (min-width: 980px) and (max-width: 1279px) {
  .dark .m-hero::before {
    background-color: #070d18;
    background-repeat: no-repeat;
    background-image:
      linear-gradient(to bottom, #070d18, transparent 12%, transparent 88%, #070d18),
      url('/images/banner.webp');
    background-size: auto 74%, auto 74%;
    background-position: -45pt 55%, -45pt 55%;
    transform: none;
  }
  .dark .m-hero__inner {
    grid-template-columns: 50% minmax(0, 1fr);
  }
}

@media (min-width: 1600px) {
  .dark .m-hero::before {
    background-color: #070d18;
    background-repeat: no-repeat;
    background-image:
      linear-gradient(to right, #070d18, transparent 6%, transparent 82%, #070d18),
      url('/images/banner.webp');
    background-size: auto 100%, auto 100%;
    background-position: left max(0px, calc(50vw - 600pt)) center, left max(0px, calc(50vw - 600pt)) center;
  }
}

/* Уже 980px: картинка сверху, текст под ней — в обеих темах */
@media (max-width: 979px) {
  .m-hero__inner,
  .dark .m-hero__inner {
    grid-template-columns: minmax(0, 1fr);
    gap: 24pt;
    padding-block: 18pt 30pt;
  }
  .m-hero__art img {
    height: clamp(150pt, 38vw, 270pt);
    object-position: 8% center;
  }
  .dark .m-hero {
    min-height: 0;
  }
  .dark .m-hero::before {
    display: none;
  }
  .dark .m-hero__art {
    visibility: visible;
  }
  .dark .m-hero__art {
    border-radius: 0;
  }
  .dark .m-hero__art img {
    height: clamp(150pt, 38vw, 270pt);
    mask-image: linear-gradient(to bottom, #000 70%, transparent);
  }
  .m-hero__term {
    max-width: none;
  }
}

@media (max-width: 479px) {
  .m-hero__facts {
    flex-direction: column;
  }
  .m-btns :deep(.m-btn),
  .m-btn {
    flex: 1 1 100%;
    justify-content: center;
  }
}
</style>
