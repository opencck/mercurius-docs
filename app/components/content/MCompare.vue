<script setup lang="ts">
// spec: BRIEF §4.2 — таблица сравнения из файла данных app/data/compare.ts, с датой сверки и источниками
import { checkedAt, langOf, products, rows, sources } from '~/data/compare'

defineProps<{
  criterionLabel: string
  checkedLabel: string
  sourcesLabel: string
  more?: { label: string, to: string }
}>()

const { locale } = useDocusI18n()
const lang = computed(() => langOf(locale.value))
</script>

<template>
  <section
    id="compare"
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

      <div
        class="m-compare"
        tabindex="0"
        role="region"
        :aria-label="criterionLabel"
      >
        <table>
          <thead>
            <tr>
              <th scope="col">
                {{ criterionLabel }}
              </th>
              <th
                v-for="(product, i) in products"
                :key="product"
                scope="col"
                :class="{ 'is-ours': i === 0 }"
              >
                {{ product }}
              </th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="row in rows"
              :key="row.criterion.en"
            >
              <th scope="row">
                {{ row.criterion[lang] }}
              </th>
              <td
                v-for="(value, i) in row.values"
                :key="i"
                :class="{ 'is-ours': i === 0 }"
              >
                {{ value[lang] }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <p class="m-compare__note">
        {{ checkedLabel }} {{ checkedAt }}. {{ sourcesLabel }}:
        <template
          v-for="(source, i) in sources"
          :key="source.href"
        >
          <a
            :href="source.href"
            target="_blank"
            rel="noopener"
          >{{ source.label }}</a><template v-if="i < sources.length - 1">, </template>
        </template>.
      </p>
      <NuxtLink
        v-if="more"
        :to="more.to"
        class="m-btn m-btn--ghost m-compare__more"
      >
        {{ more.label }}
      </NuxtLink>
    </div>
  </section>
</template>

<style scoped>
.m-compare {
  overflow-x: auto;
  border: 0.75pt solid var(--ui-border);
  border-radius: 10.5pt;
}

.m-compare:focus-visible {
  outline: 1.5pt solid var(--m-accent);
  outline-offset: 2.25pt;
}

table {
  width: 100%;
  min-width: 540pt;
  border-collapse: collapse;
  font-size: 10.5pt;
  line-height: 1.45;
}

th,
td {
  padding: 10.5pt 12pt;
  text-align: left;
  vertical-align: top;
  border-bottom: 0.75pt solid var(--ui-border);
}

tbody tr:last-child th,
tbody tr:last-child td {
  border-bottom: 0;
}

thead th {
  font-size: 11.25pt;
  font-weight: 600;
  color: var(--ui-text-highlighted);
  background: var(--ui-bg-muted);
}

tbody th {
  width: 22%;
  font-weight: 500;
  color: var(--ui-text-highlighted);
}

td {
  color: var(--ui-text);
}

.is-ours {
  background: color-mix(in srgb, var(--m-accent) 7%, transparent);
}

thead th.is-ours {
  color: var(--m-accent);
  background: color-mix(in srgb, var(--m-accent) 12%, var(--ui-bg-muted));
}

.m-compare__note {
  margin: 12pt 0 0;
  font-size: 9.75pt;
  line-height: 1.6;
  color: var(--ui-text-muted);
}

.m-compare__more {
  margin-top: 15pt;
}

.m-compare__note a {
  color: var(--m-accent);
}
</style>
