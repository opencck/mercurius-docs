<script setup lang="ts">
// spec: BRIEF §4.1 п.2 — возможности сразу под первым экраном и наглядно (решение владельца 2026-12-02):
// карточки со значком, описанием и примерами — командами и инструментами, которыми возможность пользуется.
// Факты — BRIEF §2.2 (README Меркурия)
type Item = { icon: string, title: string, text: string, to?: string, examples?: string[] }

defineProps<{
  items: Item[]
  more?: { label: string, to: string }
}>()
</script>

<template>
  <section
    id="features"
    class="m-section"
  >
    <div class="m-wrap">
      <div class="m-head">
        <h2 class="m-h2">
          <slot
            name="title"
            mdc-unwrap="p"
          />
        </h2>
        <p class="m-lead">
          <slot
            name="description"
            mdc-unwrap="p"
          />
        </p>
      </div>

      <ul class="m-cards">
        <li
          v-for="item in items"
          :key="item.title"
          class="m-card"
          :class="{ 'is-link': item.to }"
        >
          <span
            class="m-card__icon"
            aria-hidden="true"
          >
            <UIcon :name="item.icon" />
          </span>
          <h3 class="m-card__title">
            <NuxtLink
              v-if="item.to"
              :to="item.to"
              class="m-card__link"
            >{{ item.title }}</NuxtLink>
            <template v-else>
              {{ item.title }}
            </template>
          </h3>
          <p class="m-card__text">
            {{ item.text }}
          </p>
          <ul
            v-if="item.examples?.length"
            class="m-card__examples"
          >
            <li
              v-for="example in item.examples"
              :key="example"
            >
              <code>{{ example }}</code>
            </li>
          </ul>
          <UIcon
            v-if="item.to"
            name="i-lucide-arrow-up-right"
            class="m-card__go"
            aria-hidden="true"
          />
        </li>
      </ul>

      <NuxtLink
        v-if="more"
        :to="more.to"
        class="m-btn m-btn--ghost m-cards__more"
      >
        {{ more.label }}
      </NuxtLink>
    </div>
  </section>
</template>

<style scoped>
.m-cards {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12pt;
}

/* 560–979px — две колонки; последняя карточка без пары растягивается на всю ширину, чтобы не висеть одна */
@media (max-width: 979px) {
  .m-cards {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .m-card:last-child:nth-child(odd) {
    grid-column: 1 / -1;
  }
}

@media (max-width: 559px) {
  .m-cards {
    grid-template-columns: minmax(0, 1fr);
  }
}

.m-card {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 7.5pt;
  padding: 16.5pt 16.5pt 15pt;
  border: 0.75pt solid var(--ui-border);
  border-radius: 12pt;
  background: var(--ui-bg-elevated);
  transition: border-color 120ms ease-out;
}

/* Вся карточка кликабельна, если есть страница документации */
.m-card.is-link:hover {
  border-color: var(--m-accent);
}

.m-card__link {
  color: inherit;
  text-decoration: none;
}

.m-card__link::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: inherit;
}

.m-card__link:focus-visible {
  outline: none;
}

.m-card:has(.m-card__link:focus-visible) {
  outline: 1.5pt solid var(--m-accent);
  outline-offset: 2.25pt;
}

.m-card__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 33pt;
  height: 33pt;
  margin-bottom: 3pt;
  border-radius: 9pt;
  background: color-mix(in srgb, var(--m-accent) 14%, transparent);
  color: var(--m-accent);
  font-size: 18pt;
}

.m-card__title {
  margin: 0;
  padding-right: 18pt;
  font-size: 13.5pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-card__text {
  margin: 0;
  flex: 1;
  font-size: 11.25pt;
  line-height: 1.55;
  color: var(--ui-text);
}

.m-card__examples {
  list-style: none;
  margin: 4.5pt 0 0;
  padding: 0;
  display: flex;
  flex-wrap: wrap;
  gap: 4.5pt;
}

.m-card__examples code {
  display: inline-block;
  padding: 2.25pt 6pt;
  border-radius: 4.5pt;
  background: var(--m-code-bg);
  border: 0.75pt solid var(--ui-border);
  font: 400 9.75pt var(--font-mono);
  color: var(--ui-text-highlighted);
}

.m-card__go {
  position: absolute;
  top: 16.5pt;
  right: 15pt;
  width: 13.5pt;
  height: 13.5pt;
  color: var(--ui-text-muted);
  transition: color 120ms ease-out;
}

.m-card.is-link:hover .m-card__go {
  color: var(--m-accent);
}

.m-cards__more {
  margin-top: 18pt;
}
</style>
