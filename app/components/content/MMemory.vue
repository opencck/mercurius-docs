<script setup lang="ts">
// spec: BRIEF §12.3.9, §12.10 — память как главное архитектурное преимущество: слои, хранение фактов, поиск,
// сборка контекста и ночной сон — простым языком. Факты — research/compare-2026-12.md §10
// (ref: references/mercurius/brief/memory.md@92587886:L9-L21, L163-L190, L396-L480, L923-L930)
type Layer = { title: string, text: string, tone: 'always' | 'project' | 'search' }
type Step = { icon: string, title: string, text: string }
// Сравнение памяти с OpenClaw и Hermes Agent — одни и те же вопросы для всех (BRIEF §12.3.9); факты — research §10
type Compare = { caption: string, products: string[], rows: { label: string, values: string[] }[] }

defineProps<{
  layersTitle: string
  layers: Layer[]
  steps: Step[]
  links?: { label: string, to: string }[]
  compare?: Compare
}>()
</script>

<template>
  <section
    id="memory"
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

      <div class="m-mem">
        <!-- Слои: сверху — то, что агент видит всегда, ниже — то, что достаётся только по делу -->
        <figure class="m-mem__stack">
          <figcaption class="m-mem__caption">
            {{ layersTitle }}
          </figcaption>
          <ol class="m-mem__layers">
            <li
              v-for="layer in layers"
              :key="layer.title"
              class="m-mem__layer"
              :class="`is-${layer.tone}`"
            >
              <span class="m-mem__layer-title">{{ layer.title }}</span>
              <span class="m-mem__layer-text">{{ layer.text }}</span>
            </li>
          </ol>
        </figure>

        <ol class="m-mem__steps">
          <li
            v-for="(step, i) in steps"
            :key="step.title"
            class="m-mem__step"
          >
            <span
              class="m-mem__num"
              aria-hidden="true"
            >
              <UIcon :name="step.icon" />
            </span>
            <div>
              <h3 class="m-mem__step-title">
                <span class="sr-only">{{ i + 1 }}. </span>{{ step.title }}
              </h3>
              <p class="m-mem__step-text">
                {{ step.text }}
              </p>
            </div>
          </li>
        </ol>
      </div>

      <div
        v-if="compare"
        class="m-mem__cmp"
      >
        <table class="m-mem__table">
          <caption class="m-mem__caption">
            {{ compare.caption }}
          </caption>
          <thead>
            <tr>
              <td />
              <th
                v-for="(name, i) in compare.products"
                :key="name"
                scope="col"
                :class="{ 'is-own': i === 0 }"
              >
                {{ name }}
              </th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="row in compare.rows"
              :key="row.label"
            >
              <th scope="row">
                {{ row.label }}
              </th>
              <td
                v-for="(value, i) in row.values"
                :key="i"
                :class="{ 'is-own': i === 0 }"
                :data-name="compare.products[i]"
              >
                {{ value }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        v-if="links?.length"
        class="m-btns m-mem__links"
      >
        <NuxtLink
          v-for="link in links"
          :key="link.to"
          :to="link.to"
          class="m-btn m-btn--ghost"
        >
          {{ link.label }}
        </NuxtLink>
      </div>
    </div>
  </section>
</template>

<style scoped>
.m-mem {
  display: grid;
  grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
  gap: 36pt;
  align-items: start;
}

@media (max-width: 899px) {
  .m-mem {
    grid-template-columns: minmax(0, 1fr);
    gap: 30pt;
  }
}

.m-mem__stack {
  margin: 0;
  padding: 15pt;
  border: 0.75pt solid var(--ui-border);
  border-radius: 12pt;
  background: var(--ui-bg-elevated);
}

.m-mem__caption {
  margin-bottom: 12pt;
  font-size: 9.75pt;
  font-weight: 600;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: var(--ui-text-muted);
}

.m-mem__layers {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 6pt;
}

/* Слой — полоса с кромкой: яркая бирюза — всегда в контексте, приглушённая — проект, пунктир — достаётся поиском */
.m-mem__layer {
  display: flex;
  flex-direction: column;
  gap: 2.25pt;
  padding: 9pt 12pt;
  border-left: 3pt solid var(--ui-border-accented);
  border-radius: 6pt;
  background: var(--ui-bg);
}

.m-mem__layer.is-always {
  border-left-color: var(--m-accent);
  background: color-mix(in srgb, var(--m-accent) 8%, var(--ui-bg));
}

/* Золото не берём — оно только для решений владельца (DESIGN.md Colors) */
.m-mem__layer.is-project {
  border-left-color: color-mix(in srgb, var(--m-accent) 45%, var(--ui-border-accented));
  background: color-mix(in srgb, var(--m-accent) 4%, var(--ui-bg));
}

.m-mem__layer.is-search {
  border-left-style: dashed;
}

.m-mem__layer-title {
  font-size: 11.25pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-mem__layer-text {
  font-size: 9.75pt;
  line-height: 1.45;
  color: var(--ui-text-muted);
}

.m-mem__steps {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 21pt;
}

.m-mem__step {
  display: grid;
  grid-template-columns: auto minmax(0, 1fr);
  gap: 13.5pt;
}

.m-mem__num {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 30pt;
  height: 30pt;
  border-radius: 9pt;
  background: color-mix(in srgb, var(--m-accent) 14%, transparent);
  color: var(--m-accent);
  font-size: 15pt;
}

.m-mem__step-title {
  margin: 0 0 4.5pt;
  font-size: 13.5pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-mem__step-text {
  margin: 0;
  font-size: 11.25pt;
  line-height: 1.6;
  color: var(--ui-text);
  max-width: 36em;
}

.m-mem__cmp {
  margin-top: 36pt;
  overflow-x: auto;
  border: 0.75pt solid var(--ui-border);
  border-radius: 12pt;
  background: var(--ui-bg-elevated);
}

.m-mem__table {
  width: 100%;
  min-width: 540pt;
  border-collapse: collapse;
  font-size: 10.5pt;
  line-height: 1.5;
}

.m-mem__table caption {
  padding: 15pt 15pt 0;
  text-align: left;
}

.m-mem__table th,
.m-mem__table td {
  padding: 10.5pt 15pt;
  text-align: left;
  vertical-align: top;
  border-top: 0.75pt solid var(--ui-border);
}

.m-mem__table thead th,
.m-mem__table thead td {
  border-top: 0;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-mem__table tbody th {
  width: 22%;
  font-weight: 600;
  color: var(--ui-text-highlighted);
}

.m-mem__table td {
  color: var(--ui-text-muted);
}

.m-mem__table .is-own {
  color: var(--ui-text-highlighted);
  background: color-mix(in srgb, var(--m-accent) 6%, transparent);
}

.m-mem__table thead .is-own {
  color: var(--m-accent);
}

/* Узкий экран: каждая строка — карточка, у значения подписан агент */
@media (max-width: 719px) {
  .m-mem__cmp {
    overflow: visible;
  }

  .m-mem__table {
    min-width: 0;
  }

  .m-mem__table caption,
  .m-mem__table tbody,
  .m-mem__table tr,
  .m-mem__table th,
  .m-mem__table td {
    display: block;
  }

  .m-mem__table thead {
    display: none;
  }

  .m-mem__table tbody th {
    width: auto;
    padding-bottom: 4.5pt;
  }

  .m-mem__table td {
    border-top: 0;
    padding-top: 4.5pt;
  }

  .m-mem__table td::before {
    content: attr(data-name);
    display: block;
    font-weight: 600;
    color: var(--ui-text-highlighted);
  }

  .m-mem__table td.is-own::before {
    color: var(--m-accent);
  }
}

.m-mem__links {
  margin-top: 30pt;
}
</style>
